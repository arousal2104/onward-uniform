<?php

/**
 * Template Name: お問い合わせ サンクス
 */
?>
<?php get_header(); ?>

<main>

  <!-- hero -->
  <section id="contact__thanks" class="contact__thanks container flex">

    <h1 class="contact__thanks__ttl">お問合せ・ご相談ありがとうございます。</h1>
    <p class="contact__thanks__txt">後日、弊社担当より<br class="sp-only">ご連絡させていただきます。</p>

    <div class="contact__thanks__btn">
      <a class="btn btn--to-top btn--tertiary" href="<?php echo esc_url(home_url('/')); ?>">トップページへ戻る</a>
    </div>

  </section>

</main>

<?php get_footer(); ?>