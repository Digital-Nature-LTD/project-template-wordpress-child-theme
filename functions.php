<?php

/** Add appropriate theme styles for this page template */
function thistheme_enqueue_styles(): void
{
	wp_enqueue_style('thistheme_common_style', get_stylesheet_directory_uri().'/style-common.css', ['digital_nature_common_style'], wp_get_theme()->get( 'Version' ));
	wp_style_add_data('thistheme_common_style', 'rtl', 'replace');

    wp_enqueue_style('thistheme_style', get_stylesheet_uri(), [], wp_get_theme()->get( 'Version' ));
    wp_style_add_data('thistheme_style', 'rtl', 'replace');

    wp_enqueue_script('thistheme-frontend', get_template_directory_uri() . '/public/assets/js/editor/thistheme-frontend.js', ['digital_nature_editor_styles'], wp_get_theme()->get('Version'));
}
add_action('wp_enqueue_scripts', 'thistheme_enqueue_styles');

/** Add theme styles for use in the editor */
function thistheme_enqueue_block_editor_assets()
{
	wp_enqueue_style('thistheme_common_style', get_stylesheet_directory_uri().'/style-common.css', ['digital_nature_common_style'], wp_get_theme()->get( 'Version' ));
	wp_style_add_data('thistheme_common_style', 'rtl', 'replace');

    wp_enqueue_style('thistheme_editor_styles', get_stylesheet_directory_uri().'/style-editor.css', ['digital_nature_editor_styles'], wp_get_theme()->get( 'Version' ));
    wp_style_add_data('thistheme_editor_styles', 'rtl', 'replace');

    wp_enqueue_script('thistheme-editor', get_template_directory_uri() . '/public/assets/js/editor/thistheme-editor.js', ['digital-nature-editor'], wp_get_theme()->get('Version'));
}
add_action('enqueue_block_editor_assets', 'thistheme_enqueue_block_editor_assets');
