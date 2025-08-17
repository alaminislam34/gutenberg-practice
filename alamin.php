<?php
/**
 * Plugin Name:       Alamin
 * Description:       Example block scaffolded with Create Block tool.
 * Version:           0.1.0
 * Requires at least: 6.7
 * Requires PHP:      7.4
 * Author:            The WordPress Contributors
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       alamin
 *
 * @package CreateBlock
 */

if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}
/**
 * Registers the block using a `blocks-manifest.php` file, which improves the performance of block type registration.
 * Behind the scenes, it also registers all assets so they can be enqueued
 * through the block editor in the corresponding context.
 *
 * @see https://make.wordpress.org/core/2025/03/13/more-efficient-block-type-registration-in-6-8/
 * @see https://make.wordpress.org/core/2024/10/17/new-block-type-registration-apis-to-improve-performance-in-wordpress-6-7/
 */
function create_block_alamin_giveaway_block_init()
{
	$dir = dirname(__FILE__);

	$script_asset_path = "$dir/build/index.asset.php";
	if (!file_exists($script_asset_path)) {
		throw new Error(
			'You need to run `npm start` or `npm run build` for the "create-block/alamin-giveaway" block first.'
		);
	}
	$index_js = 'build/index.js';
	$script_asset = require($script_asset_path);
	wp_register_script(
		'create-block-alamin-giveaway-block-editor',
		plugins_url($index_js, __FILE__),
		$script_asset['dependencies'],
		$script_asset['version']
	);
	wp_set_script_translations('create-block-alamin-giveaway-block-editor', 'alamin-giveaway');

	$editor_css = 'build/index.css';
	wp_register_style(
		'create-block-alamin-giveaway-block-editor',
		plugins_url($editor_css, __FILE__),
		array(),
		filemtime("$dir/$editor_css")
	);

	$style_css = 'build/style-index.css';
	wp_register_style(
		'create-block-alamin-giveaway-block',
		plugins_url($style_css, __FILE__),
		array(),
		filemtime("$dir/$style_css")
	);

	register_block_type('create-block/alamin-giveaway', array(
		'editor_script' => 'create-block-alamin-giveaway-block-editor',
		'editor_style' => 'create-block-alamin-giveaway-block-editor',
		'style' => 'create-block-alamin-giveaway-block',
	));
}
add_action('init', 'create_block_alamin_giveaway_block_init');