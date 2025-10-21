<?php
global $body_class;
$body_class = '';
$categories = get_the_category();
$args = array(
  'taxonomy' => 'service-document_category',
);
$categories = get_categories($args);
?>
<?php get_header(); ?>

<main>

  <!-- hero -->
  <section id="service-document-hero" class="service-document-hero">
    <div class="service-document-hero__bg fadein-up-zoom02"></div>
    <div class="container">
      <h1 class="ttl-secondary ttl-secondary--al service-document-hero__ttl">
        <em class="fadein-txt-w2">SERVICE<br> DOCUMENT</em>
        <span class="fadein-line2"><i class="fadein-txt-w2">サービス資料</i></span>
      </h1>
      <p class="service-document-hero__txt fadein-txt-w2">サービスの特長や事例などをまとめた資料が<br class="pc-only">ダウンロードできますので是非ご覧ください。
      </p>
    </div>
  </section>

  <!-- 実績・事例 -->
  <section id="service-document" class="service-document container">
    <?php
    $paged = get_query_var('paged') ? get_query_var('paged') : 1;
    $args = array(
      'posts_per_page' => 10,
      'post_type' => 'service-document',
      'paged' => $paged,
      'order' => 'DESC',
      'post_status' => 'publish',
    );
    $the_query = new WP_Query($args);
    if ($the_query->have_posts()) :
    ?>
      <ul class="service-document__list flex">
        <?php while ($the_query->have_posts()) : $the_query->the_post();
          $post_id = get_the_ID();
          $post_terms = get_the_terms($post_id, 'service-document_category');
        ?>
          <li class="service-document__item flex">
            <a href="<?php echo CFS()->get('url'); ?>" class="service-document__thumb"><?php the_post_thumbnail(); ?></a>
            <div class="service-document__dec flex">
              <?php if ($post_terms) : ?>
                <?php foreach ($post_terms as $post_term) : ?>
                  <span class="service-document__category"><?php echo esc_html($post_term->name); ?></span>
                <?php endforeach; ?>
              <?php endif; ?>
              <em class="service-document__heading"><?php the_title(); ?></em>
              <span class="service-document__lead"><?php echo CFS()->get('lead'); ?></span>
              <div class="service-document__btn">
                <a class="btn btn--secondary btn--to-service-document" href="<?php echo CFS()->get('url'); ?>">サービス資料を<br class="sp-only">ダウンロード</a>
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

  <div class="breadcrumbs">
    <ul class="breadcrumbs__list">
      <li class="breadcrumbs__item"><a href="<?php echo esc_url(home_url('/')); ?>">トップ</a></li>
      <li class="breadcrumbs__item"><span>サービス資料</span></li>
    </ul>
  </div>

</main>

<?php get_footer(); ?>