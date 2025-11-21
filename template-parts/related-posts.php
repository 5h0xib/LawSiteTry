<?php 
$archive_year  = get_the_time('Y'); 
$archive_month = get_the_time('m'); 
$archive_day   = get_the_time('d'); 

$related_posts = lawyer_lite_related_posts();
if(get_theme_mod('lawyer_lite_show_related_post',true)==1){ ?>
<?php if ( $related_posts->have_posts() ): ?>
    <div class="related-posts">
        <?php if ( get_theme_mod('lawyer_lite_related_post_title','Related Posts') != '' ) {?>
            <h3 class="mb-3"><?php echo esc_html( get_theme_mod('lawyer_lite_related_post_title',__('Related Posts','lawyer-lite')) ); ?></h3>
        <?php }?>
        <div class="row">
            <?php while ( $related_posts->have_posts() ) : $related_posts->the_post(); ?>
                <div class="col-lg-4 col-md-6 related-content">
                    <div class="related-box mb-3 p-3">
                        <?php if( get_theme_mod( 'lawyer_lite_related_post_date_hide',true) != '') { ?>
                            <div class="metabox mb-3">
                                <span class="entry-date me-2"><i class="<?php echo esc_attr(get_theme_mod('lawyer_lite_related_post_date_icon','fa fa-calendar')); ?>"></i><a href="<?php echo esc_url( get_day_link( $archive_year, $archive_month, $archive_day)); ?>"><?php echo esc_html( get_the_date() ); ?><span class="screen-reader-text"><?php echo esc_html( get_the_date() ); ?></span></a></span>
                            </div>
                        <?php } ?>
                        <?php if( get_theme_mod( 'lawyer_lite_show_featured_image_related_post',true) != '') { ?>
                            <?php if(has_post_thumbnail()) { ?>
                                <div class="box-image mb-3">
                                    <?php the_post_thumbnail(); ?>
                                </div>
                            <?php }?>
                        <?php }?>
                        <h4 class="text-uppercase"><a href="<?php echo esc_url(get_permalink()); ?>"><?php the_title(); ?></a></h4>
                        <div class="entry-content"><p><?php $lawyer_lite_excerpt = get_the_excerpt(); echo esc_html( lawyer_lite_string_limit_words( $lawyer_lite_excerpt, esc_attr(get_theme_mod('lawyer_lite_related_post_excerpt_number','20')))); ?><?php echo esc_html( get_theme_mod('lawyer_lite_post_suffix_option','...') ); ?></p></div>
                        <?php if( get_theme_mod('lawyer_lite_related_button_text','Read More') != ''){ ?>
                            <div class="second-border mt-4">
                                <a href="<?php the_permalink();?>" class="blogbutton-small" title="<?php esc_attr_e( 'Read More', 'lawyer-lite' ); ?>"><?php echo esc_html(get_theme_mod('lawyer_lite_related_button_text','Read More'));?><span class="screen-reader-text"><?php echo esc_html(get_theme_mod('lawyer_lite_related_button_text','Read More'));?></span></a>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
<?php endif; ?>
<?php wp_reset_postdata(); }?>