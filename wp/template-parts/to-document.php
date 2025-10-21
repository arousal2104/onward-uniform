  <?php
  $paged = get_query_var('paged') ? get_query_var('paged') : 1;
  $args = array(
    'posts_per_page' => 1,
    'post_type' => 'document',
    'paged' => $paged,
    'order' => 'DESC',
    'post_status' => 'publish',
  );
  $the_query = new WP_Query($args);
  if ($the_query->have_posts()) :
  ?>
    <!-- お役立ち資料 -->
    <section id="to-document" class="to-document container">
      <h2 class="ttl-secondary to-document__ttl fadein-txt-w">
        <em>DOCUMENT</em>
        <span>お役立ち資料</span>
      </h2>
      <?php while ($the_query->have_posts()) : $the_query->the_post(); ?>
        <div class="to-document__sub">導入の流れやポイントを解説</div>
        <h3 class="to-document__heading"><?php the_title(); ?></h3>
        <div class="to-document__block flex">
          <div class="to-document__img"><?php the_post_thumbnail(); ?></div>
          <div class="to-document__wrap">
            <!-- <div class="to-document__lead"><?php echo CFS()->get('lead'); ?></div> -->
            <h4 class="to-document__tit">本資料の主な内容</h4>
            <ul class="to-document__list">
              <li>オリジナルユニフォームと既製品ユニフォームの違い</li>
              <li>ユニフォームの導入効果・メリット</li>
              <li>ユニフォームの導入のポイント</li>
              <li>発注先の選び方</li>
            </ul>

            <div class="to-document__btn">
              <a class="btn btn--secondary btn--to-document" href="<?php echo CFS()->get('url'); ?>">お役立ち資料を<br class="sp-only">ダウンロード</a>
            </div>

            <div class="to-document__btn02">
              <a class="btn btn--to-list" href="<?php echo esc_url(home_url('/')); ?>document/">お役立ち資料一覧を見る</a>
            </div>
          </div>

        </div>
      <?php endwhile; ?>
    </section>
  <?php endif; ?>