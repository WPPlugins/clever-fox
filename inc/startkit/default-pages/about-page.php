<?php
	// Create a about us page 
	 $post = array(
		  'comment_status' => 'closed',
		  'ping_status' =>  'closed' ,
		  'post_author' => 1,
		  'post_date' => date('Y-m-d H:i:s'),
		  'post_name' => 'About',
		  'post_status' => 'publish' ,
		  'post_title' => 'About',
		  'post_type' => 'page',
		  'post_content' => '<section class="about-section">		
					<div class="container">
					<div class="row">
					<div class="col-lg-6 mb-lg-0 mb-4">
                    <div class="section-header text-left">
                        <span class="section-before"></span>
                        <h2>Who we are</h2>
                        <p class="wow fadeInUp" data-wow-delay="0.1s">Publishing packages and web page editors now use Lorem Ipsum as their default model text</p>
                    </div>
                    <div class="section-info">
                        <p>Torem ipsum dolor sit amet, consectetur adipiscing elit. Integer adipiscing erat eget risus sollicitudin pellentesque et non erat. Maecenas nibh dolor, malesuada et bibendum a, sagittis accumsan ipsum. Pellentesque ultrices ultrices sapien, nec tincidunt nunc posuere ut. Lorem ipsum dolor sit amet, consectetur adipiscing elit</p>
                        <br>
                        <p>sollicitudin pellentesque et non erat. Maecenas nibh dolor, malesuada et bibendum a, sagittis accumsan ipsum. Pellentesque ultrices ultrices sapien, nec tincidunt nunc posuere.</p>
                    </div>
                    <a href="#" class="boxed-btn">Contact Us <i class="icofont icofont-long-arrow-right"></i></a>
                </div>
                <div class="col-lg-6">
                    <div class="video-section" style="background:url('. CLEVERFOX_PLUGIN_URL .'inc/startkit/images/about/video-bg.jpg);">
                        <div class="play-icon">
                            <a href="https://www.youtube.com/watch?v=pGbIOC83-So&t=35s" class="playbtn mfp-iframe"><img src="'. CLEVERFOX_PLUGIN_URL .'inc/startkit/images/about/play-icon.png" alt=""></a>
                        </div>
                        <div class="watch-more">
                            <a href="#">Watch more <i class="fa fa-youtube"></i></a>
                        </div>
                    </div>
                </div></div></div></section>'
	);  
	//insert page and save the id
	$newvalue = wp_insert_post( $post, false );
	if ( $newvalue && ! is_wp_error( $newvalue ) ){
		update_post_meta( $newvalue, '_wp_page_template', 'template/template_about.php' );
	}
?>