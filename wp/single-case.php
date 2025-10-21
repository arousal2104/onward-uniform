<?php
$post_id = get_the_ID();
$post_terms = get_the_terms($post_id, 'case_category');
$title = get_the_title();
$lead = get_post_meta($post_id, "lead", true);
$paragraph_arr = CFS()->get('paragraph');
$comp_name = CFS()->get('comp_name');
$hospital_name = CFS()->get('hospital_name');
$case_image = CFS()->get('case_image');
$toc_flg = CFS()->get('toc_flg');
$vertical = CFS()->get('vertical');
?>
<?php get_header(); ?>

<main class="no-of">

  <!-- 実績・事例 -->
  <section id="case-detail" class="case-detail">
    <div class="container flex">

      <article class="case-detail__article">

        <div class="case-detail__article__heading">
          <?php if ($post_terms) : ?>
            <?php foreach ($post_terms as $post_term) :
              $term_id[] = $post_term->term_id;
            ?>
              <span class="case-detail__article__category"><a href="<?php echo esc_url(get_term_link($post_term)); ?>"><?php echo esc_html($post_term->name); ?></a></span>
            <?php endforeach; ?>
          <?php endif; ?>
          <h1 class="case-detail__article__ttl flex">
            <span class="case-detail__article__lead"><?php echo wp_kses_post($title); ?></span>
            <span class="case-detail__article__client-name"><?php echo wp_kses_post($comp_name); ?></span>
            <span class="case-detail__article__uniform-name"><?php echo wp_kses_post($hospital_name); ?></span>
          </h1>
          <div class="case-detail__slider">
            <ul id="slick-case-detail-sp" class="case-detail__slider--current sp-only">
              <li><?php the_post_thumbnail(); ?></li>
              <?php if ($case_image) : ?>
                <?php foreach ($case_image as $val) :
                ?>
                  <li><img src="<?php echo $val['image']; ?>" alt=""></li>
                <?php endforeach; ?>
              <?php endif; ?>
              <!-- <li><img src="https://placehold.jp/12404E/ffffff/600x348.png" alt=""></li>
              <li><img src="https://placehold.jp/0D72CE/ffffff/600x348.png" alt=""></li>
              <li><img src="https://placehold.jp/1A4181/ffffff/600x348.png" alt=""></li> -->
            </ul>
            <ul id="thumbnail-case-detail-sp" class="case-detail__slider--thumbnail sp-only">
              <li><?php the_post_thumbnail(); ?></li>
              <?php if ($case_image) : ?>
                <?php foreach ($case_image as $val) :
                ?>
                  <li><img src="<?php echo $val['image']; ?>" alt=""></li>
                <?php endforeach; ?>
              <?php endif; ?>
              <!-- <li><img src="https://placehold.jp/12404E/ffffff/78x78.png" alt=""></li>
              <li><img src="https://placehold.jp/0D72CE/ffffff/78x78.png" alt=""></li>
              <li><img src="https://placehold.jp/1A4181/ffffff/78x78.png" alt=""></li> -->
            </ul>
          </div>
          <span class="case-detail__article__txt"><?php echo wp_kses_post($lead); ?></span>

          <div class="case-detail__slider core">
            <ul id="slick-case-detail" class="case-detail__slider--current pc-only">
              <li><?php the_post_thumbnail(); ?></li>
              <?php if ($case_image) : ?>
                <?php foreach ($case_image as $val) :
                ?>
                  <li><img src="<?php echo $val['image']; ?>" alt=""></li>
                <?php endforeach; ?>
              <?php endif; ?>
            </ul>
            <ul id="thumbnail-case-detail" class="case-detail__slider--thumbnail pc-only <?php echo $vertical ? 'vertical' : ''; ?>">
              <li><?php the_post_thumbnail(); ?></li>
              <?php if ($case_image) : ?>
                <?php foreach ($case_image as $val) :
                ?>
                  <li><img src="<?php echo $val['image']; ?>" alt=""></li>
                <?php endforeach; ?>
              <?php endif; ?>
            </ul>
          </div>
        </div>



        <?php if (!empty($paragraph_arr) and empty($toc_flg)) : ?>
          <div class="case-detail__article__toc">
            <h2 class="case-detail__article__toc__heading">目次</h2>
            <ul class="case-detail__article__toc__list">
              <?php
              $i = 0;
              if ($paragraph_arr) : foreach ($paragraph_arr as $paragraph) :
                  $i++;
                  $i2 = 0;
              ?>
                  <li class="case-detail__article__toc__item"><a href="#toc<?php echo $i ?>"><?php echo esc_html(strip_tags($paragraph['title'])) ?></a></li>
                <?php endforeach; ?>
              <?php endif; ?>
            </ul>
          </div>
        <?php endif; ?>
        <div class="case-detail__article__body">
          <?php
          $i = 0;
          if ($paragraph_arr) : foreach ($paragraph_arr as $paragraph) :
              $i++;
              $i2 = 0;
          ?>
              <h3 id="toc<?php echo $i; ?>"><?php echo $paragraph['title'] ?></h3>
              <div>
                <?php echo wp_kses_post($paragraph['comment']) ?>
              </div>
              <?php if (isset($paragraph['caption'])) : ?>
                <?php foreach ((array)$paragraph['caption'] as $caption) :
                  $i2++;
                ?>
                  <h5 id="toc<?php echo $i; ?>-<?php echo $i2 ?>"><?php echo wp_kses_post($caption['caption_title']) ?></h5>
                  <div>
                    <?php echo wp_kses_post($caption['caption_comment']) ?>
                  </div>
                <?php endforeach ?>
              <?php endif; ?>
          <?php endforeach;
          endif; ?>



        </div>

      </article>

      <div class="case-detail__side">

        <aside class="aside">

          <?php
          $categories = get_the_category();
          $args = array(
            'taxonomy' => 'case_category',
          );
          $categories = get_categories($args);
          ?>

          <?php if (!empty($categories)) : ?>
            <div class="aside__category">
              <h2 class="ttl-secondary ttl-secondary--ar aside__category__ttl">
                <em>CATEGORY</em>
                <span>カテゴリーで探す</span>
              </h2>
              <ul class="aside__category__list">
                <?php foreach ($categories as $category) : ?>
                  <li class="aside__category__item"><a href="<?php echo esc_url(get_term_link($category)); ?>"><?php echo esc_html($category->name); ?></a></li>
                <?php endforeach; ?>
              </ul>
            </div>
          <?php endif; ?>


        </aside>
        <div class="sticky">
          <!-- <div class="aside__contact">
            <em>導入前のご質問・ご相談は<br class="sp">お気軽に</em>
            <a href="https://smart.onward-cd.co.jp/contact_c">お問合せ・ご相談</a>
          </div> -->
          <div class="aside__document">
            <em>サービス資料をダウンロード</em>
            <a href="https://smart.onward-cd.co.jp/uniform_service_guide"><span>お申し込み</span></a>
          </div>
          <a href="https://smart.onward-cd.co.jp/uniform_introduction_guide/" class="aside__bnr"><img src="<?php echo assets_path() ?>img/common/bnr01.webp" alt="オリジナルユニフォーム導入ガイド"></a>
        </div>

      </div>

    </div>
  </section>

  <?php get_template_part('template-parts/to-case'); ?>

  <?php get_template_part('template-parts/to-contact'); ?>

  <div class="breadcrumbs">
    <ul class="breadcrumbs__list">
      <li class="breadcrumbs__item"><a href="<?php echo esc_url(home_url('/')); ?>">トップ</a></li>
      <li class="breadcrumbs__item"><a href="<?php echo esc_url(home_url('/')); ?>case/">実績・事例紹介</a></li>
      <li class="breadcrumbs__item"><span><?php echo strip_tags(get_the_title()); ?></span></li>
    </ul>
  </div>

</main>

<?php get_footer(); ?>