<?php

/**
 * Template Name: サービス資料　サンクス
 */
?>
<?php get_header(); ?>

<main>

  <!-- hero -->
  <section id="service-document__thanks" class="service-document__thanks container flex">

    <h1 class="service-document__thanks__ttl">お役立ち資料ダウンロード<br class="sp-only">ありがとうございました。</h1>
    <p class="service-document__thanks__txt">ご入力いただきましたメールアドレス宛に<br class="pc-only">資料のダウンロード用URLを送信させていただきました。</p>

    <div class="service-document__thanks__btn">
      <a class="btn btn--to-top btn--secondary" href="<?php echo esc_url(home_url('/')); ?>">トップページへ戻る</a>
    </div>

  </section>

</main>

<?php get_footer(); ?>