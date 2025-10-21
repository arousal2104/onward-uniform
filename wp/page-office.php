<?php get_header(); ?>

<main>

  <?php get_template_part('template-parts/fix-bnr'); ?>

  <!-- hero -->
  <section id="lp-hero" class="lp-hero">
    <div class="lp-hero__bg lp-hero__bg--01 fadein-up-zoom02"></div>
    <div class="lp-hero__in flex">
      <h1 class="lp-hero__ttl fadein-txt-w2">
        <em>FASHION <br class="sp-only">/ OFFICE UNIFORM</em>
        <span class="f-strong cl-tertiary">高いデザイン性 </span>と、<br>
        <span class="f-strong cl-secondary">スタッフへの細やかな配慮</span> を備えた<br>
        ファッション系・オフィスユニフォーム
      </h1>
    </div>
  </section>

  <!-- オリジナルユニフォーム一覧 -->
  <section id="original-uniform" class="original-uniform original-uniform--wide">
    <div class="container">
      <h2 class="original-uniform__lead">
        あらゆる職種向けの<br>
        オリジナルユニフォームを<br>
        お作りいたします
      </h2>
      <p class="original-uniform__txt">
        化粧品・宝飾・ラグジュアリーブランド・金融・病院事務・インフォメーション・ショールーム・ホテル・旅行・店服など…<br><br>企画、素材の開発、デザインまで幅広い業種・業態に合わせた完全オリジナルのユニフォームを社内一貫体制でご提供いたします。
      </p>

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
          </div>
          <div class="original-uniform__img reverse__item bgextend color01 bgRLextendTrigger">
            <img class="bgappearTrigger" src="<?php echo assets_path() ?>img/common/img03.webp" alt="">
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- こんなニーズ・お悩みをお持ちの方におすすめです -->
  <section id="needs" class="needs container">
    <h2 class="ttl-secondary ttl-secondary--al needs__ttl">
      <em class="fadein-txt-w">NEEDS</em>
      <span class="fadein-line"><i class="fadein-txt-w">こんなニーズ・お悩みを<br>お持ちの方におすすめです</i></span>
    </h2>

    <div class="needs__block">
      <ul class="flex">
        <li class="needs__item">
          <a href="#our-solution-item01">
            <h3 class="needs__heading">雇用を促進・<br>離職を防止したい</h3>
            <div class="needs__img">
              <img src="<?php echo assets_path() ?>img/lp/img-needs01.webp" alt="">
            </div>
          </a>
        </li>
        <li class="needs__item">
          <a href="#our-solution-item02">
            <h3 class="needs__heading">自社のブランディング・<br>認知度を上げたい</h3>
            <div class="needs__img">
              <img src="<?php echo assets_path() ?>img/lp/img-needs02.webp" alt="">
            </div>
          </a>
        </li>
        <li class="needs__item">
          <a href="#our-solution-item03">
            <h3 class="needs__heading">安全性・機能性に配慮した<br>ユニフォームにしたい</h3>
            <div class="needs__img">
              <img src="<?php echo assets_path() ?>img/lp/img-needs03.webp" alt="">
            </div>
          </a>
        </li>
      </ul>
    </div>

  </section>

  <!-- オンワードコーポレートデザインのファッション系・オフィスユニフォームが解決します -->
  <section id="our-solution" class="our-solution">
    <div class="container">
      <h2 class="ttl-secondary ttl-secondary--al our-solution__ttl">
        <em class="fadein-txt-w">OUR SOLUTION</em>
        <span class="fadein-line"></span>
      </h2>
      <p class="our-solution__lead fadein-txt-w">オンワードコーポレートデザインのファッション系・オフィスユニフォーム<br class="pc-only">が解決します</p>
      <div class="our-solution__block">
        <div id="our-solution-item01" class="our-solution__item flex">
          <div class="our-solution__wrap">
            <h3 class="our-solution__heading"><em>社員の雇用・離職</em><br>でお悩みの方へ</h3>
            <h4 class="our-solution__subheading">デザイン・機能性向上、社会課題への対応で<br class="pc-only">雇用促進・社員満足度向上</h4>
            <p class="our-solution__txt">
              オンワードコーポレートデザインでは、お客様ごとに専属チームを設け、現状の課題や、現場の方のユニフォームに関する不満点などを分析し、解決のための企画・設計などを行い、課題解決のためのユニフォームをご提供いたします。デザイン性や機能性だけでなく、ジェンダーレス対応など、社員の満足度を向上させ、離職防止や雇用の促進をサポートいたします。
            </p>
          </div>
          <div class="our-solution__img"><img class="bgappearTrigger" src="<?php echo assets_path() ?>img/lp/img-our-solution01.webp" alt="">
          </div>

        </div>
        <div id="our-solution-item02" class="our-solution__item flex reverse">
          <div class="our-solution__wrap reverse__item">
            <h3 class="our-solution__heading"><em>ブランディング・認知度向上</em><br>でお悩みの方へ</h3>
            <h4 class="our-solution__subheading">企業と働く女性を輝かせ、<br>魅力を発信できる高いデザイン性</h4>
            <p class="our-solution__txt">
              ファッション系・オフィスユニフォームを通して、お客様の企業イメージや認知度の向上のために、社内のデザイナー・パタンナーが、迅速にご要望を反映し完全オリジナルのデザインをご提案します。<br>外部のブランド・デザイナー・クリエイターとのコラボも可能です。
            </p>
          </div>
          <div class="our-solution__img reverse__item"><img class="bgappearTrigger" src="<?php echo assets_path() ?>img/lp/img-our-solution02.webp" alt=""></div>
        </div>
        <div id="our-solution-item03" class="our-solution__item flex">
          <div class="our-solution__wrap">
            <h3 class="our-solution__heading"><em>ユニフォームのデザイン・機能性</em><br class="pc-only">でお悩みの方へ</h3>
            <h4 class="our-solution__subheading">デザイン・品質・機能を備えた<br>ファッション系・オフィスユニフォームをご提供</h4>
            <p class="our-solution__txt">
              総合アパレル企業のノウハウを活かした高いデザイン性はもちろん、ストレッチ性、防透性、防汚性、耐摩耗性、ウォッシャブル性、マタニティ対応など、女性スタッフへの細やかな配慮を備えた高品質なファッション系・オフィスユニフォームをご提供いたします。
            </p>
          </div>
          <div class="our-solution__img"><img class="bgappearTrigger" src="<?php echo assets_path() ?>img/lp/img-our-solution03.webp" alt=""></div>
        </div>
      </div>
      <div class="sec-contact">
        <div class="sec-contact__in">このほかにもお客様の課題やニーズに応じた柔軟なご提案が可能です。<br>オリジナルユニフォームに関するお悩みやご相談がございましたら、<br>ぜひお気軽にお問い合わせください。</div>
        <div class="to-contact__btn">
          <a class="btn btn--quaternary btn--to-contact" href="https://smart.onward-cd.co.jp/contact_c">お問い合わせ・ご相談</a>
        </div>
      </div>
    </div>
  </section>

  <?php get_template_part('template-parts/to-case'); ?>

  <?php get_template_part('template-parts/to-document'); ?>

  <?php get_template_part('template-parts/delivery-schedule'); ?>

  <?php get_template_part('template-parts/to-contact'); ?>

  <div class="breadcrumbs">
    <ul class="breadcrumbs__list">
      <li class="breadcrumbs__item"><a href="<?php echo esc_url(home_url('/')); ?>">トップ</a></li>
      <li class="breadcrumbs__item"><span>ファッション系・オフィスユニフォーム</span></li>
    </ul>
  </div>

</main>

<?php get_footer(); ?>