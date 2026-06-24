<?php
function my_enqueue_scripts()
{
    $time_string = date('YmdHis');

    // reset.cssを最初に読み込む
    wp_enqueue_style('reset', get_template_directory_uri() . '/files/css/common/reset.css', array(), $time_string);

    // header.cssとfooter.cssを読み込む
    wp_enqueue_style('header', get_template_directory_uri() . '/files/css/common/header.css', array(), $time_string);
    wp_enqueue_style('footer', get_template_directory_uri() . '/files/css/common/footer.css', array(), $time_string);

    // その他のスタイルシートとJavaScript
    wp_enqueue_style('styles', get_template_directory_uri() . '/files/css/common/common.css', array(), $time_string);
    wp_enqueue_script('script_js', get_template_directory_uri() . '/files/js/common/common.js', array(), $time_string, true);
}
add_action('wp_enqueue_scripts', 'my_enqueue_scripts');


// アイキャッチ画像を利用できるようにする
add_theme_support('post-thumbnails');


function mvwpform_autop_filter() {
    if (class_exists('MW_WP_Form_Admin')) {
      $mw_wp_form_admin = new MW_WP_Form_Admin();
      $forms = $mw_wp_form_admin->get_forms();
      foreach ($forms as $form) {
        add_filter('mwform_content_wpautop_mw-wp-form-' . $form->ID, '__return_false');
      }
    }
  }
  mvwpform_autop_filter();