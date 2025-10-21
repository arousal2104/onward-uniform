<?php
global $body_class;
$body_class = '';
$categories = get_the_category();
$args = array(
  'taxonomy' => 'document_category',
);
$categories = get_categories($args);
?>
<?php get_header(); ?>

<main>

  <!-- hero -->
  <section id="document-hero" class="document-hero">
    <div class="document-hero__bg fadein-up-zoom02"></div>
    <div class="container">
      <h1 class="ttl-secondary ttl-secondary--al document-hero__ttl">
        <em class="fadein-txt-w2">DOCUMENT</em>
        <span class="fadein-line2"><i class="fadein-txt-w2">お役立ち資料</i></span>
      </h1>
      <p class="document-hero__txt fadein-txt-w2">採用促進、ブランディング、企業イメージ向上などに関する
        お役立ち資料が無料でダウンロードできますので、是非ご覧ください。<br class="pc-only">多くのお客様に選ばれています</p>
    </div>
  </section>

  <!-- 実績・事例 -->
  <section id="document" class="document container">
    <?php if (!empty($categories)) : ?>

      <div id="navigation" class="document__tab">
        <ul class="flex">
          <?php foreach ($categories as $category) :
            $slug = $category->slug;
            $class = "";
            if ($slug == $term) {
              $class = " current-item";
            }
          ?>
            <li class="document__tab-item<?php echo $class; ?>">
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
      'posts_per_page' => 10,
      'post_type' => 'document',
      'paged' => $paged,
      'order' => 'DESC',
      'post_status' => 'publish',
      'tax_query'  => array(
        'relation'  => 'AND',
        array(
          'taxonomy' => 'document_category',
          'field' => 'term_id',
          'terms' => array($term_id),
          'operator' => 'IN',
        ),
      ),
    );
    $the_query = new WP_Query($args);
    if ($the_query->have_posts()) :
    ?>
      <ul class="document__list flex">
        <?php while ($the_query->have_posts()) : $the_query->the_post();
          $post_id = get_the_ID();
          $post_terms = get_the_terms($post_id, 'document_category');
        ?>
          <li class="document__item flex">
            <div class="document__thumb">
              <?php the_post_thumbnail(); ?>
            </div>
            <div class="document__dec flex">
              <?php if ($post_terms) : ?>
                <?php foreach ($post_terms as $post_term) : ?>
                  <span class="document__category"><?php echo esc_html($post_term->name); ?></span>
                <?php endforeach; ?>
              <?php endif; ?>
              <em class="document__heading"><?php the_title(); ?></em>
              <span class="document__lead"><?php echo CFS()->get('lead'); ?></span>
              <div class="document__btn">
                <a class="btn btn--primary btn--to-document" href="<?php echo CFS()->get('url'); ?>">お役立ち資料を<br class="sp-only">ダウンロード</a>
              </div>
            </div>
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

</main>

<?php get_footer(); ?>