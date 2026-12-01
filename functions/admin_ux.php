<?php

/** Admin interface for car offers. */
if (!defined('ABSPATH')) exit;

add_action('admin_enqueue_scripts', function()
{
	$quicktags = <<<'JS'
QTags.addButton('customtheme_paragraph', 'p', '<p>', '</p>');
QTags.addButton('customtheme_styled', 'Stylowane', '<div class="wyswig">', '</div>');
JS;

	wp_add_inline_script('quicktags', $quicktags);
});
