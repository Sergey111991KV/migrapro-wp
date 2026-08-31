<?php
/**
 * Site header: branding, contacts, WP primary menu, burger.
 *
 * @package Migrapro
 */

declare(strict_types=1);

$phone = (string) migrapro_option('header_phone', '+7 (495) 859-00-51');
$hours = (string) migrapro_option('header_hours', 'Пн–Пт: 09:00–18:00');
$rating = (string) migrapro_option('header_rating', '4,8 на Яндекс.Картах и 2ГИС');
$telegram = (string) migrapro_option('header_telegram', 'https://t.me/');
$max = (string) migrapro_option('header_max', 'https://max.ru/');
$cta_text = (string) migrapro_option('header_cta_text', 'Бесплатная консультация');
$cta_url = (string) migrapro_option('header_cta_url', '#consult');
$phone_href = 'tel:' . preg_replace('/[^\d+]/', '', $phone);
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#content"><?php esc_html_e('Skip to content', 'migrapro'); ?></a>
<header class="site-header" role="banner">
  <div class="container header__inner">
    <div class="header__top">
      <?php if (has_custom_logo()) : ?>
        <div class="logo"><?php the_custom_logo(); ?></div>
      <?php else : ?>
        <a class="logo" href="<?php echo esc_url(home_url('/')); ?>">
          <span class="logo__mark" aria-hidden="true">
            <img src="<?php echo esc_url(migrapro_asset('img/logo-mark.png')); ?>" alt="" width="52" height="52">
          </span>
          <span class="logo__text">
            <span class="logo__name">МИГРАПРО</span>
            <span class="logo__tagline">Российское миграционное агентство</span>
          </span>
        </a>
      <?php endif; ?>

      <p class="header__rating">
        <img class="header__stars" src="<?php echo esc_url(migrapro_asset('img/icons/stars.svg')); ?>" alt="" width="88" height="16">
        <span><?php echo esc_html($rating); ?></span>
      </p>

      <p class="header__contacts">
        <a class="header__phone" href="<?php echo esc_url($phone_href); ?>"><?php echo esc_html($phone); ?></a>
        <span class="header__hours"><?php echo esc_html($hours); ?></span>
      </p>

      <div class="header__messengers">
        <a class="header__icon" href="<?php echo esc_url($telegram); ?>" target="_blank" rel="noopener noreferrer">
          <img src="<?php echo esc_url(migrapro_asset('img/icons/telegram.svg')); ?>" alt="Telegram" width="32" height="32">
        </a>
        <a class="header__icon" href="<?php echo esc_url($max); ?>" target="_blank" rel="noopener noreferrer">
          <img src="<?php echo esc_url(migrapro_asset('img/icons/max.svg')); ?>" alt="MAX" width="32" height="32">
        </a>
      </div>

      <a class="btn btn--cta" href="<?php echo esc_url($cta_url); ?>"><?php echo esc_html($cta_text); ?></a>

      <button class="burger" type="button" aria-expanded="false" aria-controls="site-nav" data-burger>
        <span class="burger__lines" aria-hidden="true"></span>
        <span class="visually-hidden"><?php esc_html_e('Open menu', 'migrapro'); ?></span>
      </button>
    </div>

    <nav id="site-nav" class="header__nav" aria-label="<?php esc_attr_e('Primary', 'migrapro'); ?>" data-nav>
      <?php
      wp_nav_menu([
        'theme_location' => 'primary',
        'container' => false,
        'menu_class' => 'menu',
        'fallback_cb' => false,
        'depth' => 2,
      ]);
      ?>
      <a class="btn btn--cta header__cta-mobile" href="<?php echo esc_url($cta_url); ?>"><?php echo esc_html($cta_text); ?></a>
    </nav>
  </div>
</header>
