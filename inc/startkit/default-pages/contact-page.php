<?php
        // Create a Contact us page 
         $post = array(
              'comment_status' => 'closed',
              'ping_status' =>  'closed' ,
              'post_author' => 1,
              'post_date' => date('Y-m-d H:i:s'),
              'post_name' => 'Contact',
              'post_status' => 'publish' ,
              'post_title' => 'Contact',
              'post_type' => 'page',
              'post_content' => '<div class="row">
                <div class="col-lg-5 col-md-12">
                    <div class="contact-us-info">
                        <h3>Contact Us</h3>
                        <ul class="contact-info">
                            <li class="contact-address">
                                <i class="icofont icofont-location-pin"></i>
                                <p>South Windsor, CT Build 06074 sarts</p>
                            </li>
                            <li class="contact-email">
                                <i class="icofont icofont-email"></i>
                                <p>mail@company.com
                                    <br> info@domain.com</p>
                            </li>
                            <li class="contact-phone">
                                <i class="icofont icofont-ui-call"></i>
                                <p>+1-202-555-0104
                                    <br> +5-402-555-0107</p>
                            </li>
                        </ul>
                        <a href="#" class="live-chat boxed-btn">Live Chat</a>
                    </div>
                </div>
                <div class="col-lg-7 col-md-12">
                    <div class="get-in-touch">
                        <h3>Get in Touch</h3>
                        <p>Feel free to contact with us</p>
                        <form action="index.html" method="post">
                            <input type="text" name="your_name" class="form-control" id="name" placeholder="Your name*" required>
                            <input type="email" name="your_mail" class="form-control" id="email" placeholder="Email here*" required>
                            <textarea name="your_message" class="form-control" rows="1" placeholder="Type your message*" required></textarea>
                            <button type="submit" class="boxed-btn"> Submit</button>
                        </form>
                    </div>
                </div>
            </div>'
        );  
        //insert page and save the id
        $newvalue = wp_insert_post( $post, false );
        if ( $newvalue && ! is_wp_error( $newvalue ) ){
            update_post_meta( $newvalue, '_wp_page_template', 'templates/template_contact.php' );
        }
?>