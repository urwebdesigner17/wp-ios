<?php get_header(); ?>

<!-- Hero Section Begin -->
<!--This PHP code is for customizing hero background image-->
<?php
    $hero_bg = get_theme_mod('hero_background_image');

    if (empty($hero_bg)) {
        $hero_bg = get_template_directory_uri() . '/img/hero-bg2.png';
    }
?>
<section class="hero spad set-bg"
    data-setbg="<?php echo esc_url($hero_bg); ?>">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="hero__text">
                        <span><?php echo get_theme_mod('hero_subtitle', 'Institute Of Sound'); ?></span>
                        <h1><?php echo get_theme_mod('hero_title', 'Master the heart beats'); ?></h1>
                        <p><?php echo get_theme_mod('hero_description', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.'); ?></p>
                        <!--<a href="https://vimeo.com/257782037?fl=pl&fe=sh" class="play-btn video-popup"><i class="fa fa-play"></i></a>-->
						<!-- Play Button -->
						<a href="#" class="play-btn" onclick="openVideo(); return false;">
							<i class="fa fa-play"></i>
						</a>

						<!-- Video Popup -->
						<div id="videoModal" class="video-modal">
							<div class="video-content">
								<span class="close-btn" onclick="closeVideo()">&times;</span>

								<iframe
									id="vimeoFrame"
									src="https://player.vimeo.com/video/257782037?h=d55da928de"
									width="800"
									height="450"
									frameborder="0"
									allow="autoplay; fullscreen; picture-in-picture"
									allowfullscreen>
								</iframe>
							</div>
						</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="linear__icon">
            <i class="fa fa-angle-double-down"></i>
        </div>
    </section>
    <!-- Hero Section End -->

<!-- Content Section1 -->
     <section class="about-preview spad">
        <div class="container">
            <div class="row align-items-center">

                <div class="col-lg-6">
                    <div class="about-preview__text">

                        <span>
                            <?php echo esc_html(
                                get_theme_mod(
                                    'about_preview_subtitle',
                                    'Institute Of Sound'
                                )
                            ); ?>
                        </span>

                        <h2>
                            <?php echo esc_html(
                                get_theme_mod(
                                    'about_preview_title',
                                    'Start Your DJ Journey Today'
                                )
                            ); ?>
                        </h2>

                        <p>
                            <?php echo esc_html(
                                get_theme_mod(
                                    'about_preview_description',
                                    'Learn professional DJ techniques, mixing skills, music theory, and performance confidence from experienced instructors.'
                                )
                            ); ?>
                        </p>

                        <a href="<?php echo esc_url(
                            get_theme_mod(
                                'about_preview_button_url',
                                '#'
                            )
                        ); ?>" class="primary-btn">

                            <?php echo esc_html(
                                get_theme_mod(
                                    'about_preview_button_text',
                                    'Explore Courses'
                                )
                            ); ?>

                        </a>

                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="about-preview__image">
                        <?php
                        $about_image = get_theme_mod('about_preview_image');

                        if (empty($about_image)) {
                            $about_image = get_template_directory_uri() . '/img/about-preview.jpg';
                        }
                        ?>

                        <div class="about-preview__image">
                            <img src="<?php echo esc_url($about_image); ?>" alt="About IOS">
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
<!-- End Content Section1 -->

<!-- Content Section2 -->
    <section class="features spad">
        <div class="container">

            <div class="section-title text-center">
                <span>
                    <?php echo esc_html(
                        get_theme_mod(
                            'features_subtitle',
                            'Why Choose IOS'
                        )
                    ); ?>
                </span>

                <h2>
                    <?php echo esc_html(
                        get_theme_mod(
                            'features_title',
                            'Learn From Industry Professionals'
                        )
                    ); ?>
                </h2>
            </div>

            <div class="row">

                <!-- Feature 1 -->
                <div class="col-lg-4 col-md-6">
                    <div class="feature-item text-center">
                        <i class="fa fa-headphones"></i>

                        <h4><?php echo esc_html(get_theme_mod('feature_1_title', 'Professional Instructors')); ?></h4>

                        <p><?php echo esc_html(get_theme_mod('feature_1_desc', 'Learn from experienced DJs and music professionals.')); ?></p>
                    </div>
                </div>

                <!-- Feature 2 -->
                <div class="col-lg-4 col-md-6">
                    <div class="feature-item text-center">
                        <i class="fa fa-music"></i>

                        <h4><?php echo esc_html(get_theme_mod('feature_2_title', 'Hands-On Training')); ?></h4>

                        <p><?php echo esc_html(get_theme_mod('feature_2_desc', 'Practice with real DJ equipment and software.')); ?></p>
                    </div>
                </div>

                <!-- Feature 3 -->
                <div class="col-lg-4 col-md-6">
                    <div class="feature-item text-center">
                        <i class="fa fa-trophy"></i>

                        <h4><?php echo esc_html(get_theme_mod('feature_3_title', 'Industry Experience')); ?></h4>

                        <p><?php echo esc_html(get_theme_mod('feature_3_desc', 'Prepare for real-world performances and events.')); ?></p>
                    </div>
                </div>

            </div>
        </div>
    </section>
<!-- End Content Section2 -->

<!-- All Homepage Sections -->

<?php get_footer(); ?>