<?php
/**
 * Theme supports, menus, assets.
 *
 * @package Migrapro
 */

declare(strict_types=1);

add_action('after_setup_theme', static function (): void {
  add_theme_support('title-tag');
  add_theme_support('post-thumbnails');
  add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);
  add_theme_support('custom-logo', [
    'height' => 56,
    'width' => 220,
    'flex-height' => true,
    'flex-width' => true,
  ]);

  register_nav_menus([
    'primary' => __('Primary menu', 'migrapro'),
  ]);
});

add_action('wp_enqueue_scripts', static function (): void {
  $theme_uri = get_template_directory_uri();
  $theme_dir = get_template_directory();

  wp_enqueue_style(
    'migrapro-fonts',
    'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap',
    [],
    '1.0.0'
  );

  $css_path = $theme_dir . '/assets/css/main.css';
  wp_enqueue_style(
    'migrapro-main',
    $theme_uri . '/assets/css/main.css',
    ['migrapro-fonts'],
    file_exists($css_path) ? (string) filemtime($css_path) : '1.0.0'
  );

  $js_path = $theme_dir . '/assets/js/main.js';
  wp_enqueue_script(
    'migrapro-main',
    $theme_uri . '/assets/js/main.js',
    [],
    file_exists($js_path) ? (string) filemtime($js_path) : '1.0.0',
    true
  );
});

add_filter('document_title_parts', static function (array $parts): array {
  if (is_front_page()) {
    $parts['title'] = get_bloginfo('name');
    unset($parts['tagline']);
  }

  return $parts;
});
