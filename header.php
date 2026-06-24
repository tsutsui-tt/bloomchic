<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>
        <?php
        global $page, $paged;
        if (is_front_page()) : //トップページ
            echo '';
            bloginfo('name');
        elseif (is_home()) : //ブログページ（ブログサイトの場合はトップページ）
            wp_title('｜', true, 'right');
            bloginfo('name');
        elseif (is_page()) : //固定ページ
            wp_title('｜', true, 'right');
            bloginfo('name');
        elseif (is_single()) : //投稿ページ
            wp_title('｜', true, 'right');
            bloginfo('name');
        elseif (is_category()) : //カテゴリーページ
            single_term_title();
            echo '｜';
            bloginfo('name');
        elseif (is_tag()) : //タグページ
            single_term_title();
            echo '｜';
            bloginfo('name');
        elseif (is_archive()) : //アーカイブページ
            wp_title('');
            echo '｜';
            bloginfo('name');
        elseif (is_search()) : //検索結果ページ
            wp_title('');
            echo '｜';
            bloginfo('name');
        elseif (is_404()) : //404ページ
            echo '404｜';
            bloginfo('name');
        endif;
        if ($paged >= 2 || $page >= 2) : //２ページ目以降の場合
            echo '｜' . sprintf(
                '%sページ',
                max($paged, $page)
            );
        endif;
        ?>
    </title>
    <meta name="description" content="<?php bloginfo('description'); ?>" />
    <!-- OGP -->
    <meta property="og:url" content="<?php echo esc_url(home_url('/')); ?>" />
    <meta property="og:title" content="<?php bloginfo('name'); ?>" />
    <meta property="og:type" content="website" />
    <meta property="og:description" content="<?php bloginfo('description'); ?>" />
    <meta property="og:image" content="https://tree123.blog/bloomchic/wp-content/themes/bloomchic/files/images/ogp.jpg" />
    <!-- Fonts (初期値はgoogleゴシックと明朝) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Zen+Old+Mincho:wght@400;500;700;900&display=swap" rel="stylesheet">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <header>
        <div class="header__inner">
            <a class="header__logo" href='<?php echo esc_url(home_url("#")); ?>'>
                <img src="<?php echo esc_url(get_theme_file_uri("files/images/header-logo.svg")); ?>" alt="BloomChicロゴ">
            </a>
            <div class="header__menu">
                <a class="header__menu-link header__menu-link--mail" href="#contact">Contact</a>
                <a class="header__menu-link header__menu-link--cart" href="<?php echo esc_url(home_url('works')); ?>">Online shop</a>
            </div>
            <div class="header__toggle">
                <div class="header__toggle-icon">
                    <span></span><span></span><span></span>
                </div>
            </div>
        </div>
        <nav class="header__nav">
            <img class="header__nav-image"
                src="<?php echo esc_url(get_theme_file_uri("files/images/header__nav.png")); ?>" alt="花の写真">
            <div class="header__nav-content">
                <img class="header__nav-logo"
                    src="<?php echo esc_url(get_theme_file_uri("files/images/header-logo.svg")); ?>" alt="BloomChicロゴ">
                <div class="header__nav-menu">
                    <ul class="header__nav-menu-list">
                        <li class="header__nav-menu-item">
                            <a class="header__nav-menu-link" href="#">BloomChicについて</a>
                        </li>
                        <li class="header__nav-menu-item">
                            <a class="header__nav-menu-link" href="#">サービス</a>
                        </li>
                        <li class="header__nav-menu-item">
                            <a class="header__nav-menu-link" href="#">よくある質問</a>
                        </li>
                        <li class="header__nav-menu-item">
                            <a class="header__nav-menu-link" href="#">お知らせ</a>
                        </li>
                        <li class="header__nav-menu-item">
                            <a class="header__nav-menu-link" href="#">お取り扱い商品</a>
                        </li>
                    </ul>
                </div>
                <div class="header__nav-btn">
                    <a href="#contact" class="btn btn--contact">Contact</a>
                    <a href="#" class="btn btn--onlineshop">Online shop</a>
                </div>
                <div class="header__bottom">
                    <div class="header__bottom-inner">
                        <div class="header__sns">
                            <a href="#" class="header__sns-link header__sns-link--instagram">
                                <img src="<?php echo esc_url(get_theme_file_uri("files/images/header-instagram.svg")); ?>" alt="Instagram">
                            </a>
                            <a href="#" class="header__sns-link header__sns-link--x">
                                <img src="<?php echo esc_url(get_theme_file_uri("files/images/header-x.svg")); ?>" alt="X">
                            </a>
                            <a href="#" class="header__sns-link header__sns-link--facebook">
                                <img src="<?php echo esc_url(get_theme_file_uri("files/images/header-facebook.svg")); ?>" alt="Facebook">
                            </a>
                        </div>
                        <a class="header__privacy-link" href="#">プライバシーポリシー</a>
                    </div>
                    <img class="header__bottom-flower"
                        src="<?php echo esc_url(get_theme_file_uri("files/images/header__nav-flower.png")); ?>" alt="Flower">
                </div>
            </div>
        </nav>
    </header>
    <main>