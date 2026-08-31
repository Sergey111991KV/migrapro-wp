<?php
/**
 * Safe getters for ACF values with static fallbacks from the mockup.
 *
 * @package Migrapro
 */

declare(strict_types=1);

/**
 * @param string $key ACF field name.
 * @param mixed  $default Fallback when ACF is missing or the field is empty.
 * @param int|string $post_id Post ID or 'option'.
 * @return mixed
 */
function migrapro_field(string $key, mixed $default = '', int|string $post_id = 0): mixed
{
  if (function_exists('get_field')) {
    $value = $post_id ? get_field($key, $post_id) : get_field($key);
    if ($value !== null && $value !== false && $value !== '') {
      return $value;
    }
  }

  return $default;
}

function migrapro_option(string $key, mixed $default = ''): mixed
{
  return migrapro_field($key, $default, 'option');
}

function migrapro_asset(string $relative): string
{
  return get_template_directory_uri() . '/assets/' . ltrim($relative, '/');
}

function migrapro_image_url(mixed $image, string $fallback_relative): string
{
  if (is_array($image) && !empty($image['url'])) {
    return (string) $image['url'];
  }

  if (is_numeric($image)) {
    $url = wp_get_attachment_image_url((int) $image, 'full');
    if ($url) {
      return $url;
    }
  }

  if (is_string($image) && $image !== '') {
    return $image;
  }

  return migrapro_asset($fallback_relative);
}
