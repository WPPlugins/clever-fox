<?php
function startkit_own_theme_colors() {
	$theme_color_enable= get_theme_mod('theme_color_enable','off');
	if( $theme_color_enable == 'on' ):
	
		$primary_color = get_theme_mod('primary_color','#f24259');
		$secondary_color = get_theme_mod('secondary_color','#233049');
	?>
<style type="text/css">
/*=========================================
    Primary Color
=========================================*/

.preloader {
    background: <?php echo $primary_color; ?>;
}

/* 00. Theme Reset Css */
.section-header h2 {
    color: <?php echo $primary_color; ?>;
}

.section-header h2:after {
    background: <?php echo $primary_color; ?>;    
}

.boxed-btn {
    background: <?php echo $primary_color; ?>;    
}

.boxed-btn:hover {
    color: <?php echo $primary_color; ?>;    
}

/* 02. Header Top */
#header-top {
    background: <?php echo $primary_color; ?>;    
}

/* 03. Custom Navigation */
.main-menu ul li.active a,
.main-menu ul li a:hover {
    color: <?php echo $primary_color; ?> !important;
}

.main-menu ul li ul li:hover:before {
    color: <?php echo $primary_color; ?>;
}

.main-menu ul li.active ul li a:hover { 
    color: <?php echo $primary_color; ?> !important;
}

.main-menu ul li a:after,
.main-menu ul li a:before {
    border-color: <?php echo $primary_color; ?> !important;
}


.mean-container a.meanmenu-reveal {
    border-color: <?php echo $primary_color; ?>;
    color: <?php echo $primary_color; ?>;
}

.mean-container a.meanmenu-reveal span {
    background-color: <?php echo $primary_color; ?>;
}

.mean-container .mean-nav {
    background: <?php echo $primary_color; ?>;    
}

.search-button a {
    color: <?php echo $primary_color; ?>;
}

a.book-now {
    border-color; <?php echo $primary_color; ?>;
    color: <?php echo $primary_color; ?>;    
}

a.book-now:hover {
    background: <?php echo $primary_color; ?>;
}

.search-button a.nav-link {
    color: <?php echo $primary_color; ?>;
}

#search {
    background: <?php echo $primary_color; ?>;    
}

.badge {
    background: <?php echo $primary_color; ?>;    
}

.cart-icon i {
    color: <?php echo $primary_color; ?>;
}

ul.cart-list>li>p>a {
    color: <?php echo $primary_color; ?>;
}

ul.cart-list>li.total>.btn-cart {
    border-color: <?php echo $primary_color; ?>;
    background: <?php echo $primary_color; ?>;
}

ul.cart-list>li.total>.btn-cart:hover {
    color: <?php echo $primary_color; ?>;
}

/* Header slider */
.header-slider .owl-next,
.header-slider .owl-prev {
    color: <?php echo $primary_color; ?>;    
}

/* 05. Features */

.features-list-item .icon i {
    color: <?php echo $primary_color; ?>;
}

.view-more {
    color: <?php echo $primary_color; ?>;
}

/* 06. Portfolio */
.sorting-btn {
    border-bottom-color: <?php echo $primary_color; ?> !important;
}

.sorting-btn li a.active {
    color: <?php echo $primary_color; ?>;
}

.portfolio-masonary figure:hover figcaption  {
    background: <?php echo $primary_color; ?>;
}

/* 07. Features */
.features-item:before {    
    background: <?php echo $primary_color; ?>;
}

.features-item:hover i {
    color: <?php echo $primary_color; ?>;
}

/* 08. Services */
.service-icon i {
    color: <?php echo $primary_color; ?>;
}

.services-item .service-icon:after {
    background: <?php echo $primary_color; ?>;    
}

.services-item:hover h4 {
    color: <?php echo $primary_color; ?>;
}

/* 10. Fun Fact*/
#fun-fact i {
    color: <?php echo $primary_color; ?>;
}

.member-social li a {
    color: <?php echo $primary_color; ?>;
}

.member-title:after {
    background: <?php echo $primary_color; ?>;    
}

.member-title:before {
    border-bottom-color: <?php echo $primary_color; ?> !important;
}

.team-member:hover .member-title h4 {
    color: <?php echo $primary_color; ?>;
}

.inner-bio  {
    background-color: <?php echo $primary_color; ?>;
}

/* Testimonial */
#testimonial .owl-dot.active {
    background: <?php echo $primary_color; ?> !important;
}

.single-testimonial h4 {
    color: <?php echo $primary_color; ?>;
}

.single-testimonial h4:after {
    background: <?php echo $primary_color; ?>;    
}


/* Pricing */
#pricing .features li i {
    color: <?php echo $primary_color; ?>;
}

/* Recent Blog */
#recent-blog .post-thumbnail:after {
    background: <?php echo $primary_color; ?>;    
}

#recent-blog .blog-post:hover .read-more-link,
.blog-post:hover .post-content .post-title a {
    color: <?php echo $primary_color; ?>;
}

/* Contact Us*/
.contact-us-info h3:after {
    background: <?php echo $primary_color; ?>;    
}

.live-chat.boxed-btn:hover {
    background: <?php echo $primary_color; ?>;
    border-color: <?php echo $primary_color; ?>;
}

.get-in-touch h3 {
    color: <?php echo $primary_color; ?>;
}

.get-in-touch input,
.get-in-touch textarea {
    border-color: <?php echo $primary_color; ?>;
}

.get-in-touch .form-control:focus {
    border-bottom-color: <?php echo $primary_color; ?> !important;
}

#footer-copyright {
    background: <?php echo $primary_color; ?>;
}

.scrollup {
    background-color: <?php echo $primary_color; ?>;
    border-color: <?php echo $primary_color; ?>;

}

.scrollup:hover {
    color: <?php echo $primary_color; ?>;
    border-color: <?php echo $primary_color; ?>;
}

/*------------------------
    About US page 
 -------------------------*/
.breadcrumb-nav li a {
    color: <?php echo $primary_color; ?>;
}

#about-us .section-header:before {
    background: <?php echo $primary_color; ?>;
}

.progress-bar {
    background: <?php echo $primary_color; ?>;
}

a.view-details:hover {
    color: <?php echo $primary_color; ?>;
}


/*------------------------
    Service page 
-------------------------*/
.servicepage-item .service-icon i {
    color: <?php echo $primary_color; ?>;
}

.servicepage-item a {
    color: <?php echo $primary_color; ?>;
}

/*------------------------
    Portfolio
-------------------------*/

.portfolio-item:hover .content h4,
.portfolio-item:hover .content a {
    color: <?php echo $primary_color; ?>;
}

.portfolio-item:hover figcaption {
    background: <?php echo $primary_color; ?>;
}

.pagination li.page-item.more-page a.page-link,
.pagination li.page-item.active a.page-link,
.pagination a.page-link:hover {
    background: <?php echo $primary_color; ?>;
}

.single-exclusive:hover h5,
.single-exclusive:hover i {
    color: <?php echo $primary_color; ?>;
}

#exclusive .owl-dot.active {
    background: <?php echo $primary_color; ?>;
}

/* Gallery */
.gallery-popup:hover {
    color: <?php echo $primary_color; ?>;
}

.load-btn {    
    background: <?php echo $primary_color; ?>;
}

/*------------------------
    Blog
-------------------------*/
.blog-post:hover h4.post-title a {
    color: <?php echo $primary_color; ?> !important;
}

.post-content .continue-reading:hover {
    color: <?php echo $primary_color; ?> !important;
}

#blog-content ul.meta-info li:hover i,
#blog-content ul.meta-info li a:hover {
    color: <?php echo $primary_color; ?>;
}

.blog-post .post-thumb {
    background: <?php echo $primary_color; ?>;    
}

.post-new-comment input,
.post-new-comment textarea {
    border-color: <?php echo $primary_color; ?>;
}

.single-blog-area ul.share-icon li a:hover {
    color: <?php echo $primary_color; ?>;
}
em, cite, q {
    color: <?php echo $primary_color; ?>;
}
a {
    color: <?php echo $primary_color; ?>;
}
input[type="text"], input[type="email"], input[type="url"], input[type="password"], input[type="search"], input[type="number"], input[type="tel"], input[type="range"], input[type="date"], input[type="month"], input[type="week"], input[type="time"], input[type="datetime"], input[type="datetime-local"], input[type="color"] {
    border: 1px solid <?php echo $primary_color; ?>;
}
/*------------------------
    Contact US
-------------------------*/
.office .icon {
    color: <?php echo $primary_color; ?>;
}

ul.contact-social li a {
    color: <?php echo $primary_color; ?>;
}

/* Widget Color */

.widget_about a:hover {
    color: <?php echo $primary_color; ?>;
}

.widget_pages ul li a:hover {
    color: <?php echo $primary_color; ?>;
}

.sidebar .widget_search input[type=button],
.sidebar .widget_search input[type=submit] {
    background: <?php echo $primary_color; ?>;
}

.sidebar .widget_recent_entries ul li a:hover,
.sidebar .widget_recent_comments ul li a:hover,
.sidebar .widget_archive ul li a:hover,
.sidebar .widget_categories ul li a:hover,
.sidebar .widget_meta ul li a:hover {
	color: <?php echo $primary_color; ?>;
}

.footer-sidebar .widget_search input[type=button],
.footer-sidebar .widget_search input[type=submit],
.footer-sidebar .widget_search input[type=submit]:hover {
    background: <?php echo $primary_color; ?>;
}
.footer-sidebar .widget_recent_entries ul li a:hover,
.footer-sidebar .widget_recent_comments ul li a:hover,
.footer-sidebar .widget_archive ul li a:hover,
.footer-sidebar .widget_categories ul li a:hover,
.footer-sidebar .widget_meta ul li a:hover {
	color: <?php echo $primary_color; ?>;
}
.recent-post h6:hover {
    color: <?php echo $primary_color; ?>;
}

ul.recent-meta-info li a:hover {
    color: <?php echo $primary_color; ?>;
}

.days li .active {
    color: <?php echo $primary_color; ?>;
    border-color: <?php echo $primary_color; ?>;
}

.widget-newsletter .subscribe {
    color: <?php echo $primary_color; ?>;
    border-color: <?php echo $primary_color; ?>;
}

.widget-newsletter .subscribe:hover {
    background: <?php echo $primary_color; ?>;
}


ul.widget-social li a:hover {
    color: <?php echo $primary_color; ?>;
}

ul.tags li a:hover {    
    background: <?php echo $primary_color; ?>;
}
table th {
    background: <?php echo $primary_color; ?>;
}
blockquote {
    border-left: 5px solid <?php echo $primary_color; ?>!important;
}
button, input[type="button"], input[type="reset"], input[type="submit"] {
    background: <?php echo $primary_color; ?>!important;
}
.sidebar .widget table tbody a {
    color: <?php echo $primary_color; ?>;
    border-color: <?php echo $primary_color; ?>;
}
.widget_tag_cloud a:hover {
    background: <?php echo $primary_color; ?>!important;
}
.footer-sidebar .widget table tbody a { 
	color: <?php echo $primary_color; ?>;
    border-color: <?php echo $primary_color; ?>;
}
.widget_about a:hover {
    color: <?php echo $primary_color; ?>;
}
textarea {
	border: 1px solid <?php echo $primary_color; ?>;
}
input[type="text"], input[type="email"], input[type="url"], input[type="password"], input[type="search"], input[type="number"], input[type="tel"], input[type="range"], input[type="date"], input[type="month"], input[type="week"], input[type="time"], input[type="datetime"], input[type="datetime-local"], input[type="color"] {
    border: 1px solid <?php echo $primary_color; ?>;
}
.blog-author-social a {
    color: <?php echo $primary_color; ?>;
}
.paginations a:hover, .paginations a:focus, .paginations a.active, span.page-numbers.current {
	background: <?php echo $primary_color; ?>;
}
a.page-numbers {
    color: <?php echo $primary_color; ?>;
}

.textwidget a:hover {
    color: <?php echo $primary_color; ?>;
}
/*=========================================
    Secondary Color
=========================================*/
/* Theme Reset css */
p {
    color: <?php echo $secondary_color; ?>;
}

.section-header p {
    color: <?php echo $secondary_color; ?>;
}

/* Main Menu*/
.mean-container .mean-nav ul li a.mean-expand:hover {
    background: <?php echo $secondary_color; ?>;
}

ul.cart-list>li.total {
    background-color: <?php echo $secondary_color; ?>;
}

/* Sections */
.call-out:after,
#fun-fact:after,
#subscribe:after,
#pricing .features:after,
.video-section:after,
.skill-item:after  {
    background: <?php echo $secondary_color; ?>;    
}


/* Features list*/
.features-list-item h4 {
    color: <?php echo $secondary_color; ?>;
}

.view-more:hover {
    color: <?php echo $secondary_color; ?>;
}

.sorting-btn li a {
    color: <?php echo $secondary_color; ?>;
}

.services-item {    
    color:<?php echo $secondary_color; ?>;
}

.member-title {
    color: <?php echo $secondary_color; ?>;
}

#testimonial .owl-dot {
    background:<?php echo $secondary_color; ?>;    
}

.single-testimonial {
    background: <?php echo $secondary_color; ?>;
}

#pricing .prcing-head {
    background: <?php echo $secondary_color; ?>;
}

#pricing .price {
    color: <?php echo $secondary_color; ?>;    
}

#recent-blog .read-more-link {
    color: <?php echo $secondary_color; ?>; 
}

.contact-us-info {
    background: <?php echo $secondary_color; ?>;    
}

/* Service Page */
.servicepage-item h4 {
    color: <?php echo $secondary_color; ?>;
}

.servicepage-item p {
    color: <?php echo $secondary_color; ?>;
}

.servicepage-item a:hover {
    color: <?php echo $secondary_color; ?>;
}

/* Portfolio */
.portfolio-page .content h4 {
    color: <?php echo $secondary_color; ?>;
}

.portfolio-page .content a {
    color: <?php echo $secondary_color; ?>;
}

.pagination a.page-link {
    background: <?php echo $secondary_color; ?>;
}

.exclusive-content h5 {
    color: <?php echo $secondary_color; ?>;
}

.exclusive-content i {
    color: <?php echo $secondary_color; ?>;
}

#exclusive .owl-dot {
    background: <?php echo $secondary_color; ?>;
}

.gallery-item figure:hover figcaption {
    background:<?php echo $secondary_color; ?>;
}

#blog-content .post-title a {
    color: <?php echo $secondary_color; ?>;
}

#blog-content ul.meta-info li {
    color: <?php echo $secondary_color; ?>;
}

#blog-content ul.meta-info li a {
    color: <?php echo $secondary_color; ?>;
}

.post-content .content {
    color: <?php echo $secondary_color; ?>;
}

#blog-content .post-content .continue-reading {
    color: <?php echo $secondary_color; ?>;
}

.single-blog-area .post-title {
    color: <?php echo $secondary_color; ?>;
}

.single-blog-area ul.share-icon li a {
    color:<?php echo $secondary_color; ?>;
}

.post-comment-area .comment-author a {
    color: <?php echo $secondary_color; ?>;
}

.office h4 {
    color:<?php echo $secondary_color; ?>;
}

.office ul li {
    color: <?php echo $secondary_color; ?>;
}

#wrapper-404 .inner-content h1 {
    color: <?php echo $secondary_color; ?>;
}

#wrapper-404 .inner-content p {
    color: <?php echo $secondary_color; ?>;
}

/*Widget CSS */

#footer-widgets,
.widget-search input[type=button]:hover,
form.search-form .search-submit:hover {
    background: <?php echo $secondary_color; ?>;
}


.widget_search .search-form,
.search-form input[type="search"]::-webkit-input-placeholder,
.sidebar .widget-title,
.widget_categories ul li a,
.recent-post h6,
ul.recent-meta-info li,
ul.recent-meta-info li a,
ul.tags li a,
.widget-calender .widget-title .plus a,
.weekdays li,
.days li.disable,
.days li {
    color: <?php echo $secondary_color; ?>;

}

.get-in-touch input::-webkit-input-placeholder,
.get-in-touch textarea::-webkit-input-placeholder {
  color: <?php echo $secondary_color; ?>;    
}
button, input[type="button"]:hover, input[type="reset"]:hover, input[type="submit"]:hover {
    background: <?php echo $secondary_color; ?>!important;
}
.sidebar .widget table caption { 
    color: <?php echo $secondary_color; ?>; 
}
.sidebar .widget table td, .widget table th { 
	color: <?php echo $secondary_color; ?>;
}
.sidebar .widget_archive ul li a {
	color: <?php echo $secondary_color; ?>;
}
.sidebar .widget-title {
	color: <?php echo $secondary_color; ?>;
}
.sidebar .widget_meta ul li a {
	color: <?php echo $secondary_color; ?>;
}
.sidebar .widget_recent_entries ul li a {
	color: <?php echo $secondary_color; ?>; 
}
.sidebar .widget_recent_comments ul li a {
	color: <?php echo $secondary_color; ?>; 
}
.widget_categories ul li a {
	color: <?php echo $secondary_color; ?>; 
}
.widget_tag_cloud a {
    color: <?php echo $secondary_color; ?>;
}
.footer-sidebar .widget-title {
	color: <?php echo $secondary_color; ?>; 
}
.footer-sidebar .widget table caption { 
    color: <?php echo $secondary_color; ?>; 
}
.footer-sidebar .widget table th { 
    color: <?php echo $secondary_color; ?>; 
}
.footer-sidebar .widget table td, .widget table th { 
	color: <?php echo $secondary_color; ?>;
} 
.gallery-item .gallery-caption {
    color: <?php echo $secondary_color; ?>;
}
</style>

<?php endif;
} 
add_action('wp_head','startkit_own_theme_colors');
?>
