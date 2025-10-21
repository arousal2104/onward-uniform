<?php
global $body_class;
$body_class = '';
$categories = get_the_category();
$args = array(
  'taxonomy' => 'case_category',
);
$categories = get_categories($args);
?>
<?php get_header(); ?>

<main>

  <?php get_template_part('template-parts/fix-bnr'); ?>

  <!-- hero -->
  <section id="case-hero" class="case-hero">
    <div class="case-hero__bg fadein-up-zoom02"></div>
    <div class="container">
      <h1 class="ttl-secondary ttl-secondary--al case-hero__ttl">
        <em class="fadein-txt-w2">WORK / CASES</em>
        <span class="fadein-line2"><i class="fadein-txt-w2">実績・事例紹介</i></span>
      </h1>
      <p class="case-hero__txt fadein-txt-w2">高い品質・デザイン性コンサルティング力で<br class="pc-only">多くのお客様に選ばれています</p>
    </div>
  </section>

  <!-- 実績・事例 -->
  <section id="case" class="case container">
    <?php if (!empty($categories)) : ?>
      <div id="navigation" class="case__tab">
        <ul class="flex">
          <?php foreach ($categories as $category) :
            $slug = $category->slug;
            $class = "";
            if ($slug == $term) {
              $class = " current-item";
            }
          ?>
            <li class="case__tab-item<?php echo $class; ?>">
              <a href="<?php echo esc_url(get_term_link($category)); ?>"><?php echo esc_html($category->name); ?></a>
            </li>
          <?php endforeach; ?>
        </ul>
        <span id="slide-line"></span>
      </div>
    <?php endif; ?>
    <?php
    $queried_object = get_queried_object();
    $term_id = esc_html($queried_object->term_id);
    $paged = get_query_var('paged') ? get_query_var('paged') : 1;
    $args = array(
      'posts_per_page' => 6,
      'post_type' => 'case',
      'paged' => $paged,
      'order' => 'DESC',
      'post_status' => 'publish',
      'tax_query'  => array(
        'relation'  => 'AND',
        array(
          'taxonomy' => 'case_category',
          'field' => 'term_id',
          'terms' => array($term_id),
          'operator' => 'IN',
        ),
      ),
    );
    $the_query = new WP_Query($args);
    if ($the_query->have_posts()) :
    ?>
      <ul class="case__list flex">
        <?php while ($the_query->have_posts()) : $the_query->the_post();
          $post_id = get_the_ID();
          $post_terms = get_the_terms($post_id, 'case_category');
        ?>
          <li class="case__item">
            <a href="<?php the_permalink(); ?>">
              <div class="case__thumb"><?php the_post_thumbnail(); ?></div>
              <?php if ($post_terms) : ?>
                <?php foreach ($post_terms as $post_term) : ?>
                  <span class="case__category"><?php echo esc_html($post_term->name); ?></span>
                <?php endforeach; ?>
              <?php endif; ?>
              <h3 class="case__heading"><?php echo the_title(); ?></h3>
              <span class="case__day"><?php echo CFS()->get('hospital_name'); ?></span>
              <span class="case__lead"><?php echo CFS()->get('lead'); ?></span>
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

  <?php get_template_part('template-parts/to-contact'); ?>

  <div class="breadcrumbs">
    <ul class="breadcrumbs__list">
      <li class="breadcrumbs__item"><a href="<?php echo esc_url(home_url('/')); ?>">トップ</a></li>
      <li class="breadcrumbs__item"><a href="<?php echo esc_url(home_url('/')); ?>">実績・事例紹介</a></li>
      <li class="breadcrumbs__item"><span><?php esc_html(single_cat_title()); ?></span></li>
    </ul>
  </div>

</main>

<?php get_footer(); ?>