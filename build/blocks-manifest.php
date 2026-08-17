<?php
// This file is generated. Do not modify it manually.
return array(
	'roomstay-index' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'roomstay/index',
		'version' => '1.0.0',
		'title' => 'Roomstay Index',
		'category' => 'widgets',
		'icon' => 'admin-multisite',
		'description' => 'Roomstay.io index block for Heyscape',
		'example' => array(
			
		),
		'supports' => array(
			'html' => false
		),
		'attributes' => array(
			'locationId' => array(
				'default' => null,
				'type' => 'string'
			)
		),
		'textdomain' => 'roomstay',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'viewScript' => 'file:./view.js',
		'render' => 'file:./render.php'
	),
	'roomstay-inline' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'roomstay/inline',
		'version' => '1.0.0',
		'title' => 'Roomstay Inline',
		'category' => 'widgets',
		'icon' => 'admin-multisite',
		'description' => 'Roomstay.io inline block for Heyscape',
		'example' => array(
			
		),
		'supports' => array(
			'html' => false
		),
		'attributes' => array(
			'locationId' => array(
				'default' => null,
				'type' => 'string'
			),
			'roomCode' => array(
				'default' => null,
				'type' => 'integer'
			)
		),
		'textdomain' => 'roomstay',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'viewScript' => 'file:./view.js',
		'render' => 'file:./render.php'
	),
	'roomstay-wizard' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'roomstay/wizard',
		'version' => '1.0.0',
		'title' => 'Roomstay Wizard',
		'category' => 'widgets',
		'icon' => 'admin-multisite',
		'description' => 'Roomstay.io wizard block for Heyscape',
		'example' => array(
			
		),
		'supports' => array(
			'html' => false
		),
		'attributes' => array(
			'locationId' => array(
				'default' => null,
				'type' => 'string'
			)
		),
		'textdomain' => 'roomstay',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'viewScript' => 'file:./view.js',
		'render' => 'file:./render.php'
	)
);
