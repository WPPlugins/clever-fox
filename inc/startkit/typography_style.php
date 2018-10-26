<?php
function startkit_own_theme_typography() {
	$hide_show_typography= get_theme_mod('hide_show_typography','0');
	if( $hide_show_typography == '1' ):
	
		$base_font_family = get_theme_mod('base_font_family','Dosis');
		$secondary_typography_fontfamily = get_theme_mod('secondary_typography_fontfamily','Dosis');
		$body_typography_font_weight = get_theme_mod('body_typography_font_weight','Bold');
		$body_font_size = get_theme_mod('body_font_size','15');
		
		$para_font_weight = get_theme_mod('para_font_weight','normal');
		$paragraph_font_size = get_theme_mod('paragraph_font_size','15');
		$paragraph_line_height = get_theme_mod('paragraph_line_height','26');
		
		$h1_font_weight = get_theme_mod('h1_font_weight','normal');
		$h1_font_size = get_theme_mod('h1_font_size','40');
		$h1_line_height = get_theme_mod('h1_line_height','50');
		$h1_text_transform = get_theme_mod('h1_text_transform','lowercase');
		
		$h2_font_weight = get_theme_mod('h2_font_weight','normal');
		$h2_font_size = get_theme_mod('h2_font_size','36');
		$h2_line_height = get_theme_mod('h2_line_height','46');
		$h2_text_transform = get_theme_mod('h2_text_transform','lowercase');
		
		$h3_font_weight = get_theme_mod('h3_font_weight','normal');
		$h3_font_size = get_theme_mod('h3_font_size','24');
		$h3_line_height = get_theme_mod('h3_line_height','34');
		$h3_text_transform = get_theme_mod('h3_text_transform','lowercase');
		
		$h4_font_weight = get_theme_mod('h4_font_weight','normal');
		$h4_font_size = get_theme_mod('h4_font_size','18');
		$h4_line_height = get_theme_mod('h4_line_height','28');
		$h4_text_transform = get_theme_mod('h4_text_transform','lowercase');
		
		$h5_font_weight = get_theme_mod('h5_font_weight','normal');
		$h5_font_size = get_theme_mod('h5_font_size','16');
		$h5_line_height = get_theme_mod('h5_line_height','15');
		$h5_text_transform = get_theme_mod('h5_text_transform','lowercase');
		
		$h6_font_weight = get_theme_mod('h6_font_weight','normal');
		$h6_font_size = get_theme_mod('h6_font_size','16');
		$h6_line_height = get_theme_mod('h6_line_height','26');
		$h6_text_transform = get_theme_mod('h6_text_transform','lowercase');
		
		$menu_font_family = get_theme_mod('menu_font_family','Roboto');
		$menu_font_weight = get_theme_mod('menu_font_weight','normal');
		$menu_font_size = get_theme_mod('menu_font_size','15');
		
		$section_tit_font_family = get_theme_mod('section_tit_font_family','Dosis');
		$section_tit_font_weight = get_theme_mod('section_tit_font_weight','normal');
		$section_tit_font_size = get_theme_mod('section_tit_font_size','15');
		
		$section_des_font_family = get_theme_mod('section_des_font_family','Roboto');
		$section_des_font_weight = get_theme_mod('section_des_font_weight','normal');
		$section_desc_font_size = get_theme_mod('section_desc_font_size','15');
		
		$widget_font_family = get_theme_mod('widget_font_family','Dosis');
		$widget_font_weight = get_theme_mod('widget_font_weight','normal');
		$widget_font_size = get_theme_mod('widget_font_size','16');
		// echo $body_font_size;
		// echo $base_font_family;
		// die;
	?>
<style type="text/css">
/*=========================================
    Primary Color
=========================================*/

body {
    font-family:  <?php echo $base_font_family; ?>;
    font-weight: 400;
	line-height: 46px;
    font-size: <?php echo $body_font_size; ?>px;
}

.main-menu ul li a {
    padding: 10px 10px;
    color: #6a7d92;
    -webkit-transition: .3s;
    transition: .3s;
    display: block;
    font-size: <?php echo $menu_font_size; ?>px;
    font-weight: 500;
    font-family: <?php echo $menu_font_family; ?>;
	font-style: <?php echo $menu_font_weight; ?>;
}

h1 {
    font-family: <?php echo $base_font_family; ?>;
    font-weight: 600;
	line-height: <?php echo $h1_line_height; ?>px;
	font-size: <?php echo $h1_font_size; ?>px;
	text-transform: <?php echo $h1_text_transform; ?>;
	font-style: <?php echo $h1_font_weight; ?>;
}

h1,
h2,
h3,
h4,
h5,
h6,
p {
    margin: 0;
}

h2 {
    font-family: 'Poppins', sans-serif;
    font-size: <?php echo $h2_font_size; ?>px;
    line-height: <?php echo $h2_line_height; ?>px;
    font-weight: 500;
	text-transform:   <?php echo $h2_text_transform; ?>;
	font-style: <?php echo $h2_font_weight; ?>;
}

h3,
h4,
h5,
h6 {
    font-family: 'Roboto', sans-serif;
    font-weight: 500;
}

h3 {
    font-size: <?php echo $h3_font_size; ?>px;
     line-height: <?php echo $h3_line_height; ?>px;
	 text-transform: <?php echo $h3_text_transform; ?>;
	 font-style: <?php echo $h3_font_weight; ?>;
}

h4 {
    font-size: <?php echo $h4_font_size; ?>px;
     line-height: <?php echo $h4_line_height; ?>px;
	 text-transform:<?php echo $h4_text_transform; ?>;
	 font-style: <?php echo $h4_font_weight; ?>;
}

h5 {
    font-size: <?php echo $h5_font_size; ?>px;
     line-height: <?php echo $h5_line_height; ?>px;
	 text-transform: <?php echo $h5_text_transform; ?>;
	 font-style: <?php echo $h5_font_weight; ?>;
}

h6 {
    font-size: <?php echo $h6_font_size; ?>px;
     line-height: <?php echo $h6_line_height; ?>px;
	 text-transform: <?php echo $h6_text_transform; ?>;
	 font-style: <?php echo $h6_font_weight; ?>;
}
p {
    font-family: 'Roboto', sans-serif;
    font-size: <?php echo $paragraph_font_size; ?>px;
    line-height: <?php echo $paragraph_line_height; ?>px;
	font-style: <?php echo $para_font_weight; ?>;
    font-weight: 400;
}

p.small,
a {
    font-family: 'Roboto', sans-serif;
    font-size: 14px;
    line-height: 24px;
    font-weight: 400;
}

.footer-sidebar .widget-title {
    font-size: 16px;
    font-weight: 500;
    padding: 30px 16px 10px;
    color: #ffffff;
}
.section-header h2 {
    font-family: <?php echo $section_tit_font_family; ?>;
	font-style: <?php echo $section_tit_font_weight; ?>;
	font-size:<?php echo $section_tit_font_size; ?>px;
}
.section-header p {
    font-family: <?php echo $section_des_font_family; ?>;
	font-style: <?php echo $section_des_font_weight; ?>;
	font-size:<?php echo $section_desc_font_size; ?>px;
}
.footer-sidebar .widget-title {
    font-size: <?php echo $widget_font_size; ?>px;
	font-family: <?php echo $widget_font_family; ?>;
	font-style: <?php echo $widget_font_weight; ?>;
    font-weight: 500;
    padding: 30px 16px 10px;
    color: #ffffff;
}
</style>

<?php endif;
} 
add_action('wp_head','startkit_own_theme_typography');
?>
