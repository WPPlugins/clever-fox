<?php
        // Create a service page
         $post = array(
              'comment_status' => 'closed',
              'ping_status' =>  'closed' ,
              'post_author' => 1,
              'post_date' => date('Y-m-d H:i:s'),
              'post_name' => 'Service',
              'post_status' => 'publish' ,
              'post_title' => 'Service',
              'post_type' => 'page',
              'post_content' => '<div class="row"><div class="col-lg-3 col-md-4 col-sm-6 col-12 text-center mb-5">
			  <div class="servicepage-item">
                        <div class="service-icon">
                            <i class="icofont icofont-circuit"></i>
                        </div>
                        <h4>UI/UX Design</h4>
                        <p>There are many variaton passages of Lorem Ipsum available.</p>
                        <a href="#" class="learn-more">Learn More <i class="icofont icofont-long-arrow-right"></i></a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6 col-12 text-center mb-5">
                    <div class="servicepage-item">
                        <div class="service-icon">
                            <i class="icofont icofont-canoe"></i>
                        </div>
                        <h4>Web Development</h4>
                        <p>There are many variaton passages of Lorem Ipsum available.</p>
                        <a href="#" class="learn-more">Learn More <i class="icofont icofont-long-arrow-right"></i></a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6 col-12 text-center mb-5">
                    <div class="servicepage-item">
                        <div class="service-icon">
                            <i class="icofont icofont-butterfly-alt"></i>
                        </div>
                        <h4>Investent Solution</h4>
                        <p>There are many variaton passages of Lorem Ipsum available.</p>
                        <a href="#" class="learn-more">Learn More <i class="icofont icofont-long-arrow-right"></i></a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6 col-12 text-center mb-5">
                    <div class="servicepage-item">
                        <div class="service-icon">
                            <i class="icofont icofont-unity-hand"></i>
                        </div>
                        <h4>Marketing</h4>
                        <p>There are many variaton passages of Lorem Ipsum available.</p>
                        <a href="#" class="learn-more">Learn More <i class="icofont icofont-long-arrow-right"></i></a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6 col-12 text-center mb-5 mb-lg-0">
                    <div class="servicepage-item">
                        <div class="service-icon">
                            <img src="'. CLEVERFOX_PLUGIN_URL .'inc/startkit/images/service/serviceicon01.png" alt="">
                        </div>
                        <h4>UI/UX Design</h4>
                        <p>There are many variaton passages of Lorem Ipsum available.</p>
                        <a href="#" class="learn-more">Learn More <i class="icofont icofont-long-arrow-right"></i></a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6 col-12 text-center mb-5 mb-lg-0">
                    <div class="servicepage-item">
                        <div class="service-icon">
                            <img src="'. CLEVERFOX_PLUGIN_URL .'inc/startkit/images/service/serviceicon02.png" alt="">
                        </div>
                        <h4>Web Development</h4>
                        <p>There are many variaton passages of Lorem Ipsum available.</p>
                        <a href="#" class="learn-more">Learn More <i class="icofont icofont-long-arrow-right"></i></a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6 col-12 text-center mb-5 mb-lg-0">
                    <div class="servicepage-item">
                        <div class="service-icon">
                            <img src="'. CLEVERFOX_PLUGIN_URL .'inc/startkit/images/service/serviceicon03.png" alt="">
                        </div>
                        <h4>Investent Solution</h4>
                        <p>There are many variaton passages of Lorem Ipsum available.</p>
                        <a href="#" class="learn-more">Learn More <i class="icofont icofont-long-arrow-right"></i></a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6 col-12 text-center mb-5 mb-lg-0">
                    <div class="servicepage-item">
                        <div class="service-icon">
                            <img src="'. CLEVERFOX_PLUGIN_URL .'inc/startkit/images/service/serviceicon04.png" alt="">
                        </div>
                        <h4>Marketing</h4>
                        <p>There are many variaton passages of Lorem Ipsum available.</p>
                        <a href="#" class="learn-more">Learn More <i class="icofont icofont-long-arrow-right"></i></a>
                    </div>
                </div></div>'
        );  
        //insert page and save the id
        $newvalue = wp_insert_post( $post, false );
        if ( $newvalue && ! is_wp_error( $newvalue ) ){
            update_post_meta( $newvalue, '_wp_page_template', 'templates/template_service2.php' );
        }
?>