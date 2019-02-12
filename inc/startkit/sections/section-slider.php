<?php
/**
 * Slider section for the homepage.
 */
if ( ! function_exists( 'start_startkit_slider' ) ) :

	function start_startkit_slider() {
		
		$slide_image = get_theme_mod('slide_image',CLEVERFOX_PLUGIN_URL .'inc/startkit/images/slider/slider.jpg');
		$slide_title = get_theme_mod('slide_title','Strengths of Successful Businesses');
		
		$slide_description = get_theme_mod('slide_description','Randomised words which dont look even slightly believable. If you are going to use a passage of Lorem Ipsum, you need to be sure there isnt anembarrassing hidden in the middle of text.');
		$slide_btn_text = get_theme_mod('slide_btn_text','Explore More');
		$slide_btn_link = get_theme_mod('slide_btn_link',esc_url('#'));
		$slider_opacity					= get_theme_mod('slider_opacity'); 
		$hide_show_slider				= get_theme_mod('hide_show_slider','1'); 
		
		if($hide_show_slider == '1') {
		?>
	  <div class="row" id="lite-slite">
            <div class="col-md-12">
                <div class="header-slider">
                    <div class="header-single-slider">
                        <figure>
                            <img src="<?php echo esc_attr( $slide_image ); ?>" alt="">
                            <figcaption>
                                <div class="content" style="background: rgba(35, 48, 73,<?php echo $slider_opacity; ?>);">
                                    <div class="container inner-content text-left">
                                        <h1><?php echo esc_attr( $slide_title ); ?></h1>
                                        <p><?php echo esc_attr( $slide_description ); ?></p>
                                        <a href="<?php echo esc_attr( $slide_btn_link ); ?>" class="boxed-btn"><?php echo esc_attr( $slide_btn_text ); ?><i class="icofont icofont-long-arrow-right"></i></a>
                                    </div>
                                </div>
                            </figcaption>
                        </figure>
                    </div>
                </div>
            </div>
        </div>
		<?php
		}
	}

endif;

if ( function_exists( 'start_startkit_slider' ) ) {
$section_priority = apply_filters( 'startkit_section_priority', 11, 'start_startkit_slider' );
add_action( 'startkit_sections', 'start_startkit_slider', absint( $section_priority ) );

}