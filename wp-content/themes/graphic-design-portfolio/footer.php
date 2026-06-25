<?php
/**
 * The template for displaying the footer.
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package graphic_design_portfolio
 */
$graphic_design_portfolio_scroll_top  = get_theme_mod( 'graphic_design_portfolio_scroll_to_top', true );
$graphic_design_portfolio_footer_background = get_theme_mod('graphic_design_portfolio_footer_background_image');
$graphic_design_portfolio_footer_background_url = '';
if(!empty($graphic_design_portfolio_footer_background)){
    $graphic_design_portfolio_footer_background = absint($graphic_design_portfolio_footer_background);
    $graphic_design_portfolio_footer_background_url = wp_get_attachment_url($graphic_design_portfolio_footer_background);
}

$graphic_design_portfolio_footer_background_color = get_theme_mod('graphic_design_portfolio_footer_background_color', 'var(--primary-color)'); // New line

$graphic_design_portfolio_footer_background_style = '';
if (!empty($graphic_design_portfolio_footer_background_url)) {
    $graphic_design_portfolio_footer_background_style = ' style="background-image: url(\'' . esc_url($graphic_design_portfolio_footer_background_url) . '\'); background-repeat: no-repeat; background-size: cover;"';
} else {
    $graphic_design_portfolio_footer_background_style = ' style="background-color: ' . esc_attr($graphic_design_portfolio_footer_background_color) . ';"'; // Updated line
}
?>

</div>
</div>
</div>
</div>

<footer class="site-footer" <?php echo $graphic_design_portfolio_footer_background_style; ?>>

    <?php 
    $graphic_design_portfolio_active_areas = absint(get_theme_mod('graphic_design_portfolio_footer_widget_areas', 4));

    if (
        is_active_sidebar('footer-1') ||
        is_active_sidebar('footer-2') ||
        is_active_sidebar('footer-3') ||
        is_active_sidebar('footer-4')
    ) : 
    ?>

    <div class="footer-t">
        <div class="container">
            <div class="row wow bounceInUp center delay-1000" data-wow-duration="2s">

            <?php
            $graphic_design_portfolio_col = 12 / $graphic_design_portfolio_active_areas;

            for ($graphic_design_portfolio_i = 1; $graphic_design_portfolio_i <= $graphic_design_portfolio_active_areas; $graphic_design_portfolio_i++) {

                if (is_active_sidebar('footer-' . $graphic_design_portfolio_i)) {
            ?>

            <div class="col-xl-<?php echo esc_attr($graphic_design_portfolio_col); ?> col-lg-<?php echo esc_attr($graphic_design_portfolio_col); ?> col-md-6 col-sm-6">
                <?php dynamic_sidebar('footer-' . $graphic_design_portfolio_i); ?>
            </div>

            <?php } } ?>

            </div>
        </div>
    </div>

    <?php else : ?>

    <!-- Default Footer Widgets -->

    <div class="footer-t">
        <div class="container">
            <div class="row wow bounceInUp center delay-1000" data-wow-duration="2s">

            <?php $graphic_design_portfolio_col = 12 / $graphic_design_portfolio_active_areas; ?>

            <!-- Archive -->
            <aside class="widget widget_archive col-xl-<?php echo esc_attr($graphic_design_portfolio_col); ?> col-lg-<?php echo esc_attr($graphic_design_portfolio_col); ?> col-md-6 col-sm-6">
                <h2 class="widget-title"><?php esc_html_e('Archive List', 'graphic-design-portfolio'); ?></h2>
                <ul>
                    <?php wp_get_archives('type=monthly'); ?>
                </ul>
            </aside>

            <!-- Recent Posts -->
            <aside class="widget widget_recent_entries col-xl-<?php echo esc_attr($graphic_design_portfolio_col); ?> col-lg-<?php echo esc_attr($graphic_design_portfolio_col); ?> col-md-6 col-sm-6">
                <h2 class="widget-title"><?php esc_html_e('Recent Posts', 'graphic-design-portfolio'); ?></h2>
                <ul>
                    <?php
                    $recent_posts = new WP_Query(array(
                        'post_type' => 'post',
                        'posts_per_page' => 5
                    ));

                    while ($recent_posts->have_posts()) : $recent_posts->the_post();
                    ?>
                        <li><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li>
                    <?php endwhile; wp_reset_postdata(); ?>
                </ul>
            </aside>

            <!-- Categories -->
            <aside class="widget widget_categories col-xl-<?php echo esc_attr($graphic_design_portfolio_col); ?> col-lg-<?php echo esc_attr($graphic_design_portfolio_col); ?> col-md-6 col-sm-6">
                <h2 class="widget-title"><?php esc_html_e('Categories', 'graphic-design-portfolio'); ?></h2>
                <ul>
                    <?php wp_list_categories(array('title_li' => '')); ?>
                </ul>
            </aside>

            <!-- Tags -->
            <aside class="widget widget_tag_cloud col-xl-<?php echo esc_attr($graphic_design_portfolio_col); ?> col-lg-<?php echo esc_attr($graphic_design_portfolio_col); ?> col-md-6 col-sm-6">
                <h2 class="widget-title"><?php esc_html_e('Tags', 'graphic-design-portfolio'); ?></h2>
                <div class="tagcloud">
                    <?php wp_tag_cloud(); ?>
                </div>
            </aside>

            </div>
        </div>
    </div>

    <?php endif; ?>


    <?php do_action('graphic_design_portfolio_footer'); ?>

    <?php if ( get_theme_mod('graphic_design_portfolio_enable_footer_icon_section', true) ) : ?>
        <div class="footer-social-icons text-center">
            <div class="container">
                <?php if ( get_theme_mod('graphic_design_portfolio_footer_facebook_link', 'https://www.facebook.com/') != '' ) { ?>
                    <a target="_blank" href="<?php echo esc_url(get_theme_mod('graphic_design_portfolio_footer_facebook_link', 'https://www.facebook.com/')); ?>">
                        <i class="<?php echo esc_attr(get_theme_mod('graphic_design_portfolio_facebook_icon', 'fa-brands fa-facebook')); ?>"></i>
                        <span class="screen-reader-text"><?php esc_html_e('Facebook', 'graphic-design-portfolio'); ?></span>
                    </a>
                <?php } ?>
                <?php if ( get_theme_mod('graphic_design_portfolio_footer_twitter_link', 'https://twitter.com/') != '' ) { ?>
                    <a target="_blank" href="<?php echo esc_url(get_theme_mod('graphic_design_portfolio_footer_twitter_link', 'https://x.com/')); ?>">
                        <i class="<?php echo esc_attr(get_theme_mod('graphic_design_portfolio_twitter_icon', 'fa-brands fa-twitter')); ?>"></i>
                        <span class="screen-reader-text"><?php esc_html_e('Twitter', 'graphic-design-portfolio'); ?></span>
                    </a>
                <?php } ?>
                <?php if ( get_theme_mod('graphic_design_portfolio_footer_instagram_link', 'https://www.instagram.com/') != '' ) { ?>
                    <a target="_blank" href="<?php echo esc_url(get_theme_mod('graphic_design_portfolio_footer_instagram_link', 'https://www.instagram.com/')); ?>">
                        <i class="<?php echo esc_attr(get_theme_mod('graphic_design_portfolio_instagram_icon', 'fa-brands fa-instagram')); ?>"></i>
                        <span class="screen-reader-text"><?php esc_html_e('Instagram', 'graphic-design-portfolio'); ?></span>
                    </a>
                <?php } ?>
                <?php if ( get_theme_mod('graphic_design_portfolio_footer_linkedin_link', 'https://in.linkedin.com/') != '' ) { ?>
                    <a target="_blank" href="<?php echo esc_url(get_theme_mod('graphic_design_portfolio_footer_linkedin_link', 'https://in.linkedin.com/')); ?>">
                        <i class="<?php echo esc_attr(get_theme_mod('graphic_design_portfolio_linkedin_icon', 'fa-brands fa-linkedin')); ?>"></i>
                        <span class="screen-reader-text"><?php esc_html_e('Linkedin', 'graphic-design-portfolio'); ?></span>
                    </a>
                <?php } ?>
                <?php if ( get_theme_mod('graphic_design_portfolio_footer_youtube_link', 'https://www.youtube.com/') != '' ) { ?>
                    <a target="_blank" href="<?php echo esc_url(get_theme_mod('graphic_design_portfolio_footer_youtube_link', 'https://www.youtube.com/')); ?>">
                        <i class="<?php echo esc_attr(get_theme_mod('graphic_design_portfolio_youtube_icon', 'fa-brands fa-youtube')); ?>"></i>
                        <span class="screen-reader-text"><?php esc_html_e('Youtube', 'graphic-design-portfolio'); ?></span>
                    </a>
                <?php } ?>
            </div>
        </div>
    <?php endif; ?>

    <?php if (get_theme_mod('graphic_design_portfolio_scroll_top', true)) : ?>

    <a id="button">
        <i class="<?php echo esc_attr(get_theme_mod('graphic_design_portfolio_scroll_icon', 'fas fa-arrow-up')); ?>"></i>
    </a>

    <?php endif; ?>

</footer>
</div>
</div>

<?php wp_footer(); ?>

</body>
</html>