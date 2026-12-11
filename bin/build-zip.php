<?php
/**
 * Build a WordPress.org-ready zip into releases/.
 *
 * Usage:
 *   php bin/build-zip.php
 *   php bin/build-zip.php --version=1.4.0
 *
 * From Docker (project root):
 *   docker compose exec -T php php /var/www/html/wp-content/plugins/disable-extras/bin/build-zip.php
 *
 * @package Disable_Extras
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	if ( PHP_SAPI !== 'cli' ) {
		exit;
	}
}

// phpcs:disable WordPress.WP.AlternativeFunctions -- CLI build; WP_Filesystem is not bootstrapped.
// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- CLI stdout/stderr.
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals -- script-local CLI variables.

$disable_extras_plugin_root = dirname( __DIR__ );
$disable_extras_plugin_slug = 'disable-extras';

$disable_extras_version = null;
foreach ( $argv as $disable_extras_arg ) {
	if ( str_starts_with( $disable_extras_arg, '--version=' ) ) {
		$disable_extras_version = substr( $disable_extras_arg, 10 );
	}
}

if ( $disable_extras_version === null || $disable_extras_version === '' ) {
	$disable_extras_main = file_get_contents( $disable_extras_plugin_root . '/disable-extras.php' );
	if ( $disable_extras_main === false || ! preg_match( '/^\s*\*\s*Version:\s*(.+)$/mi', $disable_extras_main, $disable_extras_m ) ) {
		fwrite( STDERR, "Cannot detect plugin version.\n" );
		exit( 1 );
	}
	$disable_extras_version = trim( $disable_extras_m[1] );
}

$disable_extras_version = preg_replace( '/[^0-9a-zA-Z.\-_]/', '', $disable_extras_version ) ?? '';
if ( $disable_extras_version === '' ) {
	fwrite( STDERR, "Invalid version.\n" );
	exit( 1 );
}

if ( ! class_exists( 'ZipArchive' ) ) {
	fwrite( STDERR, "ZipArchive extension is required.\n" );
	exit( 1 );
}

$disable_extras_releases_dir = $disable_extras_plugin_root . '/releases';
if ( ! is_dir( $disable_extras_releases_dir ) && ! mkdir( $disable_extras_releases_dir, 0755, true ) && ! is_dir( $disable_extras_releases_dir ) ) {
	fwrite( STDERR, "Cannot create releases directory.\n" );
	exit( 1 );
}

$disable_extras_zip_name = "{$disable_extras_plugin_slug}-{$disable_extras_version}.zip";
$disable_extras_zip_path = $disable_extras_releases_dir . '/' . $disable_extras_zip_name;

$disable_extras_exclude_dir_names = [
	'.git'     => true,
	'releases' => true,
	'bin'      => true,
	'tests'    => true,
];

$disable_extras_exclude_file_names = [
	'.gitignore'     => true,
	'.gitattributes' => true,
	'.distignore'    => true,
	'.DS_Store'      => true,
];

if ( is_file( $disable_extras_zip_path ) ) {
	unlink( $disable_extras_zip_path );
}

$disable_extras_zip = new ZipArchive();
if ( $disable_extras_zip->open( $disable_extras_zip_path, ZipArchive::CREATE ) !== true ) {
	fwrite( STDERR, "Cannot create zip: {$disable_extras_zip_path}\n" );
	exit( 1 );
}

$disable_extras_iterator = new RecursiveIteratorIterator(
	new RecursiveDirectoryIterator( $disable_extras_plugin_root, FilesystemIterator::SKIP_DOTS ),
	RecursiveIteratorIterator::SELF_FIRST
);

$disable_extras_added = 0;
/** @var SplFileInfo $disable_extras_file */
foreach ( $disable_extras_iterator as $disable_extras_file ) {
	$disable_extras_absolute = $disable_extras_file->getPathname();
	$disable_extras_relative = substr( $disable_extras_absolute, strlen( $disable_extras_plugin_root ) + 1 );
	$disable_extras_relative = str_replace( '\\', '/', $disable_extras_relative );

	$disable_extras_parts = explode( '/', $disable_extras_relative );
	if ( isset( $disable_extras_exclude_dir_names[ $disable_extras_parts[0] ] ) ) {
		continue;
	}

	$disable_extras_base = basename( $disable_extras_relative );
	if ( isset( $disable_extras_exclude_file_names[ $disable_extras_base ] ) ) {
		continue;
	}

	if ( $disable_extras_file->isDir() ) {
		$disable_extras_zip->addEmptyDir( $disable_extras_plugin_slug . '/' . $disable_extras_relative );
		continue;
	}

	if ( ! $disable_extras_file->isFile() ) {
		continue;
	}

	$disable_extras_zip->addFile( $disable_extras_absolute, $disable_extras_plugin_slug . '/' . $disable_extras_relative );
	$disable_extras_added++;
}

$disable_extras_zip->close();

if ( $disable_extras_added < 1 || ! is_file( $disable_extras_zip_path ) ) {
	fwrite( STDERR, "Zip build failed.\n" );
	exit( 1 );
}

$disable_extras_size = filesize( $disable_extras_zip_path );
echo "Created: {$disable_extras_zip_path}\n";
echo "Files: {$disable_extras_added}\n";
echo 'Size: ' . ( $disable_extras_size !== false ? (string) $disable_extras_size : '?' ) . " bytes\n";
exit( 0 );
