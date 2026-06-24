</main>
<?php if (!is_front_page()) : ?>
<?php endif; ?>
<footer class="footer">
    <div class="footer__inner">
        <div class="footer__top">
            <div class="footer__logo">
                <img src="<?php echo esc_url(get_theme_file_uri("files/images/footer-logo.svg")); ?>" alt="Bloom chicロゴ">
            </div>
            <ul class="footer__nav">
                <li class="footer__nav-item">
                    <a class="footer__nav-link" href="#">BloomChicについて</a>
                </li>
                <li class="footer__nav-item">
                    <a class="footer__nav-link" href="#">サービス</a>
                </li>
                <li class="footer__nav-item">
                    <a class="footer__nav-link" href="#">よくある質問</a>
                </li>
                <li class="footer__nav-item">
                    <a class="footer__nav-link" href="#">お知らせ</a>
                </li>
                <li class="footer__nav-item">
                    <a class="footer__nav-link" href="#">お取り扱い商品</a>
                </li>
            </ul>
        </div>
        <div class="footer__bottom">
            <div class="footer__sns">
                <a href="#" class="footer__sns-link footer__sns-link--instagram">
                    <img src="<?php echo esc_url(get_theme_file_uri("files/images/footer-instagram.svg")); ?>" alt="Instagram">
                </a>
                <a href="#" class="footer__sns-link footer__sns-link--x">
                    <img src="<?php echo esc_url(get_theme_file_uri("files/images/footer-x.svg")); ?>" alt="X">
                </a>
                <a href="#" class="footer__sns-link footer__sns-link--facebook">
                    <img src="<?php echo esc_url(get_theme_file_uri("files/images/footer-facebook.svg")); ?>" alt="Facebook">
                </a>
            </div>
            <div class="footer__address">
                <ul class="footer__address-list">
                    <li class="footer__address-item">
                        BloomChic
                    </li>
                    <li class="footer__address-item">
                        〒000-0000
                    </li>
                    <li class="footer__address-item">
                        東京都世田谷区奥沢××-×
                    </li>
                    <li class="footer__address-item">
                        TEL 000-000-0000
                    </li>
                    <li class="footer__address-item">
                        営業時間 10:00～19:00（不定休）
                    </li>
                </ul>
            </div>
        </div>
        <p class="footer__copyright">©️ 2024 BloomChic </p>
    </div>
</footer>

</body>
<?php wp_footer(); ?>

</html>