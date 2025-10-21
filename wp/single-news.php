<?php
$post_id = get_the_ID();
$title = get_the_title();
$lead = get_post_meta($post_id, "lead", true);
$comment = get_post_meta($post_id, "comment", true);
?>
<?php get_header(); ?>

<main>

  <!-- 実績・事例 -->
  <section id="news-detail" class="news-detail">
    <div class="container flex">

      <article class="news-detail__article">

        <div class="news-detail__article__heading">
          <span class="news-detail__article__day"><?php echo get_the_date('Y.m.d'); ?></span>
          <h1 class="news-detail__article__ttl flex"><?php echo wp_kses_post($title); ?></h1>

          <?php get_template_part('template-parts/sns'); ?>
          <div class="news-detail__article__txt">
            <?php echo wp_kses_post($lead); ?>
          </div>
        </div>


        <div class="news-detail__article__body">
          <?php echo wp_kses_post($comment); ?>
        </div>
        <?php
        $prev_post = get_adjacent_post(false, '', true); // 前の記事
        $next_post = get_adjacent_post(false, '', false); // 次の記事
        if ($prev_post or $next_post):
        ?>
          <div class="news-detail__pagenation flex">
            <div class="news-detail__pagenation__btn news-detail__pagenation__btn--prev">
              <?php if ($prev_post): ?>
                <a href="<?php echo get_permalink($prev_post->ID); ?>">PREV</a>
              <?php endif; ?>
            </div>
            <div class="news-detail__pagenation__btn news-detail__pagenation__btn--next">
              <?php if ($next_post): ?>
                <a href="<?php echo get_permalink($next_post->ID); ?>">NEXT</a>
              <?php endif; ?>
            </div>
          </div>
        <?php endif; ?>


        <div class="news-detail__btn">
          <a class="btn btn--to-top btn--primary" href="<?php echo esc_url(home_url('/')); ?>news/">お知らせ一覧へ戻る</a>
        </div>
        <div class="news-detail__btn">
          <a class="btn btn--to-top btn--tertiary" href="<?php echo esc_url(home_url('/')); ?>">トップページへ戻る</a>
        </div>
      </article>
    </div>
  </section>

  <div class="breadcrumbs">
    <ul class="breadcrumbs__list">
      <li class="breadcrumbs__item"><a href="<?php echo esc_url(home_url('/')); ?>">トップ</a></li>
      <li class="breadcrumbs__item"><a href="<?php echo esc_url(home_url('/')); ?>news/">お知らせ</a></li>
      <li class="breadcrumbs__item"><span><?php echo strip_tags(get_the_title()); ?></span></li>
    </ul>
  </div>

</main>

<?php get_footer(); ?>