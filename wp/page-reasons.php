<?php get_header(); ?>

<main>

  <?php get_template_part('template-parts/fix-bnr'); ?>

  <!-- hero -->
  <section id="reasons-hero" class="reasons-hero">
    <div class="reasons-hero__bg fadein-up-zoom02"></div>
    <div class="container">
      <h1 class="ttl-secondary ttl-secondary--al reasons-hero__ttl">
        <em class="fadein-txt-w2">REASONS</em>
        <span class="fadein-line2"><i class="fadein-txt-w2">選ばれる理由</i></span>
      </h1>
      <p class="reasons-hero__txt fadein-txt-w2">オンワードコーポレートデザインは<br>
        アパレルメーカーならではのデザイン・提案力と<br class="pc-only">確かな品質を担保する管理・フォロー体制で<br class="pc-only">選ばれています</p>
    </div>
  </section>

  <section id="reasons" class="reasons container">
    <ul class="reasons__list">
      <li class="reasons__item flex">
        <div class="reasons__wrap">
          <div class="reasons__heading-block flex">
            <div class="reasons__num">01</div>
            <p class="reasons__heading">アパレルメーカーならではの<br class="pc-only">豊富なデザイン・パターン</p>
          </div>
          <div class="reasons__desc">総合アパレル企業のノウハウを生かし、素材、パターン、デザインなどあらゆる視点からお客様の求めるデザインを形にします。
            社内のデザイナー・パターンナーが、迅速にご要望を反映し、お客様の求める完全オリジナルのデザインをご提案することができます。</div>
        </div>
        <div class="reasons__img bgextend bgRLextendTrigger">
          <img class="bgappearTrigger" src="<?php echo assets_path() ?>img/common/img-to-reasons01.webp" alt="">
        </div>

      </li>
      <li class="reasons__item flex reverse">
        <div class="reasons__wrap reverse__item">
          <div class="reasons__heading-block flex">
            <div class="reasons__num">02</div>
            <p class="reasons__heading">品質管理・<br>アフターフォロー体制</p>
          </div>
          <div class="reasons__desc">オンワードコーポレートデザインの厳しい品質基準を設けながらも、社内一気通貫で行う高い生産力と品質管理体制でご要望の品質・納期を実現いたします。
            在庫管理・運用・クリーニング・再発注など、納品後もしっかりとサポートもします。<br>レンタルも可能なのでぜひお問い合わせください。</div>
        </div>
        <div class="reasons__img bgextend bgRLextendTrigger reverse__item">
          <img class="bgappearTrigger" src="<?php echo assets_path() ?>img/common/img-to-reasons02.webp" alt="">
        </div>

      </li>
      <li class="reasons__item flex">
        <div class="reasons__wrap">
          <div class="reasons__heading-block flex">
            <div class="reasons__num">03</div>
            <p class="reasons__heading">オンワードグループの<br class="pc-only">ノウハウ・情報網を生かした<br class="pc-only">コンサルティング力</p>
          </div>
          <div class="reasons__desc">単なるユニフォームの提供だけでなく、オンワードグループのノウハウ・情報網を生かし、コンサルティングによって課題解決につながるユニフォームをご提供いたします。
          </div>
        </div>
        <div class="reasons__img bgextend bgRLextendTrigger">
          <img class="bgappearTrigger" src="<?php echo assets_path() ?>img/common/img-to-reasons03.webp" alt="">
        </div>

      </li>
    </ul>
    <!-- <div class="reasons__btn">
      <a class="btn btn--more" href="https://smart.onward-cd.co.jp/contact_c">詳しくはこちら</a>
    </div> -->
  </section>

  <!-- 実績企業 -->
  <section id="our-client" class="our-client our-client--wide">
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

  <?php get_template_part('template-parts/to-contact'); ?>

  <div class="breadcrumbs">
    <ul class="breadcrumbs__list">
      <li class="breadcrumbs__item"><a href="<?php echo esc_url(home_url('/')); ?>">トップ</a></li>
      <li class="breadcrumbs__item"><span>選ばれる理由</span></li>
    </ul>
  </div>

</main>

<?php get_footer(); ?>