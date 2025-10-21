<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
  <!-- Google Tag Manager -->
  <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
  new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
  j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
  'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
  })(window,document,'script','dataLayer','GTM-NVBC4BJK');</script>
  <!-- End Google Tag Manager -->

  <meta charset="<?php esc_html(bloginfo('charset')); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <meta name="keywords" content="">
  <!-- <meta name="description" content="ディスクリプション"> -->
  <meta name="author" content="">
  <!-- <title>サイトタイトル</title> -->
  <meta name="format-detection" content="telephone=no">

  <!-- Schema.org markup for Google+ -->
  <meta itemprop="name" content="">
  <meta itemprop="image" content="">

  <!-- Web font -->
  <link rel="stylesheet" href="https://use.typekit.net/ncf8fus.css">
  <link rel="preload" href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@400;500;700;900&display=swap"
    as="style">

  <!-- Style sheet -->
  <link rel="stylesheet" href="<?php echo assets_path() ?>css/main.css">
  <?php wp_head(); ?>
</head>

<body class="">
  <!-- Google Tag Manager (noscript) -->
  <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-NVBC4BJK"
  height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
  <!-- End Google Tag Manager (noscript) -->
  <header class="header">
    <div class="in">
      <div class="flex aiC">
        <div class="in__logo">
          <a href="<?php echo esc_url(home_url('/')); ?>" class="in__logo__img"><img
              src="<?php echo assets_path() ?>img/common/onward_logo.svg" alt="株式会社オンワードコーポレートデザイン"></a>
          <span class="in__service-name">- ORIGINAL UNIFORM -</span>
        </div>
        <div class="in__nav flex aiC">
          <ul class="flex aiC pc-only">
            <li><a href="https://smart.onward-cd.co.jp/uniform_service_guide?_bdsid=3Ytoth.pcapVal.1731314606228.1731314624&_bd_prev_page=https%3A%2F%2Funiform.onward-cd.co.jp%2Fservice-document%2F&_bdrpf=1" class="in__cta in__cta--service">サービス資料</a></li>
            <li><a href="https://smart.onward-cd.co.jp/contact_c" class="in__cta in__cta--contact">CONTACT</a></li>
          </ul>
          <div id="nav-toggle" class="in__hamburger">
            <span></span>
            <span></span>
            <span></span>
          </div>
        </div>
      </div>

      <nav id="gloval-nav" class="in__list-block">
        <div class="flex">
          <ul class="in__list">
            <li class="in__list--heading">業種から探す</li>
            <li><a href="<?php echo esc_url(home_url('/')); ?>office/">ファッション系・オフィスユニフォーム</a></li>
            <li><a href="<?php echo esc_url(home_url('/')); ?>service/">外食・販売・接客業向けユニフォーム</a></li>
            <li><a href="<?php echo esc_url(home_url('/')); ?>work/">工場内・建設・運送・インフラ作業服</a></li>
          </ul>

          <ul class="in__list">
            <li class="in__list--heading">サービスについて</li>
            <li><a href="<?php echo esc_url(home_url('/')); ?>case/">実績・事例紹介</a></li>
            <li><a href="<?php echo esc_url(home_url('/')); ?>reasons/">選ばれる理由</a></li>
          </ul>

          <ul class="in__list">
            <li class="in__list--heading">お役立ち情報</li>
            <li><a href="<?php echo esc_url(home_url('/')); ?>document/">お役立ち資料</a></li>
            <li><a href="<?php echo esc_url(home_url('/')); ?>column/">お役立ちコラム</a></li>
            <li><a href="<?php echo esc_url(home_url('/')); ?>news/">お知らせ</a></li>
          </ul>

          <ul class="in__list sp-only">
            <li class="in__list--heading">お問い合わせ</li>
            <li><a href="https://smart.onward-cd.co.jp/uniform_service_guide?_bdsid=3Ytoth.pcapVal.1731314606228.1731314624&_bd_prev_page=https%3A%2F%2Funiform.onward-cd.co.jp%2Fservice-document%2F&_bdrpf=1">サービス資料ダウンロード</a></li>
            <li><a href="https://smart.onward-cd.co.jp/contact_c">お問い合わせ・ご相談</a></li>
          </ul>
        </div>
      </nav>
    </div>
  </header>