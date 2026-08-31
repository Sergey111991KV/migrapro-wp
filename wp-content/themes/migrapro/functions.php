<?php
/**
 * Theme bootstrap stub. Full setup lands on feature/header-hero.
 *
 * @package Migrapro
 */

add_action('after_setup_theme', static function (): void {
  add_theme_support('title-tag');
});
