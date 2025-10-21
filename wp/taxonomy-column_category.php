<?php get_header(); ?>

<main class="no-of">

  <!-- hero -->
  <section id="column-list-hero" class="column-list-hero">
    <div class="column-list-hero__bg fadein-up-zoom02"></div>
    <div class="container">
      <h1 class="ttl-secondary ttl-secondary--al column-list-hero__ttl">
        <em class="fadein-txt-w2">COLUMN</em>
        <span class="fadein-line2"><i class="fadein-txt-w2"><?php esc_html(single_cat_title()); ?>に関するコラム</i></span>
      </h1>
      <p class="column-list-hero__txt fadein-txt-w2"><?php esc_html(single_cat_title()); ?>に関する記事をお届けしています。</p>
    </div>
  </section>

  <div class="column-list container flex">
    <article class="column-list__article">
      <ul class="column-list__list flex">
        <?php
        $queried_object = get_queried_object();
        $term_id = esc_html($queried_object->term_id);
        $paged = get_query_var('paged') ? get_query_var('paged') : 1;
        $args = array(
          'posts_per_page' => 10,
          'post_type' => 'column',
          'paged' => $paged,
          'order' => 'DESC',
          'orderby' => 'post_date',
          'post_status' => 'publish',
          'tax_query'  => array(
            'relation'  => 'AND',
            array(
              'taxonomy' => 'column_category',
              'field' => 'term_id',
              'terms' => array($term_id),
              'operator' => 'IN',
            ),
          ),
        );
        $the_query = new WP_Query($args);
        if ($the_query->have_posts()) :
        ?>
          <?php while ($the_query->have_posts()) : $the_query->the_post();
            $post_id = get_the_ID();
            $post_terms = get_the_terms($post_id, 'column_category');
          ?>
            <li class="column-list__item">
              <a href="<?php the_permalink(); ?>" class="flex">
                <div class="column-list__thumb">
                  <?php the_post_thumbnail(); ?>
                </div>
                <div class="column-list__desc">
                  <span class="column-list__day"><?php echo get_the_date('Y.m.d'); ?></span>
                  <?php if ($post_terms) : ?>
                    <?php foreach ($post_terms as $post_term) : ?>
                      <span class="column-list__category"><?php echo esc_html($post_term->name); ?></span>
                    <?php endforeach; ?>
                  <?php endif; ?>
                  <h3 class="column-list__heading"><?php the_title(); ?>
                  </h3>
                  <div class="column-list__lead">
                    <?php echo CFS()->get('lead'); ?>
                  </div>
                </div>

              </a>
            </li>
          <?php endwhile;
          ?>
        <?php endif; ?>

      </ul>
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


    </article>

    <div class="column-list__side">
      <?php get_sidebar(); ?>

      </aside>
    </div>
  </div>

</main>

<?php get_footer(); ?>