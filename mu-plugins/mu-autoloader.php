<?php
/**
 * This file is for loading all mu-plugins within subfolders
 * where the PHP file name is exactly like the directory name + .php.
 *
 * Example: /mu-tools/mu-tools.php
 */

foreach ( glob( __DIR__ . '/*', GLOB_ONLYDIR ) as $_dir ) {
	if ( file_exists( $_dir . DIRECTORY_SEPARATOR . basename( $_dir ) . '.php' ) ) {
		require_once $_dir . DIRECTORY_SEPARATOR . basename( $_dir ) . '.php';
	}
}

// Unset variables.
unset( $_dir );
