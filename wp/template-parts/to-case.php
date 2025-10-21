<?php
$body_class = '';
$categories = get_the_category();
$args = array(
  'taxonomy' => 'case_category',
);
$categories = get_categories($args);
?>
<!-- 実績・事例 -->
<?php
$paged = get_query_var('paged') ? get_query_var('paged') : 1;
$dis = "none";
if (is_front_page()) :
  $args = array(
    'posts_per_page' => 4,
    'post_type' => 'case',
    'paged' => $paged,
    'order' => 'DESC',
    'meta_key' => 'top_view_flg',
    'meta_value' => '1',
    'post_status' => 'publish',
    // 'tax_query'  => array(
    //   'relation'  => 'AND',
    //   array(
    //     'taxonomy' => 'case_category',
    //     'field' => 'slug',
    //     'terms' => array("food_retail", "customer_service"),
    //     'operator' => 'IN',
    //   ),
    // ),
  );
  $dis = "done";
else :
  if (!empty(CFS()->get('rec_case'))) {
    $dis = "done";
  }
  $args = array(
    'posts_per_page' => 4,
    'post_type' => 'case',
    'paged' => $paged,
    'order' => 'DESC',
    'post__in' => CFS()->get('rec_case'),
    'post_status' => 'publish',
  );
endif;
// print_r($dis);
$the_query = new WP_Query($args);
if ($the_query->have_posts()) :
  if ($dis == "done") :
?>
    <section id="work-case-pickup" class="work-case-pickup container">
      <h2 class="ttl-secondary ttl-secondary--al work-case-pickup__ttl">
        <em class="fadein-txt-w">WORK <br>/ CASE</em>
        <span class="fadein-line"><i class="fadein-txt-w">実績・事例</i></span>
      </h2>
      <ul class="work-case-pickup__list flex">
        <?php while ($the_query->have_posts()) : $the_query->the_post();
          $post_id = get_the_ID();
          $post_terms = get_the_terms($post_id, 'case_category');
        ?>
          <li class="work-case-pickup__item">
            <a href="<?php the_permalink(); ?>">
              <div class="work-case-pickup__thumb"><?php the_post_thumbnail(); ?></div>
              <?php if ($post_terms) : ?>
                <?php foreach ($post_terms as $post_term) : ?>
                  <span class="work-case-pickup__category"><?php echo esc_html($post_term->name); ?></span>
                <?php endforeach; ?>
              <?php endif; ?>
              <h3 class="case__heading"><?php echo CFS()->get('comp_name'); ?></h3>
              <h3 class="work-case-pickup__heading">
                <?php echo the_title(); ?>
              </h3>
              <span class="work-case-pickup__day"><?php echo CFS()->get('hospital_name'); ?></span>
            </a>
          </li>

        <?php endwhile; ?>
      </ul>

      <div class="work-case-pickup__btn">
        <a class="btn btn--to-list" href="<?php echo esc_url(home_url('/')); ?>case/">実績・事例一覧を見る</a>
      </div>
    </section>
  <?php endif ?>
<?php endif ?>