<!-- Footer Section Begin -->
    <footer class="footer spad set-bg" data-setbg="<?php echo get_template_directory_uri(); ?>/img/footer-bg.png">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-6">
                    <div class="footer__address">
                        <ul>
                            <li>
                                <i class="fa fa-phone"></i>
                                <p>Phone</p>
                                <h6><?php echo esc_html(get_theme_mod('footer_phone', '+63 900 000 0000')); ?></h6>
                            </li>
                            <li>
                                <i class="fa fa-envelope"></i>
                                <p>Email</p>
                                <h6><?php echo esc_html(get_theme_mod('footer_email', 'info@example.com')); ?></h6>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4 offset-lg-1 col-md-6">
                    <div class="footer__social">
                        <h2><?php echo esc_html(get_theme_mod('footer_brand_name', 'IOS')); ?></h2>
                        <div class="footer__social__links">
                            <?php if (get_theme_mod('facebook_url')) : ?>
                                <a href="<?php echo esc_url(get_theme_mod('facebook_url')); ?>" target="_blank">
                                    <i class="fa fa-facebook"></i>
                                </a>
                            <?php endif; ?>

                            <?php if (get_theme_mod('instagram_url')) : ?>
                                <a href="<?php echo esc_url(get_theme_mod('instagram_url')); ?>" target="_blank">
                                    <i class="fa fa-instagram"></i>
                                </a>
                            <?php endif; ?>

                            <?php if (get_theme_mod('youtube_url')) : ?>
                                <a href="<?php echo esc_url(get_theme_mod('youtube_url')); ?>" target="_blank">
                                    <i class="fa fa-youtube-play"></i>
                                </a>
                            <?php endif; ?>

                            <?php if (get_theme_mod('tiktok_url')) : ?>
                                <a href="<?php echo esc_url(get_theme_mod('tiktok_url')); ?>" target="_blank">
                                    <i class="fa fa-music"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 offset-lg-1 col-md-6">
                    <div class="footer__newslatter">
                        <h4>Stay With me</h4>
                        <form action="#">
                            <input type="text" placeholder="Email">
                            <button type="submit"><i class="fa fa-send-o"></i></button>
                        </form>
                    </div>
                </div>
            </div>
            <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
			<div class="footer__copyright__text">
				<p>
                    Copyright &copy; <?php echo date('Y'); ?>
                    <?php echo esc_html(get_theme_mod('footer_copyright', 'All rights reserved.')); ?>
                </p>
			</div>
			<!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
        </div>
    </footer>
    <!-- Footer Section End -->

	<script>
		function openVideo() {
			document.getElementById('videoModal').style.display = 'flex';
		}

		function closeVideo() {
			document.getElementById('videoModal').style.display = 'none';
		}
	</script>

    <!-- Js Plugins -->
    <script src="<?php echo get_template_directory_uri(); ?>/js/jquery-3.3.1.min.js"></script>
    <script src="<?php echo get_template_directory_uri(); ?>/js/bootstrap.min.js"></script>
    <script src="<?php echo get_template_directory_uri(); ?>/js/jquery.magnific-popup.min.js"></script>
    <script src="<?php echo get_template_directory_uri(); ?>/js/jquery.nicescroll.min.js"></script>
    <script src="<?php echo get_template_directory_uri(); ?>/js/jquery.barfiller.js"></script>
    <script src="<?php echo get_template_directory_uri(); ?>/js/jquery.countdown.min.js"></script>
    <script src="<?php echo get_template_directory_uri(); ?>/js/jquery.slicknav.js"></script>
    <script src="<?php echo get_template_directory_uri(); ?>/js/owl.carousel.min.js"></script>
    <script src="<?php echo get_template_directory_uri(); ?>/js/main.js"></script>

    <!-- Music Plugin -->
    <script src="<?php echo get_template_directory_uri(); ?>/js/jquery.jplayer.min.js"></script>
    <script src="<?php echo get_template_directory_uri(); ?>/js/jplayerInit.js"></script>

<?php wp_footer(); ?>
</body>

</html>