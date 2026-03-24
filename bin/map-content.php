#!/usr/bin/env php
<?php

if ( $argc < 2 ) {
	fwrite( STDERR, "Usage: php bin/map-content.php <input.json>\n" );
	exit( 1 );
}

$input = file_get_contents( $argv[1] );
$records = json_decode( $input, true );

if ( ! is_array( $records ) ) {
	fwrite( STDERR, "Input must be a JSON array.\n" );
	exit( 1 );
}

$mapped = array_map(
	static function( $record ) {
		return array(
			'post_title'   => $record['title'] ?? '',
			'post_content' => $record['body'] ?? '',
			'post_status'  => 'draft',
		);
	},
	$records
);

echo json_encode( $mapped, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES ) . PHP_EOL;
