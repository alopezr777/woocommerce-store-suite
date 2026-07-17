<?php
/**
 * WP-CLI demo command.
 *
 * @package StoreSuiteCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Store_Suite_CLI_Command {
	/**
	 * Generate the Store Suite demo catalog.
	 *
	 * ## OPTIONS
	 *
	 * [--yes]
	 * : Skip the confirmation prompt.
	 *
	 * ## EXAMPLES
	 *
	 *     wp store-suite seed --yes
	 *
	 * @param array $args Positional arguments.
	 * @param array $assoc_args Named arguments.
	 */
	public function __invoke( array $args, array $assoc_args ): void {
		unset( $args );

		if ( ! isset( $assoc_args['yes'] ) ) {
			WP_CLI::confirm( 'Create the CraftCommerce demo catalog?' );
		}

		$result = Store_Suite_Demo_Data::seed_catalog();

		WP_CLI::success(
			sprintf(
				'Catalog ready: %1$d created, %2$d already present.',
				$result['created'],
				$result['preserved']
			)
		);
	}
}
