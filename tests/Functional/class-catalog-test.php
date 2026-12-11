<?php

namespace Disable_Extras\Tests\Functional;

use Disable_Extras\Tests\Test_Case;

defined( 'ABSPATH' ) || exit;

final class Catalog_Test extends Test_Case {
	public function name(): string {
		return 'Settings catalog';
	}

	public function run(): void {
		$defaults = disable_extras_default_options();
		$labels = disable_extras_option_labels();
		$sections = disable_extras_option_sections();
		$hints = disable_extras_option_hints();

		foreach ( $defaults as $group => $items ) {
			$this->assert_true( isset( $labels[ $group ] ), "labels exist for {$group}" );
			$this->assert_true( isset( $sections[ $group ] ), "sections exist for {$group}" );

			$section_keys = [];
			foreach ( $sections[ $group ] as $section ) {
				foreach ( $section['keys'] as $key ) {
					$section_keys[ $key ] = true;
					$this->assert_true( array_key_exists( $key, $items ), "section key {$group}.{$key} is an option" );
				}
			}

			foreach ( array_keys( $items ) as $key ) {
				$this->assert_true( isset( $labels[ $group ][ $key ] ), "label exists for {$group}.{$key}" );
				$this->assert_true( isset( $section_keys[ $key ] ), "section lists {$group}.{$key}" );
			}

			foreach ( array_keys( $hints[ $group ] ?? [] ) as $key ) {
				$this->assert_true( array_key_exists( $key, $items ), "hint {$group}.{$key} matches an option" );
			}
		}
	}
}
