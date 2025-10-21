<?php get_header(); ?>

<main>

  <?php get_template_part('template-parts/fix-bnr'); ?>
  <!-- hero -->
  <section id="hero" class="hero">
    <div class="hero__in flex">
      <h1 class="hero__ttl fadein-txt-w2">
        <!-- <span class="f-strong cl-tertiary">“機能美”</span>を纏う、<br><span class="f-strong">オンワード</span>の<b class="f-strong02"><span class="cl-secondary">技</span>。</b> -->
        オンワード<br>コーポレートデザインが<span class="f-strong cl-tertiary">創る</span><br><span class="f-strong">新たな機能</span><b class="f-strong02"><span class="cl-secondary">美</span>。</b>
      </h1>

      <div class="hero__bg flex fadein-up-zoom02">
        <div class="hero__bg-item flex">
          <ul class="flex slider-loop__list" id="slider-hero-left">
            <li><img src="<?php echo assets_path() ?>img/common/img05.webp" alt=""></li>
            <li><img src="<?php echo assets_path() ?>img/common/img07.webp" alt=""></li>
            <li><img src="<?php echo assets_path() ?>img/common/img01.webp" alt=""></li>
            <!-- <li><img src="<?php echo assets_path() ?>img/top/img-hero04.webp" alt=""></li> -->
          </ul>
        </div>
        <div class="hero__bg-item flex">
          <ul class="flex slider-loop__list" id="slider-hero-right">
            <li><img src="<?php echo assets_path() ?>img/common/img04.webp" alt=""></li>
            <li><img src="<?php echo assets_path() ?>img/common/img10.webp" alt=""></li>
            <li><img src="<?php echo assets_path() ?>img/common/img08.webp" alt=""></li>
            <!-- <li><img src="<?php echo assets_path() ?>img/top/img-hero08.webp" alt=""></li> -->
          </ul>
        </div>
      </div>
    </div>
  </section>



  <!-- 実績企業 -->
  <section id="our-client" class="our-client">
    <h2 class="our-client__ttl fadein-txt-w">規模・業界問わず<br class="sp-only">多くの企業様に選ばれています</h2>
    <div class="our-client__lead fadein-txt-w">
      <p>実績企業<br class="sp-only"><span><b>1,600</b>社</span>以上</p>
      <div class="our-client__remarks">※2024年現在</div>
    </div>
    <ul class="our-client__list flex">
      <li><img src="<?php echo assets_path() ?>img/common/logo-air-japan.png" alt="エアージャパン">
      <li><img src="<?php echo assets_path() ?>img/common/logo-albion.png" alt="アルビオン">
      <li><img src="<?php echo assets_path() ?>img/common/logo-ana.png" alt="ANA">
      <li><img src="<?php echo assets_path() ?>img/common/logo-central.png" alt="セントラル警備保障">
      <li><img src="<?php echo assets_path() ?>img/common/logo-dhc.png" alt="DHC">
      <li><img src="<?php echo assets_path() ?>img/common/logo-fancl.png" alt="ファンケル">
      <li><img src="<?php echo assets_path() ?>img/common/logo-jr-plus.png" alt="JR-PLUS">
      <li><img src="<?php echo assets_path() ?>img/common/logo-smt.png" alt="JR東海新幹線メンテナンス">
      <li><img src="<?php echo assets_path() ?>img/common/logo-newdays.png" alt="NewDays">
      <li><img src="<?php echo assets_path() ?>img/common/logo-kanden.png" alt="関電ファシリティーズ">
      <li><img src="<?php echo assets_path() ?>img/common/logo-kokuyo.png" alt="KOKUYO">
      <li><img src="<?php echo assets_path() ?>img/common/logo-mitsubishi.png" alt="三菱電機">
      <li><img src="<?php echo assets_path() ?>img/common/logo-sbs.png" alt="SBS ホールディングス">
      <li><img src="<?php echo assets_path() ?>img/common/logo-stsudio-alice.png" alt="スタジオアリス">
      <li><img src="<?php echo assets_path() ?>img/common/logo-taisei.png" alt="大成建設">
      <li><img src="<?php echo assets_path() ?>img/common/logo-tamashin.png" alt="多摩信用金庫">
      <li><img src="<?php echo assets_path() ?>img/common/logo-tdk.png" alt="TDK">
      <li><img src="<?php echo assets_path() ?>img/common/logo-toyoko-inn.png" alt="東横イン">
      <li><img src="<?php echo assets_path() ?>img/common/logo-yakult.png" alt="Yakult">
      <li><img src="<?php echo assets_path() ?>img/common/logo-kuronekoyamato.png" alt="ヤマト運輸">
    </ul>
  </section>


  <!-- オリジナルユニフォーム一覧 -->
  <section id="original-uniform" class="original-uniform container">
    <h2 class="ttl-secondary ttl-secondary--al original-uniform__ttl">
      <em class="fadein-txt-w">ORIGINAL<br>UNIFORM</em>
      <span class="fadein-line"><i class="fadein-txt-w">あらゆる職種向けの<br>オリジナルユニフォームを<br>お作りいたします</i></span>
    </h2>
    <div class="original-uniform__block">
      <div class="original-uniform__item flex">
        <div class="original-uniform__wrap">
          <h3 class="original-uniform__heading">ファッション系<br class="sp-only">ユニフォーム</h3>
          <div class="original-uniform__heading--industry">業種例</div>
          <ul class="original-uniform__industry-list">
            <li class="original-uniform__industry-item">
              <span>化粧品</span>
              <span>宝飾</span>
            </li>
            <li class="original-uniform__industry-item">
              <span>ショールーム</span>
              <span>インフォメーション</span>
            </li>
            <li class="original-uniform__industry-item">
              <span>ラグジュアリーブランド</span>
            </li>
          </ul>
          <div class="original-uniform__btn">
            <a href="<?php echo esc_url(home_url('/')); ?>office/">VIEW MORE</a>
          </div>
        </div>
        <div class="original-uniform__img bgextend color01 bgRLextendTrigger">
          <img class="bgappearTrigger" src="<?php echo assets_path() ?>img/common/img06.webp" alt="">
        </div>
      </div>
      <div class="original-uniform__item flex reverse">
        <div class="original-uniform__wrap reverse__item">
          <h3 class="original-uniform__heading">オフィス<br class="sp-only">ユニフォーム</h3>
          <div class="original-uniform__heading--industry">業種例</div>
          <ul class="original-uniform__industry-list">
            <li class="original-uniform__industry-item">
              <span>金融</span>
              <!-- <span>JA</span> -->
              <span>病院事務</span>
            </li>
            <li class="original-uniform__industry-item">
              <span>小売店制服</span>
              <span>旅行代理店</span>
            </li>
          </ul>
          <div class="original-uniform__btn">
            <a href="<?php echo esc_url(home_url('/')); ?>office/">VIEW MORE</a>
          </div>
        </div>
        <div class="original-uniform__img reverse__item bgextend color01 bgRLextendTrigger">
          <img class="bgappearTrigger" src="<?php echo assets_path() ?>img/common/img03.webp" alt="">
        </div>
      </div>
      <div class="original-uniform__item flex">
        <div class="original-uniform__wrap">
          <h3 class="original-uniform__heading">外食・販売<br class="sp-only">ユニフォーム</h3>
          <div class="original-uniform__heading--industry">業種例</div>
          <ul class="original-uniform__industry-list">
            <li class="original-uniform__industry-item">
              <span>外食</span>
              <span>食品販売</span>
              <span>コンビニエンスストア</span>
            </li>
          </ul>
          <div class="original-uniform__btn">
            <a href="<?php echo esc_url(home_url('/')); ?>service/">VIEW MORE</a>
          </div>
        </div>
        <div class="original-uniform__img bgextend color02 bgRLextendTrigger">
          <img class="bgappearTrigger" src="<?php echo assets_path() ?>img/common/img11.webp" alt="">
        </div>
      </div>
      <div class="original-uniform__item flex reverse">
        <div class="original-uniform__wrap reverse__item">
          <h3 class="original-uniform__heading">接客ユニフォーム</h3>
          <div class="original-uniform__heading--industry">業種例</div>
          <ul class="original-uniform__industry-list">
            <li class="original-uniform__industry-item">
              <span>宅配</span>
              <span>レンタカー</span>
              <span>ホテル</span>
              <span>アミューズメント</span>
            </li>
            <li class="original-uniform__industry-item">
              <span>空輸</span>
              <span>運輸業界</span>
              <span>清掃業</span>
            </li>
          </ul>
          <div class="original-uniform__btn">
            <a href="<?php echo esc_url(home_url('/')); ?>service/">VIEW MORE</a>
          </div>
        </div>
        <div class="original-uniform__img reverse__item bgextend color02 bgRLextendTrigger">
          <img class="bgappearTrigger" src="<?php echo assets_path() ?>img/common/img12.webp" alt="">
        </div>
      </div>
      <div class="original-uniform__item flex">
        <div class="original-uniform__wrap">
          <h3 class="original-uniform__heading">工場内作業服</h3>
          <div class="original-uniform__heading--industry">業種例</div>
          <ul class="original-uniform__industry-list">
            <li class="original-uniform__industry-item">
              <span>製造業</span>
              <span>電気</span>
              <span>電機</span>
            </li>
            <li class="original-uniform__industry-item">
              <span>電子部品</span>
              <span>化学</span>
              <span>医薬品</span>
            </li>
          </ul>
          <div class="original-uniform__btn">
            <a href="<?php echo esc_url(home_url('/')); ?>work/">VIEW MORE</a>
          </div>
        </div>
        <div class="original-uniform__img bgextend color03 bgRLextendTrigger">
          <img class="bgappearTrigger" src="<?php echo assets_path() ?>img/common/img09.webp" alt="">
        </div>
      </div>
      <div class="original-uniform__item flex reverse">
        <div class="original-uniform__wrap reverse__item">
          <h3 class="original-uniform__heading">建設・運送・インフラ<br class="sp-only">作業服</h3>
          <div class="original-uniform__heading--industry">業種例</div>
          <ul class="original-uniform__industry-list">
            <li class="original-uniform__industry-item">
              <span>建設業（プラント）</span>
              <span>陸運</span>
              <span>海運</span>
            </li>
            <li class="original-uniform__industry-item">
              <span>航空</span>
              <span>電力</span>
              <span>石油</span>
              <span>ガス</span>
              <span>鉱業</span>
              <span>警備</span>
              <span>重工業</span>
            </li>
          </ul>
          <div class="original-uniform__btn">
            <a href="<?php echo esc_url(home_url('/')); ?>work/">VIEW MORE</a>
          </div>
        </div>
        <div class="original-uniform__img reverse__item bgextend color03 bgRLextendTrigger">
          <img class="bgappearTrigger" src="<?php echo assets_path() ?>img/common/img02.webp" alt="">
        </div>
      </div>
    </div>
  </section>

  <!-- オンワードコーポレートデザインの「オリジナルユニフォーム」の特長 -->
  <section id="point" class="point container">
    <h2 class="ttl-secondary ttl-secondary--al point__ttl">
      <em class="fadein-txt-w">POINT</em>
      <span class="fadein-line"><i class="fadein-txt-w">オンワードコーポレートデザインの<br>「オリジナルユニフォーム」の特長</i></span>
    </h2>
    <div class="point__txt">
      デザイン・機能・耐久に優れた完全オリジナルのユニフォームです。<br>企業のさまざまな課題を解決する一着をご提供いたします。
    </div>
    <div class="point__block">
      <div class="point__item flex">
        <div class="point__img"><img src="<?php echo assets_path() ?>img/top/img-top-point01.webp" alt=""></div>
        <div class="point__wrap">
          <h3 class="point__heading">アパレルメーカーだからこそ<br>できる高いデザイン性</h3>
          <p class="point__txt">
            社内にデザイナーとパタンナーが在籍しているため、迅速にご要望を反映し、お客様にアジャストできる完全オリジナルのデザインをご提案します。<br>また、外部のブランド・デザイナー・クリエイターとのコラボも可能です。
          </p>
        </div>
      </div>
      <div class="point__item flex reverse">
        <div class="point__img reverse__item"><img src="<?php echo assets_path() ?>img/top/img-top-point02.webp" alt="">
        </div>
        <div class="point__wrap reverse__item">
          <h3 class="point__heading">課題解決のための<br>コンサルティング</h3>
          <p class="point__txt">
            お客様ごとに専属チームを設け、現状のユニフォームの課題点を分析し、解決のためのご提案をいたします。<br><br>業務課題だけでなく、ブランディングやリクルートにおける課題解決もご提案いたしまます。
          </p>
        </div>
      </div>
      <div class="point__item flex">
        <div class="point__img"><img src="<?php echo assets_path() ?>img/top/img-top-point03.webp" alt=""></div>
        <div class="point__wrap">
          <h3 class="point__heading">さまざまな業務シーンに<br>対応した高機能・高耐久性</h3>
          <p class="point__txt">
            ストレッチ性や吸汗速乾、通気性、保温性といった機能性の他にも、洗濯耐久性や素材の高耐久性を実現。<br><br>さまざまなシーンにおいて快適な業務をサポートいたします。</p>
        </div>
      </div>
    </div>
    <div class="sec-contact">
      <div class="sec-contact__in">このほかにもお客様の課題やニーズに応じた柔軟なご提案が可能です。<br>オリジナルユニフォームに関するお悩みやご相談がございましたら、<br>ぜひお気軽にお問い合わせください。</div>
      <div class="to-contact__btn">
        <a class="btn btn--quaternary btn--to-contact" href="https://smart.onward-cd.co.jp/contact_c">お問い合わせ・ご相談</a>
      </div>
    </div>
  </section>

  <!-- 選ばれる理由 -->
  <section id="to-reasons" class="to-reasons container">
    <h2 class="ttl-secondary ttl-secondary--al to-reasons__ttl">
      <em class="fadein-txt-w">REASONS</em>
      <span class="fadein-line"><i class="fadein-txt-w">選ばれる理由</i></span>
    </h2>
    <div class="to-reasons__txt">オンワードコーポレートデザインは、高い提案・企画力と、<br class="pc-only">製造まで一貫して社内で行う細やかな体制で多くの企業様に<br class="pc-only">選ばれています。</div>

    <ul class="to-reasons__list">
      <li class="to-reasons__item flex">
        <div class="to-reasons__num">01</div>
        <p class="to-reasons__heading">アパレルメーカーならではの<br>豊富なデザイン・パターン</p>
        <div class="to-reasons__img">
          <img src="<?php echo assets_path() ?>img/common/img-to-reasons01.webp" alt="">
        </div>

      </li>
      <li class="to-reasons__item flex">
        <div class="to-reasons__num">02</div>
        <p class="to-reasons__heading">品質管理・<br>アフターフォロー体制</p>
        <div class="to-reasons__img">
          <img src="<?php echo assets_path() ?>img/common/img-to-reasons02.webp" alt="">
        </div>

      </li>
      <li class="to-reasons__item flex">
        <div class="to-reasons__num">03</div>
        <p class="to-reasons__heading">オンワードグループの<br>ノウハウ・情報網を生かした<br>コンサルティング力</p>
        <div class="to-reasons__img">
          <img src="<?php echo assets_path() ?>img/common/img-to-reasons03.webp" alt="">
        </div>

      </li>
    </ul>
    <div class="to-reasons__btn">
      <a class="btn btn--more" href="<?php echo esc_url(home_url('/')); ?>reasons/">詳しくはこちら</a>
    </div>
  </section>

  <?php get_template_part('template-parts/to-case'); ?>

  <!-- 企業情報 -->
  <section id="to-company" class="to-company container">
    <div class="flex">
      <div class="to-company__block">
        <h2 class="ttl-secondary ttl-secondary--al to-company__ttl">
          <em class="fadein-txt-w">COMPANY</em>
          <span class="fadein-line"><i class="fadein-txt-w">企業情報</i></span>
        </h2>

        <div class="to-company__img sp-only">
          <img src="<?php echo assets_path() ?>img/common/img-to-company.webp" alt="">
        </div>

        <p class="to-company__txt">
          株式会社オンワードコーポレートデザインは、生活文化企業であるオンワードグループの中でBtoBビジネスを主に展開しており、法人様向けにアパレルをベースとしたブランディングやプロモーションの課題を解決するソリューション型のご提案を行っています。<br><br>人と人とのつながりを大切にし、お客様のニーズを受けとめてカスタマイズした商品やサービスの提供を目指しています。
        </p>

        <div class="to-company__btn">
          <a class="btn btn--more" href="<?php echo esc_url(home_url('/')); ?>company/">詳しくはこちら</a>
        </div>
      </div>

      <div class="to-company__img pc-only">
        <img src="<?php echo assets_path() ?>img/common/img-to-company.webp" alt="">
      </div>
    </div>
  </section>

  <?php get_template_part('template-parts/to-document'); ?>
  <?php
  $paged = get_query_var('paged') ? get_query_var('paged') : 1;
  $args = array(
    'posts_per_page' => 10,
    'post_type' => 'column',
    'paged' => $paged,
    'order' => 'DESC',
    'post_status' => 'publish',
  );
  $the_query = new WP_Query($args);
  if ($the_query->have_posts()) :
  ?>
    <!-- お役立ちコラム -->
    <section id="column" class="column container">
      <h2 class="ttl-secondary ttl-secondary--al column__ttl">
        <em class="fadein-txt-w">COLUMN</em>
        <span class="fadein-line"><i class="fadein-txt-w">お役立ちコラム</i></span>
      </h2>
      <ul class="column__list flex">
        <?php while ($the_query->have_posts()) : $the_query->the_post();
          $post_id = get_the_ID();
          $post_terms = get_the_terms($post_id, 'column_category');
        ?>
          <li class="column__item">
            <a href="<?php the_permalink(); ?>">
              <div class="column__thumb"><?php the_post_thumbnail(); ?></div>
              <?php if ($post_terms) : ?>
                <?php foreach ($post_terms as $post_term) : ?>
                  <span class="column__category"><?php echo esc_html($post_term->name); ?></span>
                <?php endforeach; ?>
              <?php endif; ?>
              <h3 class="column__heading"><?php the_title(); ?></h3>
              <span class="column__day"><?php echo get_the_date('Y.m.d'); ?></span>
            </a>
          </li>
        <?php endwhile; ?>

      </ul>
      <div class="column__btn">
        <a class="btn btn--to-list" href="<?php echo esc_url(home_url('/')); ?>column/">お役立ちコラム一覧を見る</a>
      </div>
    </section>
  <?php endif; ?>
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
    <!-- お知らせ -->
    <section id="news" class="news container">
      <h2 class="ttl-secondary ttl-secondary--al news__ttl">
        <em class="fadein-txt-w">NEWS</em>
        <span class="fadein-line"><i class="fadein-txt-w">お知らせ</i></span>
      </h2>
      <ul class="news__list">
        <?php while ($the_query->have_posts()) : $the_query->the_post();
          $post_id = get_the_ID();
          $post_terms = get_the_terms($post_id, 'news_category');
          $lead = get_post_meta($post_id, "lead", true);
          $url = get_post_meta($post_id, "link", true);
          $link_type = CFS()->get('link_type');
          $title = get_the_title($post_id);
        ?>
          <li class="news__item">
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
      <div class="news__btn">
        <a class="btn btn--to-list" href="<?php echo esc_url(home_url('/')); ?>news/">お知らせ一覧を見る</a>
      </div>
    </section>
  <?php endif; ?>
  <?php get_template_part('template-parts/to-contact'); ?>

</main>

<?php get_footer(); ?>