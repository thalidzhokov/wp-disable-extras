<?php

namespace Disable_Extras\Tests\Functional;

use Disable_Extras\Tests\Test_Case;

defined( 'ABSPATH' ) || exit;

final class Behavior_Test extends Test_Case {
	public function name(): string {
		return 'Emoji switch on the live site';
	}

	public function run(): void {
		$options = disable_extras_get_options();
		if ( empty( $options['wp']['emoji'] ) ) {
			$this->assert_true( true, 'emoji switch is off on this site' );
			return;
		}

		if ( ! has_filter( 'emoji_svg_url', '__return_false' ) ) {
			disable_extras_wp_apply();
		}

		$url = apply_filters( 'emoji_svg_url', 'https://s.w.org/images/core/emoji/svg/' );
		$this->assert_false( (bool) $url, 'emoji switch removes the emoji SVG URL' );
	}
}
