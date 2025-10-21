<?php
global $bnr_case__box;
global $bnr_case__under;
?>

<aside class="aside">
  <search class="aside__search">
    <form id="searchform" action="<?php echo home_url('/'); ?>">
      <input type="search" id="search" name="s" placeholder="キーワードから探す" />
      <button type="submit">SEARCH</button>
      <input type="hidden" name="post_type" value="column">
    </form>
  </search>
  <?php
  $categories = get_the_category();
  $args = array(
    'taxonomy' => 'column_category',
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
  <div class="aside__recommended-columns">
    <h2 class="ttl-secondary ttl-secondary--ar aside__recommended-columns__ttl">
      <em>RECOMMENDED<br>COLUMNS</em>
      <span>よく読まれている記事</span>
    </h2>
    <ul class="aside__recommended-columns__list">
      <?php
      // views post metaで記事のPV情報を取得する
      setPostViews(get_the_ID());


      $args = array(
        'post_type' => 'column',
        'post_status' => 'publish',
        'meta_key' => 'post_views_count',
        'orderby' => 'meta_value_num',
        'order' => 'DESC',
        'posts_per_page' => 5 // ← 5件取得
      );

      // WP_Queryによるループ
      $query = new WP_Query($args);
      if ($query->have_posts()) :
        while ($query->have_posts()) :
          $query->the_post();
      ?>
          <li class="aside__recommended-columns__item">
            <a href="<?php the_permalink(); ?>" class="flex">
              <?php the_post_thumbnail('thumbnail', ['class' => 'aside__recommended-columns__img']); ?>
              <!-- <img class="aside__recommended-columns__img" src="https://placehold.jp/160x160.png" alt=""> -->
              <em class="aside__recommended-columns__heading"><?php the_title(); ?></em>
            </a>
          </li>
      <?php
        endwhile;
      endif;
      wp_reset_postdata();
      ?>
    </ul>
  </div>
  

</aside>

<div class="sticky">
  <!-- <div class="aside__contact">
    <em>導入前のご質問・ご相談は<br class="sp">お気軽に</em>
    <a href="https://smart.onward-cd.co.jp/contact_c">お問い合わせ・ご相談</a>
  </div>
  <div class="aside__document">
    <em>サービス資料をダウンロード</em>
    <a href="https://smart.onward-cd.co.jp/uniform_service_guide?_bdsid=3Ytoth.pcapVal.1731314606228.1731314624&_bd_prev_page=https%3A%2F%2Funiform.onward-cd.co.jp%2Fservice-document%2F&_bdrpf=1"><span>お申し込み</span></a>
  </div> -->
  <a href="https://smart.onward-cd.co.jp/uniform_introduction_guide" class="img-bnr"><img src="<?php echo assets_path() ?>img/common/img-bnr01.webp" alt="お役立ち資料バナー"></a>
  

  <?php if (is_single() && get_post_type() === 'column') : ?>

  <a href="<?php echo home_url('/'); ?>case/" class="bnr-case">
    <div class="bnr-case__box"><?php echo $bnr_case__box; ?></div>
    <div class="bnr-case__under"><?php echo $bnr_case__under; ?></div>
  </a>

  <?php elseif (is_post_type_archive('column')) : ?>

  <a href="<?php echo home_url('/'); ?>case/" class="img-bnr mb0"><img src="<?php echo assets_path() ?>img/common/img-bnr02.webp" alt="事例バナー"></a>

  <?php endif; ?>
  
</div>