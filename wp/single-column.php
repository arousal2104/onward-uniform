<?php
$post_id = get_the_ID();
$post_terms = get_the_terms($post_id, 'column_category');
$title = get_the_title();
$lead = get_post_meta($post_id, "lead", true);
$paragraph_arr = CFS()->get('paragraph');
$whitepaper_arr = CFS()->get('whitepaper');
$catalog_arr = CFS()->get('catalog');
$thumbnail = get_the_post_thumbnail();
$bnr_case__box = CFS()->get('bnr_case__box');
$bnr_case__under = CFS()->get('bnr_case__under');
?>
<?php get_header(); ?>

<main class="no-of">
  <!-- 実績・事例 -->
  <section id="column-detail" class="column-detail">
    <div class="container flex">

      <article class="column-detail__article">

        <div class="column-detail__article__heading">
          <?php if (!empty($post_terms)) : ?>
            <?php
            $term_id = [];
            foreach ($post_terms as $post_term) :
                $term_id[] = $post_term->term_id;
            ?>
              <span class="column-detail__article__category">
                <a href="<?php echo esc_url(get_term_link($post_term)); ?>">
                  <?php echo esc_html($post_term->name); ?>
                </a>
              </span>
            <?php endforeach; ?>
          <?php endif; ?>

          <h1 class="column-detail__article__ttl flex"><?php echo wp_kses_post($title); ?></h1>
          <div class="column-detail__img sp-only">
            <?php echo $thumbnail; ?>
          </div>
          <?php get_template_part('template-parts/sns'); ?>

          <div class="column-detail__article__txt">
            <?php echo wp_kses_post(strip_tags($lead)); ?>
          </div>
        </div>

          <?php if (!empty($paragraph_arr)) : ?>
            <div class="column-detail__article__toc">
              <h2 class="column-detail__article__toc__heading">目次</h2>
              <ul class="column-detail__article__toc__list">
                <?php
                $i = 0;
                foreach ($paragraph_arr as $paragraph) :
                    $i++;
                    $i2 = 0;
                    $title = isset($paragraph['title']) ? $paragraph['title'] : '';
                ?>
                  <li class="column-detail__article__toc__item">
                    <a href="#toc<?php echo $i ?>">
                      <?php echo esc_html(strip_tags($paragraph['title'] ?? '')) ?>
                    </a>
                  </li>
                <?php endforeach; ?>
              </ul>
            </div>
          <?php endif; ?>

          <div class="column-detail__article__body">
            <?php
            $i = 0;
            foreach ($paragraph_arr as $paragraph) :
              $i++;
              $i2 = 0;
              $title = isset($paragraph['title']) ? $paragraph['title'] : '';
              $comment = isset($paragraph['comment']) ? $paragraph['comment'] : '';
            ?>
              <h3 id="toc<?php echo $i; ?>">
                  <?php echo $paragraph['title'] ?? ''; ?>
              </h3>
              <div>
                  <?php echo wp_kses_post($paragraph['comment'] ?? '') ?>
              </div>
              <?php if (isset($paragraph['caption']) && is_array($paragraph['caption'])) : ?>
                <?php foreach ($paragraph['caption'] as $caption) :
                    $i2++;
                    $caption_title = isset($caption['caption_title']) ? $caption['caption_title'] : '';
                    $caption_comment = isset($caption['caption_comment']) ? $caption['caption_comment'] : '';
                ?>
                  <h4 id="toc<?php echo $i; ?>-<?php echo $i2 ?>">
                      <?php echo wp_kses_post($caption['caption_title'] ?? '') ?>
                  </h4>
                  <div>
                      <?php echo wp_kses_post($caption['caption_comment'] ?? '') ?>
                  </div>
                <?php endforeach; ?>
              <?php endif; ?>
            <?php endforeach; ?>
          




          <?php if (!empty($whitepaper_arr)) : ?>
            <?php foreach ($whitepaper_arr as $val) :
              $img_tag = "";
              if (empty($img_tag)) {
                $size = 'full';
                $thumb_id = get_post_thumbnail_id($val);
                $thumb_img = wp_get_attachment_image_src($thumb_id, $size);
                $img_tag = $thumb_img[0];
                // $img_tag = get_the_post_thumbnail($val, 'thumbnail');
              }
            ?>


              <div class="column-detail__article__documents">
                <h2 class="ttl-secondary ttl-secondary--al02 column-detail__article__recommended__ttl">
                  <em>DOCUMENTS</em>
                  <span>お役立ち資料</span>
                </h2>
                <div class="column-detail__article__documents__wrap flex">
                  <div class="column-detail__article__documents__img">
                    <img src="<?php echo $img_tag; ?>" alt="<?php echo wp_kses_post(get_the_title($val)); ?>">
                  </div>
                  <div class="column-detail__article__documents__dec">
                    <em class="column-detail__article__documents__heading"><?php echo wp_kses_post(get_the_title($val)); ?></em>
                    <span class="column-detail__article__documents__lead"><?php echo wp_kses_post(get_post_meta($val, "lead", true)); ?></span>
                  </div>
                </div>
                <div class="to-document__btn">
                  <a class="btn btn--secondary btn--to-document" href="<?php echo wp_kses_post(get_post_meta($val, "url", true)); ?>">お役立ち資料を<br class="sp-only">ダウンロード</a>
                </div>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>


          <?php
          $args = array(
            'posts_per_page' => 3,
            'post_type' => 'column',
            'paged' => $paged,
            'post__not_in' => array($post->ID),
            'order' => 'DESC',
            'orderby' => 'post_date',
            'post_status' => 'publish',
            'tax_query'  => array(
              'relation'  => 'AND',
              array(
                'taxonomy' => 'column_category',
                'field' => 'term_id',
                'terms' => isset($term_id) ? $term_id : [],
                'operator' => 'IN',
              ),
            ),
          );
          $the_query = new WP_Query($args);
          if ($the_query->have_posts()) :
          ?>
            <div class="column-detail__article__recommended">
              <h2 class="ttl-secondary ttl-secondary--al02 column-detail__article__recommended__ttl">
                <em>RECOMMENDED<br>COLUMNS</em>
                <span>関連コラム</span>
              </h2>
              <ul class="column-detail__article__recommended__list">
                <?php while ($the_query->have_posts()) : $the_query->the_post();
                  $post_id = get_the_ID();
                  $post_terms = get_the_terms($post_id, 'column_category');
                ?>
                  <li class="column-detail__article__recommended__item">
                    <a href="<?php the_permalink(); ?>" class="flex">
                      <?php the_post_thumbnail('thumbnail', ['class' => 'column-detail__article__recommended__img']); ?>
                      <div class="column-detail__article__recommended__dec">
                        <em class="column-detail__article__recommended__heading"><?php echo wp_kses_post(get_the_title()); ?></em>
                        <span class="column-detail__article__recommended__lead"><?php echo CFS()->get('lead'); ?></span>

                      </div>
                    </a>
                  </li>
                <?php endwhile; ?>
              </ul>
            </div>
          <?php endif; ?>
        </div>

      </article>

      <div class="column-detail__side">
        <div class="column-detail__side__img pc-only">
          <?php //the_post_thumbnail(); 
          ?>
          <?php echo $thumbnail; ?>
        </div>
        <?php get_sidebar(); ?>
      </div>
    </div>
  </section>

  <div class="breadcrumbs">
    <ul class="breadcrumbs__list">
      <li class="breadcrumbs__item"><a href="<?php echo esc_url(home_url('/')); ?>">トップ</a></li>
      <li class="breadcrumbs__item"><a href="<?php echo esc_url(home_url('/')); ?>column/">お役立ちコラム</a></li>
      <li class="breadcrumbs__item"><span><?php echo strip_tags(get_the_title()); ?></span></li>
    </ul>
  </div>

</main>

<?php get_footer(); ?>