<?php
/**
 * CLI entry: php tests/run.php
 *
 * From Docker:
 *   docker compose exec -T php php /var/www/html/wp-content/plugins/disable-extras/tests/run.php
 *
 * @package Disable_Extras
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	if ( PHP_SAPI !== 'cli' ) {
		exit;
	}

	// phpcs:disable WordPress.WP.AlternativeFunctions.file_system_operations_fwrite -- CLI before WP bootstrap.
	// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals -- bootstrap locals.
	$disable_extras_plugin_root = dirname( __DIR__ );
	$disable_extras_wp_load     = dirname( $disable_extras_plugin_root, 3 ) . '/wp-load.php';

	if ( ! is_readable( $disable_extras_wp_load ) ) {
		fwrite( STDERR, "Cannot find wp-load.php at {$disable_extras_wp_load}\n" );
		exit( 1 );
	}

	require_once $disable_extras_wp_load;
	// phpcs:enable
}

define( 'DISABLE_EXTRAS_RUNNING_TESTS', true );

require_once ABSPATH . 'wp-admin/includes/plugin.php';

if ( ! is_plugin_active( 'disable-extras/disable-extras.php' ) ) {
	$disable_extras_activated = activate_plugin( 'disable-extras/disable-extras.php' );
	if ( is_wp_error( $disable_extras_activated ) ) {
		// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fwrite -- CLI before the runner.
		fwrite( STDERR, $disable_extras_activated->get_error_message() . "\n" );
		exit( 1 );
	}
}

$disable_extras_plugin_root = dirname( __DIR__ );

require_once $disable_extras_plugin_root . '/tests/class-test-case.php';
require_once $disable_extras_plugin_root . '/tests/class-test-runner.php';
require_once $disable_extras_plugin_root . '/tests/Functional/class-options-test.php';
require_once $disable_extras_plugin_root . '/tests/Functional/class-catalog-test.php';
require_once $disable_extras_plugin_root . '/tests/Functional/class-behavior-test.php';

use Disable_Extras\Tests\Functional\Behavior_Test;
use Disable_Extras\Tests\Functional\Catalog_Test;
use Disable_Extras\Tests\Functional\Options_Test;
use Disable_Extras\Tests\Test_Runner;

// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- CLI entry local.
$disable_extras_runner = new Test_Runner();
$disable_extras_runner->add( new Options_Test() );
$disable_extras_runner->add( new Catalog_Test() );
$disable_extras_runner->add( new Behavior_Test() );

$disable_extras_exit_code = (int) $disable_extras_runner->run();
// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- process exit status, not HTML output.
exit( $disable_extras_exit_code );
