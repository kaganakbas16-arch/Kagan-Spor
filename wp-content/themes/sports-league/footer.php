<?php
/**
 * The template for displaying the footer.
 * @package Sports League
 */
?>
<?php if( get_theme_mod( 'sports_league_hide_show_scroll',true) != '' || get_theme_mod( 'sports_league_display_scrolltop',true) != '') { ?>
    <?php $sports_league_theme_lay = get_theme_mod( 'sports_league_footer_options','Right');
    if($sports_league_theme_lay == 'Left align'){ ?>
        <a href="#" id="scrollbutton" class="left"><i class="<?php echo esc_attr(get_theme_mod('sports_league_back_to_top_icon','fas fa-long-arrow-alt-up')); ?>"></i><span class="screen-reader-text"><?php esc_html_e( 'Back to Top', 'sports-league' ); ?></span></a>
    <?php }else if($sports_league_theme_lay == 'Center align'){ ?>
        <a href="#" id="scrollbutton" class="center"><i class="<?php echo esc_attr(get_theme_mod('sports_league_back_to_top_icon','fas fa-long-arrow-alt-up')); ?>"></i><span class="screen-reader-text"><?php esc_html_e( 'Back to Top', 'sports-league' ); ?></span></a>
    <?php }else{ ?>
        <a href="#" id="scrollbutton"><i class="<?php echo esc_attr(get_theme_mod('sports_league_back_to_top_icon','fas fa-long-arrow-alt-up')); ?>"></i><span class="screen-reader-text"><?php esc_html_e( 'Back to Top', 'sports-league' ); ?></span></a>
    <?php }?>
<?php }?>
<footer role="contentinfo">
    <?php if (get_theme_mod('sports_league_show_hide_footer', true)){ ?>

    <?php //Set widget areas classes based on user choice
        $sports_league_widget_areas = get_theme_mod('sports_league_footer_widget_areas', '4');
        if ($sports_league_widget_areas == '3') {
            $sports_league_cols = 'col-lg-4 col-md-6 col-sm-12';
        } elseif ($sports_league_widget_areas == '4') {
            $sports_league_cols = 'col-lg-3 col-md-6 col-sm-12';
        } elseif ($sports_league_widget_areas == '2') {
            $sports_league_cols = 'col-md-6 col-sm-12';
        } else {
            $sports_league_cols = 'col-md-12 col-sm-12';
        }
    ?>
    
    <aside id="sidebar-footer" class="footer-wp" role="complementary">
        <div class="container">
            <div class="row">

                <div class="<?php echo esc_attr($sports_league_cols); ?> footer-block wow zoomIn">
                    <?php if (is_active_sidebar('footer-1')) : ?>
                        <?php dynamic_sidebar('footer-1'); ?>
                    <?php else : ?>
                        <aside id="search" class="widget pb-3" role="complementary" aria-label="<?php esc_attr_e('footer1', 'sports-league'); ?>">
                            <h3 class="widget-title"><?php esc_html_e( 'Arama', 'sports-league' ); ?></h3>
                            <?php get_search_form(); ?>
                        </aside>
                    <?php endif; ?>
                </div>

                <div class="<?php echo esc_attr($sports_league_cols); ?> footer-block wow zoomIn">
                    <?php if (is_active_sidebar('footer-2')) : ?>
                        <?php dynamic_sidebar('footer-2'); ?>
                    <?php else : ?>
                        <aside id="archives" class="widget pb-3" role="complementary" aria-label="<?php esc_attr_e('footer2', 'sports-league'); ?>">
                            <h3 class="widget-title"><?php esc_html_e( 'Arşiv', 'sports-league' ); ?></h3>
                            <ul>
                                <?php wp_get_archives( array( 'type' => 'monthly' ) ); ?>
                            </ul>
                        </aside>
                    <?php endif; ?>
                </div>

                <div class="<?php echo esc_attr($sports_league_cols); ?> footer-block wow zoomIn">
                    <?php if (is_active_sidebar('footer-3')) : ?>
                        <?php dynamic_sidebar('footer-3'); ?>
                    <?php else : ?>
                        <aside id="meta" class="widget pb-3" role="complementary" aria-label="<?php esc_attr_e('footer3', 'sports-league'); ?>">
                            <h3 class="widget-title"><?php esc_html_e( 'Site Bilgisi', 'sports-league' ); ?></h3>
                            <ul>
                                <?php wp_register(); ?>
                                <li><?php wp_loginout(); ?></li>
                                <?php wp_meta(); ?>
                            </ul>
                        </aside>
                    <?php endif; ?>
                </div>

                <div class="<?php echo esc_attr($sports_league_cols); ?> footer-block wow zoomIn">
                    <?php if (is_active_sidebar('footer-4')) : ?>
                        <?php dynamic_sidebar('footer-4'); ?>
                    <?php else : ?>
                        <aside id="categories" class="widget pb-3" role="complementary" aria-label="<?php esc_attr_e('footer4', 'sports-league'); ?>">
                            <h3 class="widget-title"><?php esc_html_e( 'Kategoriler', 'sports-league' ); ?></h3>
                            <ul>
                                <?php wp_list_categories('title_li=');  ?>
                            </ul>
                        </aside>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </aside>

    <?php }?>
    <?php
    $sticky_class = get_theme_mod('sports_league_copyright_sticky', false)
        ? ' copyright-sticky'
        : ' close-sticky'; ?>
    <div class="footer<?php echo esc_attr( $sticky_class ); ?>">
    <?php if( get_theme_mod( 'sports_league_copyright_hide',true) != '') { ?>
        <div class="copyright-wrapper py-3 px-0">
            <div class="copyright  container">
                <p><?php sports_league_credit(); ?><?php echo esc_html(get_theme_mod('sports_league_footer_copy',__(' By Buywptemplate','sports-league'))); ?></p>
                <?php if (get_theme_mod('sports_league_show_footer_icons', false)){ ?>  
                   <div class="socialicons mt-2">
                        <?php if(get_theme_mod('sports_league_footer_facebook_url') != ''){ ?>
                            <a target="_blank" href="<?php echo esc_url(get_theme_mod('sports_league_footer_facebook_url')); ?>"><i class="<?php echo esc_attr(get_theme_mod('sports_league_footer_facebook_icon','fab fa-facebook-f')); ?>"></i><span class="screen-reader-text"><?php esc_html__('Facebook', 'sports-league'); ?></span></a>
                        <?php }?>
                        <?php if(get_theme_mod('sports_league_footer_twitter_url') != ''){ ?>
                            <a target="_blank" href="<?php echo esc_url(get_theme_mod('sports_league_footer_twitter_url')); ?>"><i class="<?php echo esc_attr(get_theme_mod('sports_league_footer_twitter_icon','fab fa-twitter')); ?>"></i><span class="screen-reader-text"><?php esc_html__('Twitter', 'sports-league'); ?></span></a>
                        <?php }?>
                        <?php if(get_theme_mod('sports_league_footer_instagram_url') != ''){ ?>
                            <a target="_blank" href="<?php echo esc_url(get_theme_mod('sports_league_footer_instagram_url')); ?>"><i class="<?php echo esc_attr(get_theme_mod('sports_league_footer_instagram_icon','fab fa-instagram')); ?>"></i><span class="screen-reader-text"><?php esc_html__('Instagram', 'sports-league'); ?></span></a>
                        <?php }?>
                        <?php if(get_theme_mod('sports_league_footer_pinterest_url') != ''){ ?>
                            <a target="_blank" href="<?php echo esc_url(get_theme_mod('sports_league_footer_pinterest_url')); ?>"><i class="<?php echo esc_attr(get_theme_mod('sports_league_footer_pinterest_icon','fab fa-pinterest-p')); ?>"></i><span class="screen-reader-text"><?php esc_html__('Pinterest', 'sports-league'); ?></span></a>
                        <?php }?>
                   </div>
                <?php }?>   
            </div>
            <div class="clear"></div>
        </div>
    <?php }?>
</footer>
<?php if(get_theme_mod('sports_league_progress_bar', false )== true): ?>
    <div id="sports_league_elemento_progress_bar" class="top"></div>
<?php endif; ?>  
<?php wp_footer(); ?>

</body>
</html>
