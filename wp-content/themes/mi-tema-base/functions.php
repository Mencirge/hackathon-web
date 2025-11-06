<?php
function mi_tema_base_scripts() {
  wp_enqueue_style('mi-tema-base', get_stylesheet_uri());
}
add_action('wp_enqueue_scripts', 'mi_tema_base_scripts');
