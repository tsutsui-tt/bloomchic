<?php
// 外部のCSSを追加
wp_enqueue_style('outside-css', '(URL)');

// 外部のJavaScriptを追加
wp_enqueue_script('outside-js', 'https://code.jquery.com/jquery-3.6.3.min.js');

wp_enqueue_style('css1', get_template_directory_uri() . '/files/css/front/front.css', array(), false, false);
wp_enqueue_script('js1', get_template_directory_uri() . '/files/js/front/front.js', array(), '1.0', true);
?>
<?php get_header(); ?>

<div class="bg1">
    <!-- ファーストビュー -->
    <section class="fv">
        <picture>
            <source srcset="<?php echo esc_url(get_theme_file_uri("files/images/fv.png")); ?>"
                media="(min-width: 769px)">
            <img class="fv__image" src="<?php echo esc_url(get_theme_file_uri("files/images/fv-sp.png")); ?>" alt="花の写真">
        </picture>
        <h1 class="fv__title">花で彩る、<br class="sp-only">あなたのすてきな日常</h1>
    </section>

    <!-- section1 -->
    <section class="news">
        <div class="news__inner inner">
            <?php if (have_posts()) : ?>
            <ul class="news__list">
                <?php while (have_posts()) : the_post(); ?>
                <li class="news__item">
                    <a class="news__link" href="<?php the_permalink(); ?>">
                        <div class="news__meta">
                            <div class="news__date">
                                <?php echo get_the_date('Y.m.d') ?>
                            </div>
                            <div class="news__category<?php foreach((get_the_category()) as $category) { echo ' news__category--' . $category->slug; } ?>">
                                <?php $category = get_the_category();
                        echo $category[0]->cat_name; ?>
                            </div>
                        </div>
                        <div class="news__title">
                            <?php echo wp_trim_words( get_the_title()); ?>
                        </div>
                    </a>
                </li>
                <?php endwhile; ?>
            </ul>
            <?php endif; ?>
        </div>
    </section>

    <!-- about -->
    <section class="about">
        <div class="about__inner inner2">
            <p class="sub-title">ABOUT</p>
            <h2 class="title">BloomChicについて</h2>
            <div class="about__body">
                <div class="about__content">
                    <h3 class="about__heading">花で彩る、あなたのすてきな日常</h3>
                    <div class="about__text">
                        BloomChic（ブルームシック）は、おしゃれな女性に向けた花屋です。美しい花々を取り揃え、花を通じて日常に彩りを添えるお手伝いをします。ここでは、洗練された花束やアレンジメントが豊富に揃っており、季節ごとのトレンドを反映したアイテムもお楽しみいただけます。
                    </div>
                    <a class="btn btn--more" href="#">MORE</a>
                </div>
                <img class="about__image" src="<?php echo esc_url(get_theme_file_uri("files/images/about-img.png")); ?>"
                    alt="BloomChic店舗の写真">
            </div>
        </div>
        <p class="about__side-text left-text">ABOUT</p>
    </section>
</div>
<div class="bg2">
    <!-- service -->
    <section class="service">
        <div class="service__inner inner2">
            <p class="sub-title">SERVICE</p>
            <h2 class="title">サービス</h2>
            <p class="service__description"> BloomChicは、切花の販売、花束やアレンジメントのオーダーメイド、フラワーアレンジメント教室を開催しています。近隣地区への配達も承っております。</p>
            <ul class="service__list">
                <li class="service__item">
                    <img class="service__image"
                        src="<?php echo esc_url(get_theme_file_uri("files/images/service1.png")); ?>"
                        alt="BloomChicサービス1">
                    <h3 class="service__item-heading">フラワーショップ</h3>
                    <p class="service__item-text">
                        定番のお花から季節のお花、観葉植物、ドライフラワーまで幅広くお取り扱いをしています。お花の組み合わせについてのご相談などお気軽にお声がけくださいませ。</p>
                </li>
                <li class="service__item">
                    <img class="service__image"
                        src="<?php echo esc_url(get_theme_file_uri("files/images/service2.png")); ?>"
                        alt="2BloomChicサービス">
                    <h3 class="service__item-heading">フラワーアレンジメント</h3>
                    <p class="service__item-text">
                        開店祝い・昇進祝い・お誕生日・退職祝いなど、様々な特別な日を華やかに演出する、フラワーギフトをご予算に合わせてお作りいたします。</p>
                </li>
                <li class="service__item">
                    <img class="service__image"
                        src="<?php echo esc_url(get_theme_file_uri("files/images/service3.png")); ?>"
                        alt="BloomChicサービス3">
                    <h3 class="service__item-heading">フラワーアレンジメント教室</h3>
                    <p class="service__item-text">
                        当店では、花のアートを楽しむためのフラワーアレンジメント教室も開催しています。初心者から上級者まで、様々なクラスがあります。季節ごとのアレンジメントなど技術を学べます。</p>
                </li>
                <li class="service__item">
                    <img class="service__image"
                        src="<?php echo esc_url(get_theme_file_uri("files/images/service4.png")); ?>"
                        alt="BloomChicサービス4">
                    <h3 class="service__item-heading">宅配サービス</h3>
                    <p class="service__item-text">
                        ギフトやご自宅用の生花をご自宅までお届けいたします。お気軽にお問い合わせください。</p>
                </li>
                <li class="service__item">
                    <img class="service__image"
                        src="<?php echo esc_url(get_theme_file_uri("files/images/service5.png")); ?>"
                        alt="BloomChicサービス5">
                    <h3 class="service__item-heading">オンラインショップ</h3>
                    <p class="service__item-text">
                        オンライショップでも商品をお買い求めいただけます。ドライフラワーやプリザーブドフラワー of ブーケ、フラワーベースもお取り扱いがございます。</p>
                </li>
            </ul>
            <a class="btn btn--more" href="#">MORE</a>
        </div>
        <p class="service__side-text left-text">SERVICE</p>
    </section>

    <!-- section4 -->
    <section class="items">
        <p class="sub-title">ITEMS</p>
        <h2 class="items__title title">お取り扱い商品</h2>
        <div class="items__grid">
            <a href="#" class="items__card">
                <img class="items__image" src="<?php echo esc_url(get_theme_file_uri("files/images/items1.png")); ?>" alt="BloomChic取扱商品1">
                <div class="items__overlay">
                    <h3 class="items__card-title">フレッシュフラワー</h3>
                    <p class="items__card-text">定番のものから季節の切り花を<br>
                        お取り扱いしています。<br>
                        日常や特別な瞬間に彩りを添えます。</p>
                </div>
            </a>
            <a href="#" class="items__card">
                <img class="items__image" src="<?php echo esc_url(get_theme_file_uri("files/images/items2.png")); ?>" alt="BloomChic取扱商品2">
                <div class="items__overlay">
                    <h3 class="items__card-title">ブーケ</h3>
                    <p class="items__card-text">色とりどりの花々が織りなす<br>
                        美しいブーケをお作りいたします。<br>
                        贈り物やお祝いに最適です。</p>
                </div>
            </a>
            <a href="#" class="items__card">
                <img class="items__image" src="<?php echo esc_url(get_theme_file_uri("files/images/items3.png")); ?>" alt="BloomChic取扱商品3">
                <div class="items__overlay">
                    <h3 class="items__card-title">観葉植物</h3>
                    <p class="items__card-text">緑豊かな観葉植物や多肉植物を<br>お取り扱いしています。</p>
                </div>
            </a>
            <a href="#" class="items__card">
                <img class="items__image" src="<?php echo esc_url(get_theme_file_uri("files/images/items4.png")); ?>" alt="BloomChic取扱商品4">
                <div class="items__overlay">
                    <h3 class="items__card-title">フラワーベース</h3>
                    <p class="items__card-text">シンプルなデザインや作家が制作した<br>
                        アーティスティックなフラワーベースを<br>
                        お取り扱いしています。</p>
                </div>
            </a>
            <a href="#" class="items__card">
                <img class="items__image" src="<?php echo esc_url(get_theme_file_uri("files/images/items5.png")); ?>" alt="BloomChic取扱商品5">
                <div class="items__overlay">
                    <h3 class="items__card-title">胡蝶蘭</h3>
                    <p class="items__card-text">優雅でエレガントな胡蝶蘭。長寿と幸福<br>の象徴として、贈り物にぴったりです。</p>
                </div>
            </a>
            <a href="#" class="items__card">
                <img class="items__image" src="<?php echo esc_url(get_theme_file_uri("files/images/items6.png")); ?>" alt="BloomChic取扱商品6">
                <div class="items__overlay">
                    <h3 class="items__card-title">ドライフラワー</h3>
                    <p class="items__card-text">長く楽しめるドライフラワーのアレンジ<br>メントをお取り扱いしています。</p>
                </div>
            </a>
        </div>
        <a class="btn btn--more" href="#">MORE</a>
    </section>

</div>
<!-- online shop -->
<section class="shop">
    <div class="shop__inner">
		<div class="shop__image-wrap">
            <picture>
                <source srcset="<?php echo esc_url(get_theme_file_uri("files/images/onlineshop.png")); ?>"
                    media="(min-width: 769px)">
                <img class="shop__image" src="<?php echo esc_url(get_theme_file_uri("files/images/onlineshop-sp.png")); ?>" alt="オンラインショップイメージ">
            </picture>
		</div>
        <div class="shop__content">
            <h2 class="shop__title">ONLINE SHOP</h2>
            <div class="shop__text">
                当店では、オンライショップでも商品をお買い求めいただけます。
                生花以外にもドライフラワーやプリザーブドフラワーのブーケ、フラワーベースもお取り扱いがございます。ご自宅用やギフトにおすすめです。
            </div>
            <a class="shop__btn btn btn--onlineshop" href="<?php echo esc_url(home_url('works')); ?>">Online shop</a>
        </div>
    </div>
</section>
<!-- faq -->
<section class="faq">
    <div class="faq__inner inner">
        <p class="sub-title">FAQ</p>
        <h2 class="faq__title title">よくある質問</h2>
        <div class="faq__wrap">
            <ul class="faq__list">
                <li class="faq__item">
                    <div class="faq__trigger">
                        <img class="faq__question-icon" src="<?php echo esc_url(get_theme_file_uri("files/images/faq-q.svg")); ?>"
                            alt="Questionロゴ">
                        <p class="faq__question">カスタムオーダーはできますか？</p>
                    </div>
                    <div class="faq__content">
                        <div class="faq__answer-inner">
                            <img class="faq__answer-icon" src="<?php echo esc_url(get_theme_file_uri("files/images/faq-a.svg")); ?>"
                                alt="Answerロゴ">
                            <p class="faq__answer">はい、お好みや用途に合わせてカスタムオーダーを承っております。詳細についてはお気軽にお問い合わせください。</p>
                        </div>
                    </div>
                </li>
                <li class="faq__item">
                    <div class="faq__trigger">
                        <img class="faq__question-icon" src="<?php echo esc_url(get_theme_file_uri("files/images/faq-q.svg")); ?>"
                            alt="Questionロゴ">
                        <p class="faq__question">教室の受講料金はどれくらいですか？</p>
                    </div>
                    <div class="faq__content">
                        <div class="faq__answer-inner">
                            <img class="faq__answer-icon" src="<?php echo esc_url(get_theme_file_uri("files/images/faq-a.svg")); ?>"
                                alt="Answerロゴ">
                            <p class="faq__answer">フラワーアレンジメント教室の受講料金はクラスによって異なります。最新の情報やスケジュールについてはお知らせをご覧ください</p>
                        </div>
                    </div>
                </li>
                <li class="faq__item">
                    <div class="faq__trigger">
                        <img class="faq__question-icon" src="<?php echo esc_url(get_theme_file_uri("files/images/faq-q.svg")); ?>"
                            alt="Questionロゴ">
                        <p class="faq__question">宅配サービスはどのエリアまで<br class="sp-only">対応していますか？</p>
                    </div>
                    <div class="faq__content">
                        <div class="faq__answer-inner">
                            <img class="faq__answer-icon" src="<?php echo esc_url(get_theme_file_uri("files/images/faq-a.svg")); ?>"
                                alt="Answerロゴ">
                            <p class="faq__answer">現在、宅配サービスは○○エリアまで対応しています。詳細はお問い合わせいただくか、店舗でご確認ください。</p>
                        </div>
                    </div>
                </li>
                <li class="faq__item">
                    <div class="faq__trigger">
                        <img class="faq__question-icon" src="<?php echo esc_url(get_theme_file_uri("files/images/faq-q.svg")); ?>"
                            alt="Questionロゴ">
                        <p class="faq__question">法人向けお祝い花の取り扱いは<br class="sp-only">ありますか？</p>
                    </div>
                    <div class="faq__content">
                        <div class="faq__answer-inner">
                            <img class="faq__answer-icon" src="<?php echo esc_url(get_theme_file_uri("files/images/faq-a.svg")); ?>"
                                alt="Answerロゴ">
                            <p class="faq__answer">胡蝶蘭などお祝い向けのお花も取り扱っております。詳細はお問い合わせください。</p>
                        </div>
                    </div>
                </li>
                <li class="faq__item">
                    <div class="faq__trigger">
                        <img class="faq__question-icon" src="<?php echo esc_url(get_theme_file_uri("files/images/faq-q.svg")); ?>"
                            alt="Questionロゴ">
                        <p class="faq__question">支払い方法は何がありますか</p>
                    </div>
                    <div class="faq__content">
                        <div class="faq__answer-inner">
                            <img class="faq__answer-icon" src="<?php echo esc_url(get_theme_file_uri("files/images/faq-a.svg")); ?>"
                                alt="Answerロゴ">
                            <p class="faq__answer">現金、クレジットカード、各種QRコード決済に対応しています。</p>
                        </div>
                    </div>
                </li>
            </ul>
        </div>
    </div>
    <p class="faq__side-text left-text">FAQ</p>
</section>
<!-- contact -->
<section class="contact" id="contact">
    <div class="contact__inner inner">
        <p class="sub-title">CONTACT</p>
        <h2 class="contact__title title">お問い合わせ</h2>
        <?php echo do_shortcode('[mwform_formkey key="24"]'); ?>
    </div>
    <p class="contact__side-text left-text">CONTACT</p>
</section>
<?php get_footer(); ?>