<?php
/**
 * Front page: header is in header.php, this file is the hero only.
 *
 * @package Migrapro
 */

declare(strict_types=1);

get_header();

$title = (string) migrapro_field('hero_title', 'Миграционные услуги в Москве и Московской области');
$text = (string) migrapro_field(
  'hero_text',
  'РВП, ВНЖ, гражданство РФ: собираем полный пакет документов и ведём дело до результата. Компаниям — легальное оформление иностранных сотрудников.'
);
$path_label = (string) migrapro_field('hero_path_label', 'Выберите свой путь');
$path_url = (string) migrapro_field('hero_path_url', '#path');
$image_url = migrapro_image_url(migrapro_field('hero_image'), 'img/hero-visual.png');

$card1 = [
  'label' => (string) migrapro_field('hero_card_1_label', 'Иностранным гражданам'),
  'title' => (string) migrapro_field('hero_card_1_title', 'Оформляю статус себе или семье'),
  'text' => (string) migrapro_field('hero_card_1_text', 'Проверим основания, соберём документы и подадим без ошибок — РВП, ВНЖ, гражданство. Начните с консультации.'),
  'btn' => (string) migrapro_field('hero_card_1_btn', 'Бесплатная консультация'),
  'btn_url' => (string) migrapro_field('hero_card_1_btn_url', '#consult'),
  'secondary' => (string) migrapro_field('hero_card_1_secondary', 'Смотреть услуги и цены'),
  'secondary_url' => (string) migrapro_field('hero_card_1_secondary_url', '#services'),
];

$card2 = [
  'label' => (string) migrapro_field('hero_card_2_label', 'Работодателям'),
  'title' => (string) migrapro_field('hero_card_2_title', 'Оформляю иностранных сотрудников'),
  'text' => (string) migrapro_field('hero_card_2_text', 'Разрешения на работу, ВКС, кадровые уведомления в МВД. Более 10 лет сопровождаем работодателей.'),
  'link' => (string) migrapro_field('hero_card_2_link', 'Решение для работодателей'),
  'link_url' => (string) migrapro_field('hero_card_2_link_url', '#employers'),
  'btn' => (string) migrapro_field('hero_card_2_btn', 'Бесплатная консультация'),
  'btn_url' => (string) migrapro_field('hero_card_2_btn_url', '#consult'),
  'secondary' => (string) migrapro_field('hero_card_2_secondary', 'Смотреть услуги и цены'),
  'secondary_url' => (string) migrapro_field('hero_card_2_secondary_url', '#services'),
];

$offices = (string) migrapro_field('hero_offices', 'офисы в Подольске и Одинцово');
$coverage = (string) migrapro_field('hero_coverage', 'РАБОТАЕМ ПО МОСКВЕ И МОСКОВСКОЙ ОБЛАСТИ');
?>
<main id="content" class="site-main">
  <section class="hero" aria-labelledby="hero-title">
    <div class="container hero__grid">
      <div class="hero__intro">
        <div class="hero__visual">
          <img src="<?php echo esc_url($image_url); ?>" alt="" width="640" height="360">
        </div>
        <div class="hero__copy">
          <h1 id="hero-title" class="hero__title"><?php echo esc_html($title); ?></h1>
          <p class="hero__lead">
            <?php echo esc_html($text); ?>
            <a class="hero__path" href="<?php echo esc_url($path_url); ?>"><?php echo esc_html($path_label); ?></a>
          </p>
        </div>
      </div>

      <div class="hero__cards">
        <article class="hero-card">
          <p class="hero-card__label"><?php echo esc_html($card1['label']); ?></p>
          <h2 class="hero-card__title"><?php echo esc_html($card1['title']); ?></h2>
          <p class="hero-card__text"><?php echo esc_html($card1['text']); ?></p>
          <div class="hero-card__actions">
            <a class="btn btn--primary" href="<?php echo esc_url($card1['btn_url']); ?>"><?php echo esc_html($card1['btn']); ?></a>
            <a class="btn btn--ghost" href="<?php echo esc_url($card1['secondary_url']); ?>"><?php echo esc_html($card1['secondary']); ?></a>
          </div>
        </article>

        <article class="hero-card">
          <p class="hero-card__label hero-card__label--alt"><?php echo esc_html($card2['label']); ?></p>
          <h2 class="hero-card__title"><?php echo esc_html($card2['title']); ?></h2>
          <p class="hero-card__text"><?php echo esc_html($card2['text']); ?></p>
          <a class="hero-card__link" href="<?php echo esc_url($card2['link_url']); ?>">
            <?php echo esc_html($card2['link']); ?>
            <span aria-hidden="true">↗</span>
          </a>
          <div class="hero-card__actions">
            <a class="btn btn--primary" href="<?php echo esc_url($card2['btn_url']); ?>"><?php echo esc_html($card2['btn']); ?></a>
            <a class="btn btn--ghost" href="<?php echo esc_url($card2['secondary_url']); ?>"><?php echo esc_html($card2['secondary']); ?></a>
          </div>
        </article>
      </div>

      <p class="hero__offices">
        <span><?php echo esc_html($offices); ?></span>
        <span class="hero__coverage"><?php echo esc_html($coverage); ?></span>
      </p>

      <ul class="hero-stats">
        <li class="hero-stats__item">
          <img src="<?php echo esc_url(migrapro_asset('img/icons/stat-years.svg')); ?>" alt="" width="40" height="40">
          <p><strong>Более 10 лет</strong> помогаем с миграционными документами</p>
        </li>
        <li class="hero-stats__item">
          <img src="<?php echo esc_url(migrapro_asset('img/icons/stat-docs.svg')); ?>" alt="" width="40" height="40">
          <p><strong>6 000+</strong> оформлений РВП, ВНЖ и гражданства</p>
        </li>
        <li class="hero-stats__item">
          <img src="<?php echo esc_url(migrapro_asset('img/icons/stat-offices.svg')); ?>" alt="" width="40" height="40">
          <p><strong>2 офиса</strong> — Подольск и Одинцово, рядом с вокзалами</p>
        </li>
        <li class="hero-stats__item">
          <img src="<?php echo esc_url(migrapro_asset('img/icons/stat-rating.svg')); ?>" alt="" width="40" height="40">
          <p><strong>4,8</strong> рейтинг на Яндекс.Картах и 2ГИС</p>
        </li>
      </ul>
    </div>
  </section>
</main>
<?php
get_footer();
