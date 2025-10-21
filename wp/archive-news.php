<?php get_header(); ?>

<main>

  <!-- hero -->
  <section id="news-list-hero" class="news-list-hero">
    <div class="news-list-hero__bg fadein-up-zoom02"></div>
    <div class="container">
      <h1 class="ttl-secondary ttl-secondary--al news-list-hero__ttl">
        <em class="fadein-txt-w2">NEWS</em>
        <span class="fadein-line2"><i class="fadein-txt-w2">お知らせ</i></span>
      </h1>
    </div>
  </section>

  <!-- お知らせ -->
  <section id="news-list" class="news-list container">
    <?php
    $paged = get_query_var('paged') ? get_query_var('paged') : 1;
    $args = array(
      'posts_per_page' => 5,
      'post_type' => 'news',
      'paged' => $paged,
      'order' => 'DESC',
      'post_status' => 'publish',
    );
    $the_query = new WP_Query($args);
    if ($the_query->have_posts()) :
    ?>
      <ul class="news-list__list">
        <?php while ($the_query->have_posts()) : $the_query->the_post();
          $post_id = get_the_ID();
          $post_terms = get_the_terms($post_id, 'news_category');
          $lead = get_post_meta($post_id, "lead", true);
          $url = get_post_meta($post_id, "link", true);
          $link_type = CFS()->get('link_type');
          $title = get_the_title($post_id);
        ?>
          <li class="news-list__item">
            <?php if (empty($url)) : ?>
              <a href="<?php the_permalink(); ?>">
              <?php else : ?>
                <?php if (!empty($link_type)) : ?>
                  <a href="<?php echo $url; ?>" target="_blank">
                  <?php else : ?>
                    <a href="<?php echo $url; ?>">
                    <?php endif; ?>
                  <?php endif; ?>
                  <span class="news__day"><?php echo get_the_date('Y.m.d'); ?></span>
                  <?php if ($post_terms) : ?>
                    <?php foreach ($post_terms as $post_term) : ?>
                      <span class="news__category"><?php echo esc_html($post_term->name); ?></span>
                    <?php endforeach; ?>
                  <?php endif; ?>
                  <h3 class="news__heading"><?php echo wp_kses_post($title); ?></h3>
                    </a>
          </li>
        <?php endwhile; ?>

      </ul>
    <?php endif; ?>
    <?php
    $GLOBALS['wp_query']->max_num_pages = $the_query->max_num_pages;
    the_posts_pagination(array(
      'mid_size' => 1,
      'prev_text' => '<span></span>',
      'next_text' => '<span></span>'
    ));
    wp_reset_postdata();
    ?>
    <!-- <nav class="pagination">
      <div class="pagination__in">
        <a class="pagination__arrow pagination__arrow--left" href=""></a>

        <div class="pagination__list">
          <a href="#">1</a>
          <a href="#">2</a>
          <span>3</span>
          <a href="#">4</a>
          <a href="#">5</a>
        </div>

        <a class="pagination__arrow pagination__arrow--right" href=""></a>
      </div>
    </nav> -->

  </section>

  <div class="breadcrumbs">
    <ul class="breadcrumbs__list">
      <li class="breadcrumbs__item"><a href="<?php echo esc_url(home_url('/')); ?>">トップ</a></li>
      <li class="breadcrumbs__item"><span>お知らせ</span></li>
    </ul>
  </div>

</main>

<?php get_footer(); ?>