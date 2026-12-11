<?php

namespace Disable_Extras\Tests;

defined( 'ABSPATH' ) || exit;

abstract class Test_Case {
	/** @var list<string> */
	private array $failures = [];

	/** @var mixed */
	private $options_backup;

	/** @var mixed */
	private $locks_backup;

	abstract public function name(): string;

	abstract public function run(): void;

	public function set_up(): void {
		$this->failures = [];
		$this->options_backup = get_option( DISABLE_EXTRAS_OPTION, null );
		$this->locks_backup = $GLOBALS['disable_extras_external_constant_locks'] ?? [];
	}

	public function tear_down(): void {
		$GLOBALS['disable_extras_external_constant_locks'] = $this->locks_backup;

		if ( $this->options_backup === null || $this->options_backup === false ) {
			delete_option( DISABLE_EXTRAS_OPTION );
		} else {
			update_option( DISABLE_EXTRAS_OPTION, $this->options_backup, false );
		}
	}

	/**
	 * @return list<string>
	 */
	public function failures(): array {
		return $this->failures;
	}

	public function record_exception( \Throwable $e ): void {
		$this->failures[] = 'Exception: ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine();
	}

	protected function assert_true( bool $condition, string $message ): void {
		if ( ! $condition ) {
			$this->failures[] = $message;
		}
	}

	protected function assert_false( bool $condition, string $message ): void {
		$this->assert_true( ! $condition, $message );
	}
}
