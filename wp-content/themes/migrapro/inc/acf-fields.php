<?php
/**
 * ACF local field groups: header options + front-page hero.
 *
 * @package Migrapro
 */

declare(strict_types=1);

add_action('acf/init', static function (): void {
  if (!function_exists('acf_add_options_page') || !function_exists('acf_add_local_field_group')) {
    return;
  }

  acf_add_options_page([
    'page_title' => 'Header settings',
    'menu_title' => 'Header',
    'menu_slug' => 'migrapro-header',
    'capability' => 'edit_theme_options',
    'redirect' => false,
    'position' => 60,
    'icon_url' => 'dashicons-align-wide',
  ]);

  acf_add_local_field_group([
    'key' => 'group_migrapro_header',
    'title' => 'Header content',
    'fields' => [
      [
        'key' => 'field_header_phone',
        'label' => 'Phone',
        'name' => 'header_phone',
        'type' => 'text',
        'default_value' => '+7 (495) 859-00-51',
      ],
      [
        'key' => 'field_header_hours',
        'label' => 'Working hours',
        'name' => 'header_hours',
        'type' => 'text',
        'default_value' => 'Пн–Пт: 09:00–18:00',
      ],
      [
        'key' => 'field_header_rating',
        'label' => 'Rating line',
        'name' => 'header_rating',
        'type' => 'text',
        'default_value' => '4,8 на Яндекс.Картах и 2ГИС',
      ],
      [
        'key' => 'field_header_telegram',
        'label' => 'Telegram URL',
        'name' => 'header_telegram',
        'type' => 'url',
        'default_value' => 'https://t.me/',
      ],
      [
        'key' => 'field_header_max',
        'label' => 'MAX messenger URL',
        'name' => 'header_max',
        'type' => 'url',
        'default_value' => 'https://max.ru/',
      ],
      [
        'key' => 'field_header_cta_text',
        'label' => 'CTA button text',
        'name' => 'header_cta_text',
        'type' => 'text',
        'default_value' => 'Бесплатная консультация',
      ],
      [
        'key' => 'field_header_cta_url',
        'label' => 'CTA button URL',
        'name' => 'header_cta_url',
        'type' => 'url',
        'default_value' => '#consult',
      ],
    ],
    'location' => [[['param' => 'options_page', 'operator' => '==', 'value' => 'migrapro-header']]],
  ]);

  acf_add_local_field_group([
    'key' => 'group_migrapro_hero',
    'title' => 'Hero',
    'fields' => [
      [
        'key' => 'field_hero_image',
        'label' => 'Hero image',
        'name' => 'hero_image',
        'type' => 'image',
        'return_format' => 'array',
        'preview_size' => 'medium',
        'instructions' => 'Illustration above the title. Layout stays stable if the image size changes.',
      ],
      [
        'key' => 'field_hero_title',
        'label' => 'Title',
        'name' => 'hero_title',
        'type' => 'textarea',
        'rows' => 2,
        'new_lines' => '',
        'default_value' => 'Миграционные услуги в Москве и Московской области',
      ],
      [
        'key' => 'field_hero_text',
        'label' => 'Lead text',
        'name' => 'hero_text',
        'type' => 'textarea',
        'rows' => 4,
        'default_value' => 'РВП, ВНЖ, гражданство РФ: собираем полный пакет документов и ведём дело до результата. Компаниям — легальное оформление иностранных сотрудников.',
      ],
      [
        'key' => 'field_hero_path_label',
        'label' => 'Path link text',
        'name' => 'hero_path_label',
        'type' => 'text',
        'default_value' => 'Выберите свой путь',
      ],
      [
        'key' => 'field_hero_path_url',
        'label' => 'Path link URL',
        'name' => 'hero_path_url',
        'type' => 'url',
        'default_value' => '#path',
      ],
      [
        'key' => 'field_hero_card_1_label',
        'label' => 'Card 1 label',
        'name' => 'hero_card_1_label',
        'type' => 'text',
        'default_value' => 'Иностранным гражданам',
      ],
      [
        'key' => 'field_hero_card_1_title',
        'label' => 'Card 1 title',
        'name' => 'hero_card_1_title',
        'type' => 'text',
        'default_value' => 'Оформляю статус себе или семье',
      ],
      [
        'key' => 'field_hero_card_1_text',
        'label' => 'Card 1 text',
        'name' => 'hero_card_1_text',
        'type' => 'textarea',
        'rows' => 3,
        'default_value' => 'Проверим основания, соберём документы и подадим без ошибок — РВП, ВНЖ, гражданство. Начните с консультации.',
      ],
      [
        'key' => 'field_hero_card_1_btn',
        'label' => 'Card 1 primary button',
        'name' => 'hero_card_1_btn',
        'type' => 'text',
        'default_value' => 'Бесплатная консультация',
      ],
      [
        'key' => 'field_hero_card_1_btn_url',
        'label' => 'Card 1 primary URL',
        'name' => 'hero_card_1_btn_url',
        'type' => 'url',
        'default_value' => '#consult',
      ],
      [
        'key' => 'field_hero_card_1_secondary',
        'label' => 'Card 1 secondary button',
        'name' => 'hero_card_1_secondary',
        'type' => 'text',
        'default_value' => 'Смотреть услуги и цены',
      ],
      [
        'key' => 'field_hero_card_1_secondary_url',
        'label' => 'Card 1 secondary URL',
        'name' => 'hero_card_1_secondary_url',
        'type' => 'url',
        'default_value' => '#services',
      ],
      [
        'key' => 'field_hero_card_2_label',
        'label' => 'Card 2 label',
        'name' => 'hero_card_2_label',
        'type' => 'text',
        'default_value' => 'Работодателям',
      ],
      [
        'key' => 'field_hero_card_2_title',
        'label' => 'Card 2 title',
        'name' => 'hero_card_2_title',
        'type' => 'text',
        'default_value' => 'Оформляю иностранных сотрудников',
      ],
      [
        'key' => 'field_hero_card_2_text',
        'label' => 'Card 2 text',
        'name' => 'hero_card_2_text',
        'type' => 'textarea',
        'rows' => 3,
        'default_value' => 'Разрешения на работу, ВКС, кадровые уведомления в МВД. Более 10 лет сопровождаем работодателей.',
      ],
      [
        'key' => 'field_hero_card_2_link',
        'label' => 'Card 2 text link',
        'name' => 'hero_card_2_link',
        'type' => 'text',
        'default_value' => 'Решение для работодателей',
      ],
      [
        'key' => 'field_hero_card_2_link_url',
        'label' => 'Card 2 text link URL',
        'name' => 'hero_card_2_link_url',
        'type' => 'url',
        'default_value' => '#employers',
      ],
      [
        'key' => 'field_hero_card_2_btn',
        'label' => 'Card 2 primary button',
        'name' => 'hero_card_2_btn',
        'type' => 'text',
        'default_value' => 'Бесплатная консультация',
      ],
      [
        'key' => 'field_hero_card_2_btn_url',
        'label' => 'Card 2 primary URL',
        'name' => 'hero_card_2_btn_url',
        'type' => 'url',
        'default_value' => '#consult',
      ],
      [
        'key' => 'field_hero_card_2_secondary',
        'label' => 'Card 2 secondary button',
        'name' => 'hero_card_2_secondary',
        'type' => 'text',
        'default_value' => 'Смотреть услуги и цены',
      ],
      [
        'key' => 'field_hero_card_2_secondary_url',
        'label' => 'Card 2 secondary URL',
        'name' => 'hero_card_2_secondary_url',
        'type' => 'url',
        'default_value' => '#services',
      ],
      [
        'key' => 'field_hero_offices',
        'label' => 'Offices line',
        'name' => 'hero_offices',
        'type' => 'text',
        'default_value' => 'офисы в Подольске и Одинцово',
      ],
      [
        'key' => 'field_hero_coverage',
        'label' => 'Coverage line',
        'name' => 'hero_coverage',
        'type' => 'text',
        'default_value' => 'РАБОТАЕМ ПО МОСКВЕ И МОСКОВСКОЙ ОБЛАСТИ',
      ],
    ],
    'location' => [[['param' => 'page_type', 'operator' => '==', 'value' => 'front_page']]],
  ]);
});
