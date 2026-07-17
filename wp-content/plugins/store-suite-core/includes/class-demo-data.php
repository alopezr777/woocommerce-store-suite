<?php
/**
 * Demo catalog generation.
 *
 * @package StoreSuiteCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Store_Suite_Demo_Data {
	public function __construct() {
		add_action( 'admin_menu', array( $this, 'register_page' ) );
		add_action( 'admin_post_store_suite_seed', array( $this, 'handle_seed_request' ) );
	}

	public function register_page(): void {
		add_management_page(
			__( 'Store Suite Demo', 'store-suite-core' ),
			__( 'Store Suite Demo', 'store-suite-core' ),
			'manage_woocommerce',
			'store-suite-demo',
			array( $this, 'render_page' )
		);
	}

	public function render_page(): void {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			wp_die( esc_html__( 'You do not have permission to manage store demo data.', 'store-suite-core' ) );
		}

		$created = isset( $_GET['store_suite_created'] ) ? absint( $_GET['store_suite_created'] ) : null; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		?>
		<div class="wrap store-suite-demo-page">
			<h1><?php esc_html_e( 'Store Suite demo catalog', 'store-suite-core' ); ?></h1>
			<p><?php esc_html_e( 'Create a portfolio-ready catalog with four collections and eight realistic products. Existing demo SKUs are preserved and will not be duplicated.', 'store-suite-core' ); ?></p>

			<?php if ( null !== $created ) : ?>
				<div class="notice notice-success inline"><p><?php echo esc_html( sprintf( _n( '%d product was created.', '%d products were created.', $created, 'store-suite-core' ), $created ) ); ?></p></div>
			<?php endif; ?>

			<div class="store-suite-demo-card">
				<h2><?php esc_html_e( 'Included collections', 'store-suite-core' ); ?></h2>
				<p><?php esc_html_e( 'Dining, Living, Lighting and Objects — complete with prices, inventory, descriptions, merchandising badges and craft details.', 'store-suite-core' ); ?></p>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="store_suite_seed">
					<?php wp_nonce_field( 'store_suite_seed_catalog' ); ?>
					<?php submit_button( __( 'Create demo catalog', 'store-suite-core' ), 'primary', 'submit', false ); ?>
				</form>
			</div>
		</div>
		<?php
	}

	public function handle_seed_request(): void {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			wp_die( esc_html__( 'You do not have permission to generate demo data.', 'store-suite-core' ) );
		}

		check_admin_referer( 'store_suite_seed_catalog' );
		$result = self::seed_catalog();

		wp_safe_redirect(
			add_query_arg(
				array(
					'page'                => 'store-suite-demo',
					'store_suite_created' => $result['created'],
				),
				admin_url( 'tools.php' )
			)
		);
		exit;
	}

	public static function seed_catalog(): array {
		$category_ids = self::create_categories();
		$created      = 0;
		$preserved    = 0;

		foreach ( self::products() as $index => $data ) {
			if ( wc_get_product_id_by_sku( $data['sku'] ) ) {
				++$preserved;
				continue;
			}

			$product = new WC_Product_Simple();
			$product->set_name( $data['name'] );
			$product->set_slug( sanitize_title( $data['name'] ) );
			$product->set_sku( $data['sku'] );
			$product->set_status( 'publish' );
			$product->set_catalog_visibility( 'visible' );
			$product->set_description( $data['description'] );
			$product->set_short_description( $data['short_description'] );
			$product->set_regular_price( $data['price'] );
			$product->set_price( $data['price'] );
			$product->set_manage_stock( true );
			$product->set_stock_quantity( $data['stock'] );
			$product->set_stock_status( 'instock' );
			$product->set_category_ids( array( $category_ids[ $data['category'] ] ) );
			$product->set_featured( $index < 8 );
			$product->update_meta_data( '_store_suite_artisan', $data['artisan'] );
			$product->update_meta_data( '_store_suite_lead_time', $data['lead_time'] );
			$product->update_meta_data( '_store_suite_badge', $data['badge'] );
			$product->save();
			++$created;
		}

		self::create_store_pages_and_menu();
		update_option( 'store_suite_demo_seeded_at', current_time( 'mysql' ) );

		return array(
			'created'   => $created,
			'preserved' => $preserved,
		);
	}

	private static function create_categories(): array {
		$categories = array(
			'Dining'   => 'Tables, seating and serving pieces for gathering well.',
			'Living'   => 'Quiet furniture and textiles for everyday comfort.',
			'Lighting' => 'Warm, considered light for rooms and workspaces.',
			'Objects'  => 'Useful smaller pieces with material character.',
		);
		$ids        = array();

		foreach ( $categories as $name => $description ) {
			$existing = term_exists( $name, 'product_cat' );

			if ( $existing ) {
				$ids[ $name ] = (int) ( is_array( $existing ) ? $existing['term_id'] : $existing );
				continue;
			}

			$created = wp_insert_term(
				$name,
				'product_cat',
				array(
					'description' => $description,
					'slug'        => sanitize_title( $name ),
				)
			);

			if ( ! is_wp_error( $created ) ) {
				$ids[ $name ] = (int) $created['term_id'];
			}
		}

		return $ids;
	}

	private static function create_store_pages_and_menu(): void {
		$home_id = self::ensure_page(
			'Home',
			'Welcome to CraftCommerce — a considered collection of useful, lasting pieces.'
		);
		$story_id = self::ensure_page(
			'Our Story',
			'CraftCommerce works with independent studios that share a commitment to responsible materials, useful design and lasting construction.'
		);

		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $home_id );

		$menu_name = 'CraftCommerce Navigation';
		$menu      = wp_get_nav_menu_object( $menu_name );

		if ( ! $menu ) {
			$menu_id = wp_create_nav_menu( $menu_name );

			if ( ! is_wp_error( $menu_id ) ) {
				self::add_page_to_menu( $menu_id, $home_id, 'Home' );
				self::add_page_to_menu( $menu_id, wc_get_page_id( 'shop' ), 'Shop' );
				self::add_page_to_menu( $menu_id, $story_id, 'Our story' );
				self::add_page_to_menu( $menu_id, wc_get_page_id( 'myaccount' ), 'Account' );

				$locations            = get_theme_mod( 'nav_menu_locations', array() );
				$locations['primary'] = $menu_id;
				$locations['footer']  = $menu_id;
				set_theme_mod( 'nav_menu_locations', $locations );
			}
		}
	}

	private static function ensure_page( string $title, string $content ): int {
		$existing = get_page_by_path( sanitize_title( $title ) );

		if ( $existing instanceof WP_Post ) {
			return (int) $existing->ID;
		}

		return (int) wp_insert_post(
			array(
				'post_title'   => $title,
				'post_name'    => sanitize_title( $title ),
				'post_content' => $content,
				'post_status'  => 'publish',
				'post_type'    => 'page',
			)
		);
	}

	private static function add_page_to_menu( int $menu_id, int $page_id, string $label ): void {
		if ( $page_id <= 0 ) {
			return;
		}

		wp_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-title'     => $label,
				'menu-item-object'    => 'page',
				'menu-item-object-id' => $page_id,
				'menu-item-type'      => 'post_type',
				'menu-item-status'    => 'publish',
			)
		);
	}

	private static function products(): array {
		return array(
			array(
				'name'              => 'Arco Oak Dining Table',
				'sku'               => 'craft-arco-table',
				'category'          => 'Dining',
				'price'             => '1290',
				'stock'             => 6,
				'artisan'           => 'Taller Norte, Barcelona',
				'lead_time'         => 'Made to order in 4–6 weeks',
				'badge'             => 'bestseller',
				'short_description' => 'A solid oak table with softened edges and generous proportions.',
				'description'       => 'The Arco table is built from responsibly sourced European oak. Traditional joinery and a natural oil finish allow the grain to remain the central detail.',
			),
			array(
				'name'              => 'Lina Woven Chair',
				'sku'               => 'craft-lina-chair',
				'category'          => 'Dining',
				'price'             => '340',
				'stock'             => 14,
				'artisan'           => 'Casa Forma, Valencia',
				'lead_time'         => 'Ships in 5–7 business days',
				'badge'             => 'new',
				'short_description' => 'A light oak chair with a hand-woven paper cord seat.',
				'description'       => 'Lina balances a slim silhouette with everyday durability. Each seat is woven by hand and develops a gentle patina with use.',
			),
			array(
				'name'              => 'Mora Linen Lounge Chair',
				'sku'               => 'craft-mora-lounge',
				'category'          => 'Living',
				'price'             => '790',
				'stock'             => 5,
				'artisan'           => 'Estudio Lento, Girona',
				'lead_time'         => 'Made to order in 3–4 weeks',
				'badge'             => 'limited',
				'short_description' => 'Relaxed seating in washed linen and an exposed ash frame.',
				'description'       => 'A deep, softly structured lounge chair made for reading and quiet evenings. The removable linen cover can be professionally cleaned.',
			),
			array(
				'name'              => 'Nido Wool Throw',
				'sku'               => 'craft-nido-throw',
				'category'          => 'Living',
				'price'             => '145',
				'stock'             => 22,
				'artisan'           => 'Telar Sur, Granada',
				'lead_time'         => 'Ships in 2–3 business days',
				'badge'             => 'bestseller',
				'short_description' => 'A substantial wool throw woven in a quiet natural palette.',
				'description'       => 'Nido uses traceable Spanish wool, washed for softness and finished with hand-knotted edges. Warm without excessive weight.',
			),
			array(
				'name'              => 'Orbe Table Lamp',
				'sku'               => 'craft-orbe-lamp',
				'category'          => 'Lighting',
				'price'             => '285',
				'stock'             => 11,
				'artisan'           => 'Luz Local, Madrid',
				'lead_time'         => 'Ships in 5–7 business days',
				'badge'             => 'new',
				'short_description' => 'A compact ceramic lamp with warm, diffused light.',
				'description'       => 'Thrown and glazed by hand, every Orbe base varies slightly. A linen shade softens the light for bedside tables and desks.',
			),
			array(
				'name'              => 'Senda Pendant Light',
				'sku'               => 'craft-senda-pendant',
				'category'          => 'Lighting',
				'price'             => '420',
				'stock'             => 8,
				'artisan'           => 'Luz Local, Madrid',
				'lead_time'         => 'Made to order in 2–3 weeks',
				'badge'             => 'limited',
				'short_description' => 'A sculptural pendant in folded natural-fibre paper.',
				'description'       => 'Senda casts a calm pool of light while remaining visually light in the room. Supplied with an adjustable textile cable and ceiling rose.',
			),
			array(
				'name'              => 'Piedra Serving Board',
				'sku'               => 'craft-piedra-board',
				'category'          => 'Objects',
				'price'             => '78',
				'stock'             => 30,
				'artisan'           => 'Taller Norte, Barcelona',
				'lead_time'         => 'Ships in 2–3 business days',
				'badge'             => '',
				'short_description' => 'An organically shaped walnut board for serving and display.',
				'description'       => 'Each board follows the natural movement of the timber. Finished with food-safe oil and designed to be used on both sides.',
			),
			array(
				'name'              => 'Calma Stoneware Vase',
				'sku'               => 'craft-calma-vase',
				'category'          => 'Objects',
				'price'             => '96',
				'stock'             => 18,
				'artisan'           => 'Barro Vivo, Mallorca',
				'lead_time'         => 'Ships in 3–5 business days',
				'badge'             => 'new',
				'short_description' => 'A hand-thrown stoneware vessel with a tactile matte glaze.',
				'description'       => 'Calma is equally useful with a few branches or left empty. The reactive glaze creates subtle variations that make every vessel distinct.',
			),
		);
	}
}
