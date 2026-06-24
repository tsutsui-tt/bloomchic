<?php
/*
* Template Name: お問い合わせー完了
*/
?>
<?php

// 外部のCSSを追加
wp_enqueue_style('outside-css', '(URL)');

// 外部のJavaScriptを追加
wp_enqueue_script('outside-js', '(URL)');

wp_enqueue_style('css1', get_template_directory_uri() . '/files/css/contact/contact.css', array(), false, false);
wp_enqueue_script('js1', get_template_directory_uri() . '/files/js/contact/contact.js', array(), '1.0', true);
?>
<?php
get_header();
?>

<section class="thanks">
    <div class="thanks__inner inner">
        <p class="sub-title">CONTACT</p>
        <h2 class="thanks__title title">お問い合わせ</h2>
        <p class="thanks__desc">このたびはお問い合わせ頂き<br class="sp-only">誠にありがとうございます。<br>
            お送り頂きました内容を確認の上、<br class="sp-only">3営業日以内に折り返しご連絡させて頂きます。</p>
        <p class="thanks__desc--sub">また、ご記入頂いたメールアドレスへ、<br class="sp-only">自動返信の確認メールをお送りしております。<br>
            しばらく経ってもメールが届かない場合は、<br class="sp-only">入力頂いたメールアドレスが間違っているか、<br>
            迷惑メールフォルダに振り分けられている<br class="sp-only">可能性がございます。</p>
        <p class="thanks__desc--sub">以上の内容をご確認の上、<br>
            お手数ですがもう一度フォームより<br>
            お問い合わせ頂きますようお願い申し上げます。</p>
    </div>
</section>

<?php
get_footer();