<?php
/*
* Template Name: お問い合わせー確認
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
<section class="confirm">
    <div class="confirm__inner inner">
        <p class="sub-title">CONTACT</p>
        <h2 class="confirm__title title">お問い合わせ</h2>
        <p class="confirm__desc">お問い合わせはまだ完了していません。<br>
            下記の入力内容をご確認し<br class="sp-only">送信ボタンを押してください。</p>
        <?php echo do_shortcode('[mwform_formkey key="24"]'); ?>
    </div>
</section>

<?php
get_footer();