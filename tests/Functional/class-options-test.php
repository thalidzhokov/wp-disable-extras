<?php

namespace Disable_Extras\Tests\Functional;

use Disable_Extras\Tests\Test_Case;

defined( 'ABSPATH' ) || exit;

final class Options_Test extends Test_Case {
	public function name(): string {
		return 'Options merge and sanitize';
	}

	public function run(): void {
		$defaults = disable_extras_default_options();
		$this->assert_true( $defaults['wp']['emoji'], 'emoji is on by default' );
		$this->assert_false( $defaults['wp']['xmlrpc'], 'xmlrpc is off by default' );

		update_option(
			DISABLE_EXTRAS_OPTION,
			[
				'wp' => [
					'emoji' => '0',
					'not_a_key' => '1',
				],
			],
			false
		);
		$options = disable_extras_get_options();
		$this->assert_false( $options['wp']['emoji'], 'stored 0 is off' );
		$this->assert_false( isset( $options['wp']['not_a_key'] ), 'unknown key is dropped' );
		$this->assert_true( $options['wp']['generator'], 'missing key keeps the default' );
		$this->assert_true( $options['yoast']['premium_redirects'], 'missing group keeps defaults' );

		$sanitized = disable_extras_sanitize_options( 'nope' );
		$this->assert_false( $sanitized['wp']['emoji'], 'non-array sanitize keeps the current option' );

		$sanitized = disable_extras_sanitize_options(
			[
				'wp' => [
					'emoji' => '1',
					'not_a_key' => '1',
				],
				'bogus' => [
					'x' => '1',
				],
			]
		);
		$this->assert_true( $sanitized['wp']['emoji'], 'posted 1 turns emoji on' );
		$this->assert_false( $sanitized['wp']['generator'], 'omitted key in a posted group is off' );
		$this->assert_false( isset( $sanitized['wp']['not_a_key'] ), 'sanitize drops unknown keys' );
		$this->assert_false( isset( $sanitized['bogus'] ), 'sanitize drops unknown groups' );

		$locks = $GLOBALS['disable_extras_external_constant_locks'] ?? [];
		$locks['wp.emoji'] = true;
		$GLOBALS['disable_extras_external_constant_locks'] = $locks;
		$this->assert_false( disable_extras_is_enabled( 'wp', 'emoji' ), 'wp-config lock wins over the option' );

		$sanitized = disable_extras_sanitize_options(
			[
				'wp' => [
					'emoji' => '1',
				],
			]
		);
		$this->assert_false( $sanitized['wp']['emoji'], 'locked key ignores the posted value' );

		$this->assert_false(
			disable_extras_constant_matches_disable( 'DISABLE_EXTRAS_NOT_DEFINED', true ),
			'undefined constant does not lock an option'
		);
	}
}
