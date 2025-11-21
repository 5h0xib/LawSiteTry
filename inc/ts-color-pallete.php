<?php

	$lawyer_lite_custom_css = '';
	
	$lawyer_lite_theme_color = get_theme_mod('lawyer_lite_theme_color');

	/*------------------ Theme Color Option -----------*/
	if ($lawyer_lite_theme_color) {
		$lawyer_lite_custom_css .= ':root {';
		$lawyer_lite_custom_css .= '--primary-color: ' . esc_attr($lawyer_lite_theme_color) . ' !important;';
		$lawyer_lite_custom_css .= '} ';
	}
	
	// media
	$lawyer_lite_custom_css .='@media screen and (max-width:1000px) {';
	if($lawyer_lite_theme_color){
	$lawyer_lite_custom_css .='#menu-sidebar .social-media, #contact-info, #menu-sidebar, .primary-navigation ul ul a, .primary-navigation li a:hover, .primary-navigation li:hover a,.primary-navigation ul ul ul ul, #menu-sidebar, .sidebar, .social-media{
	background-image: linear-gradient(-90deg, #000 0%, '.esc_attr($lawyer_lite_theme_color).' 120%);
		}';
	}
	$lawyer_lite_custom_css .='}';

	/*---------------------------Width Layout -------------------*/
	$lawyer_lite_theme_lay = get_theme_mod( 'lawyer_lite_theme_options','Default');
    if($lawyer_lite_theme_lay == 'Default'){
		$lawyer_lite_custom_css .='body{';
			$lawyer_lite_custom_css .='max-width: 100%;';
		$lawyer_lite_custom_css .='}';
	}else if($lawyer_lite_theme_lay == 'Container'){
		$lawyer_lite_custom_css .='body{';
			$lawyer_lite_custom_css .='width: 100%;padding-right: 15px;padding-left: 15px;margin-right: auto;margin-left: auto;';
		$lawyer_lite_custom_css .='}';
		$lawyer_lite_custom_css .='.page-template-custom-front-page #header{';
			$lawyer_lite_custom_css .='width:97%';
		$lawyer_lite_custom_css .='}';
		$lawyer_lite_custom_css .='.serach_outer{';
			$lawyer_lite_custom_css .='width: 100%;padding-right: 15px;padding-left: 15px;margin-right: auto;margin-left: auto';
		$lawyer_lite_custom_css .='}';
		$lawyer_lite_custom_css .='
		@media screen and (max-width: 1024px) and (min-width: 1000px){
		.page-template-custom-front-page #header{';
		$lawyer_lite_custom_css .='width:96%;';
		$lawyer_lite_custom_css .='} }';
	}else if($lawyer_lite_theme_lay == 'Box Container'){
		$lawyer_lite_custom_css .='body{';
			$lawyer_lite_custom_css .='max-width: 1140px; width: 100%; padding-right: 15px; padding-left: 15px; margin-right: auto; margin-left: auto;';
		$lawyer_lite_custom_css .='}';
		$lawyer_lite_custom_css .='.serach_outer{';
			$lawyer_lite_custom_css .='max-width: 1140px; width: 100%; padding-right: 15px; padding-left: 15px; margin-right: auto; margin-left: auto; right:0';
		$lawyer_lite_custom_css .='}';
		$lawyer_lite_custom_css .='.page-template-custom-front-page #header{';
			$lawyer_lite_custom_css .='width:86.4%';
		$lawyer_lite_custom_css .='}';
		$lawyer_lite_custom_css .='
		@media screen and (max-width: 1024px) and (min-width: 1000px){
		.page-template-custom-front-page #header{';
		$lawyer_lite_custom_css .='width:97%;';
		$lawyer_lite_custom_css .='} }';
	}

	// css
	$lawyer_lite_show_slider = get_theme_mod( 'lawyer_lite_slider_hide_show', true);
		if($lawyer_lite_show_slider == false){
			$lawyer_lite_custom_css .='.page-template-custom-front-page #header{';
				$lawyer_lite_custom_css .='position: static; background-color: #eee; width: 100%;';
			$lawyer_lite_custom_css .='}';
		}
		if($lawyer_lite_show_slider == false){
			$lawyer_lite_custom_css .='.page-template-custom-front-page .menu-color{';
				$lawyer_lite_custom_css .='background: linear-gradient(105deg, #eee 81%, var(--primary-color) 81%); }';
			$lawyer_lite_custom_css .='}';
		}

	/*---------------------------Slider Content Layout -------------------*/
	$lawyer_lite_theme_lay = get_theme_mod( 'lawyer_lite_slider_content_alignment','Left');
    if($lawyer_lite_theme_lay == 'Left'){
		$lawyer_lite_custom_css .='#slider .carousel-caption, #slider .inner_carousel, #slider .inner_carousel h1, #slider .inner_carousel p{';
			$lawyer_lite_custom_css .='text-align:left; left:0; right:45%;';
		$lawyer_lite_custom_css .='}';
	}else if($lawyer_lite_theme_lay == 'Center'){
		$lawyer_lite_custom_css .='#slider .carousel-caption, #slider .inner_carousel, #slider .inner_carousel h1, #slider .inner_carousel p, #slider .consultant{';
			$lawyer_lite_custom_css .='text-align:center !important; left:15% !important; right:15% !important; width: unset !important;';
		$lawyer_lite_custom_css .='}';
		$lawyer_lite_custom_css .='#slider .carousel-caption{';
			$lawyer_lite_custom_css .='height: auto; top:50%; bottom: auto; transform: translateY(-50%); background-color: transparent;';
		$lawyer_lite_custom_css .='}';
		$lawyer_lite_custom_css .='#slider .inner_carousel{';
			$lawyer_lite_custom_css .='background: rgba(0, 0, 0, 0.6); padding: 30px 15px;';
		$lawyer_lite_custom_css .='}';
		$lawyer_lite_custom_css .='.inner_carousel h1{';
			$lawyer_lite_custom_css .='margin-top:0; text-align: center;';
		$lawyer_lite_custom_css .='}';
		$lawyer_lite_custom_css .='.inner_carousel h1, .free-consultant{';
			$lawyer_lite_custom_css .='margin-left:0;';
		$lawyer_lite_custom_css .='}';
		$lawyer_lite_custom_css .='.horizontal hr{';
			$lawyer_lite_custom_css .='margin-left:40%;';
		$lawyer_lite_custom_css .='}';
		$lawyer_lite_custom_css .='.d-md-block{';
			$lawyer_lite_custom_css .='top:27%;';
		$lawyer_lite_custom_css .='}';
		$lawyer_lite_custom_css .='
		@media screen and (max-width: 768px){
		.free-consultant{';
		$lawyer_lite_custom_css .='margin-left: 0 !important;';
		$lawyer_lite_custom_css .='} }';
		$lawyer_lite_custom_css .='
		@media screen and (max-width: 767px){
		#slider .carousel-caption.d-none.d-md-block{';
		$lawyer_lite_custom_css .='width: auto !important;';
		$lawyer_lite_custom_css .='}
		#slider .inner_carousel{';
		$lawyer_lite_custom_css .='left: 0 !important; right: 0 !important;';
		$lawyer_lite_custom_css .='}
		#slider .inner_carousel h1{';
		$lawyer_lite_custom_css .='margin-left: 0;';
		$lawyer_lite_custom_css .='}
		#slider .consultant{';
		$lawyer_lite_custom_css .='margin-left: 0; text-align: center !important;';
		$lawyer_lite_custom_css .='} }';
	}else if($lawyer_lite_theme_lay == 'Right'){
		$lawyer_lite_custom_css .='#slider .carousel-caption, #slider .inner_carousel, #slider .inner_carousel h1{';
			$lawyer_lite_custom_css .='text-align:right; left:auto !important; right:0 !important;';
		$lawyer_lite_custom_css .='}';
		$lawyer_lite_custom_css .=' #slider .inner_carousel p, #slider .consultant{';
			$lawyer_lite_custom_css .='text-align: left !important;';
		$lawyer_lite_custom_css .='}';
		$lawyer_lite_custom_css .=' #slider .inner_carousel{';
			$lawyer_lite_custom_css .='right: 36% !important;';
		$lawyer_lite_custom_css .='}';
		$lawyer_lite_custom_css .=' #slider .inner_carousel h1, #slider .inner_carousel p, .horizontal hr,#slider .consultant{';
			$lawyer_lite_custom_css .='margin-left: 20px; ';
		$lawyer_lite_custom_css .='}';
		$lawyer_lite_custom_css .='
		@media screen and (min-width: 768px) and (max-width: 1024px){
		#slider a.free-consultant{';
		$lawyer_lite_custom_css .='font-size: 10px;';
		$lawyer_lite_custom_css .='} }';
		$lawyer_lite_custom_css .='
		@media screen and (max-width: 767px){
		#slider .inner_carousel{';
		$lawyer_lite_custom_css .='left: 10% !important; right: 10% !important;';
		$lawyer_lite_custom_css .='}
		#slider .inner_carousel h1{';
		$lawyer_lite_custom_css .='margin-left: 0;';
		$lawyer_lite_custom_css .='}
		#slider .consultant{';
		$lawyer_lite_custom_css .='margin-left: 0; text-align: center !important;';
		$lawyer_lite_custom_css .='} }';
	}

	/*--------------------------- Slider Opacity -------------------*/
	$lawyer_lite_theme_lay = get_theme_mod( 'lawyer_lite_slider_image_opacity','0.6');
	if($lawyer_lite_theme_lay == '0'){
		$lawyer_lite_custom_css .='#slider img{';
			$lawyer_lite_custom_css .='opacity:0';
		$lawyer_lite_custom_css .='}';
		}else if($lawyer_lite_theme_lay == '0.1'){
		$lawyer_lite_custom_css .='#slider img{';
			$lawyer_lite_custom_css .='opacity:0.1';
		$lawyer_lite_custom_css .='}';
		}else if($lawyer_lite_theme_lay == '0.2'){
		$lawyer_lite_custom_css .='#slider img{';
			$lawyer_lite_custom_css .='opacity:0.2';
		$lawyer_lite_custom_css .='}';
		}else if($lawyer_lite_theme_lay == '0.3'){
		$lawyer_lite_custom_css .='#slider img{';
			$lawyer_lite_custom_css .='opacity:0.3';
		$lawyer_lite_custom_css .='}';
		}else if($lawyer_lite_theme_lay == '0.4'){
		$lawyer_lite_custom_css .='#slider img{';
			$lawyer_lite_custom_css .='opacity:0.4';
		$lawyer_lite_custom_css .='}';
		}else if($lawyer_lite_theme_lay == '0.5'){
		$lawyer_lite_custom_css .='#slider img{';
			$lawyer_lite_custom_css .='opacity:0.5';
		$lawyer_lite_custom_css .='}';
		}else if($lawyer_lite_theme_lay == '0.6'){
		$lawyer_lite_custom_css .='#slider img{';
			$lawyer_lite_custom_css .='opacity:0.6';
		$lawyer_lite_custom_css .='}';
		}else if($lawyer_lite_theme_lay == '0.7'){
		$lawyer_lite_custom_css .='#slider img{';
			$lawyer_lite_custom_css .='opacity:0.7';
		$lawyer_lite_custom_css .='}';
		}else if($lawyer_lite_theme_lay == '0.8'){
		$lawyer_lite_custom_css .='#slider img{';
			$lawyer_lite_custom_css .='opacity:0.8';
		$lawyer_lite_custom_css .='}';
		}else if($lawyer_lite_theme_lay == '0.9'){
		$lawyer_lite_custom_css .='#slider img{';
			$lawyer_lite_custom_css .='opacity:0.9';
		$lawyer_lite_custom_css .='}';
	}

	/*---------------------- Button Settings option--------------*/
	$lawyer_lite_button_padding_top_bottom = get_theme_mod('lawyer_lite_button_padding_top_bottom');
	$lawyer_lite_button_padding_left_right = get_theme_mod('lawyer_lite_button_padding_left_right');
	$lawyer_lite_custom_css .='.blogbutton-small, #slider .free-consultant, #comments .form-submit input[type="submit"], .about-btn a{';
		$lawyer_lite_custom_css .='padding-top: '.esc_attr($lawyer_lite_button_padding_top_bottom).'px; padding-bottom: '.esc_attr($lawyer_lite_button_padding_top_bottom).'px; padding-left: '.esc_attr($lawyer_lite_button_padding_left_right).'px; padding-right: '.esc_attr($lawyer_lite_button_padding_left_right).'px; display:inline-block;';
	$lawyer_lite_custom_css .='}';

	$lawyer_lite_button_border_radius = get_theme_mod('lawyer_lite_button_border_radius');
	$lawyer_lite_custom_css .='.blogbutton-small,#slider .free-consultant, #comments .form-submit input[type="submit"], .about-btn a{';
		$lawyer_lite_custom_css .='border-radius: '.esc_attr($lawyer_lite_button_border_radius).'px;';
	$lawyer_lite_custom_css .='}';

	/*-----------------------------Responsive Setting --------------------*/
	$lawyer_lite_stickyheader = get_theme_mod( 'lawyer_lite_responsive_sticky_header',false);
	if($lawyer_lite_stickyheader == true && get_theme_mod( 'lawyer_lite_sticky_header', false) == false){
    	$lawyer_lite_custom_css .='.fixed-header, .page-template-custom-front-page .fixed-header #header{';
			$lawyer_lite_custom_css .='position:static;';
		$lawyer_lite_custom_css .='} ';
	}
    if($lawyer_lite_stickyheader == true){
    	$lawyer_lite_custom_css .='@media screen and (max-width:575px) {';
		$lawyer_lite_custom_css .='.fixed-header, .page-template-custom-front-page .fixed-header #header{';
			$lawyer_lite_custom_css .='position:fixed;';
		$lawyer_lite_custom_css .='} }';
	}else if($lawyer_lite_stickyheader == false){
		$lawyer_lite_custom_css .='@media screen and (max-width:575px) {';
		$lawyer_lite_custom_css .='.fixed-header, .page-template-custom-front-page .fixed-header #header{';
			$lawyer_lite_custom_css .='position:static;';
		$lawyer_lite_custom_css .='} }';
	}

	$lawyer_lite_slider = get_theme_mod( 'lawyer_lite_responsive_slider',true);
	if($lawyer_lite_slider == true && get_theme_mod( 'lawyer_lite_slider_hide_show', true) == false){
    	$lawyer_lite_custom_css .='#slider{';
			$lawyer_lite_custom_css .='display:none;';
		$lawyer_lite_custom_css .='} ';
	}
    if($lawyer_lite_slider == true){
    	$lawyer_lite_custom_css .='@media screen and (max-width:575px) {';
		$lawyer_lite_custom_css .='#slider{';
			$lawyer_lite_custom_css .='display:block;';
		$lawyer_lite_custom_css .='} }';
	}else if($lawyer_lite_slider == false){
		$lawyer_lite_custom_css .='@media screen and (max-width:575px) {';
		$lawyer_lite_custom_css .='#slider{';
			$lawyer_lite_custom_css .='display:none;';
		$lawyer_lite_custom_css .='} }';
	}

	$lawyer_lite_slider = get_theme_mod( 'lawyer_lite_responsive_scroll',true);
	if($lawyer_lite_slider == true && get_theme_mod( 'lawyer_lite_enable_disable_scroll', true) == false){
    	$lawyer_lite_custom_css .='#scroll-top{';
			$lawyer_lite_custom_css .='display:none !important;';
		$lawyer_lite_custom_css .='} ';
	}
    if($lawyer_lite_slider == true){
    	$lawyer_lite_custom_css .='@media screen and (max-width:575px) {';
		$lawyer_lite_custom_css .='#scroll-top{';
			$lawyer_lite_custom_css .='visibility: visible !important;';
		$lawyer_lite_custom_css .='} }';
	}else if($lawyer_lite_slider == false){
		$lawyer_lite_custom_css .='@media screen and (max-width:575px) {';
		$lawyer_lite_custom_css .='#scroll-top{';
			$lawyer_lite_custom_css .='visibility: hidden !important;';
		$lawyer_lite_custom_css .='} }';
	}

	$lawyer_lite_sidebar = get_theme_mod( 'lawyer_lite_responsive_sidebar',true);
    if($lawyer_lite_sidebar == true){
    	$lawyer_lite_custom_css .='@media screen and (max-width:575px) {';
		$lawyer_lite_custom_css .='#sidebar{';
			$lawyer_lite_custom_css .='display:block;';
		$lawyer_lite_custom_css .='} }';
	}else if($lawyer_lite_sidebar == false){
		$lawyer_lite_custom_css .='@media screen and (max-width:575px) {';
		$lawyer_lite_custom_css .='#sidebar{';
			$lawyer_lite_custom_css .='display:none;';
		$lawyer_lite_custom_css .='} }';
	}

	$lawyer_lite_loader = get_theme_mod( 'lawyer_lite_responsive_preloader', true);
	if($lawyer_lite_loader == true && get_theme_mod( 'lawyer_lite_preloader_option', true) == false){
    	$lawyer_lite_custom_css .='#loader-wrapper{';
			$lawyer_lite_custom_css .='display:none;';
		$lawyer_lite_custom_css .='} ';
	}
    if($lawyer_lite_loader == true){
    	$lawyer_lite_custom_css .='@media screen and (max-width:575px) {';
		$lawyer_lite_custom_css .='#loader-wrapper{';
			$lawyer_lite_custom_css .='display:block;';
		$lawyer_lite_custom_css .='} }';
	}else if($lawyer_lite_loader == false){
		$lawyer_lite_custom_css .='@media screen and (max-width:575px) {';
		$lawyer_lite_custom_css .='#loader-wrapper{';
			$lawyer_lite_custom_css .='display:none;';
		$lawyer_lite_custom_css .='} }';
	}

	/*------------------ Skin Option  -------------------*/
	$lawyer_lite_theme_lay = get_theme_mod( 'lawyer_lite_background_skin_mode','Transparent Background');
    if($lawyer_lite_theme_lay == 'With Background'){
		$lawyer_lite_custom_css .='.page-box,#sidebar .widget,.woocommerce ul.products li.product, .woocommerce-page ul.products li.product,.content-sec,.front-page-content,.background-img-skin, .noresult-content{';
			$lawyer_lite_custom_css .='background-color: #fff; padding:10px;';
		$lawyer_lite_custom_css .='}';
	}else if($lawyer_lite_theme_lay == 'Transparent Background'){
		$lawyer_lite_custom_css .='.page-box-single{';
			$lawyer_lite_custom_css .='background-color: transparent;';
		$lawyer_lite_custom_css .='}';
	}

	/*------------ Woocommerce Settings  --------------*/
	$lawyer_lite_top_bottom_product_button_padding = get_theme_mod('lawyer_lite_top_bottom_product_button_padding', 15);
	$lawyer_lite_custom_css .='.woocommerce #respond input#submit, .woocommerce a.button, .woocommerce button.button, .woocommerce input.button, .woocommerce #respond input#submit.alt, .woocommerce a.button.alt, .woocommerce button.button.alt, .woocommerce input.button.alt, .woocommerce input.button.alt, .woocommerce button.button:disabled, .woocommerce button.button:disabled[disabled],.woocommerce a.button.product_type_simple.add_to_cart_button.ajax_add_to_cart,.woocommerce .cart .button, .woocommerce .cart input.button{';
		$lawyer_lite_custom_css .='padding-top: '.esc_attr($lawyer_lite_top_bottom_product_button_padding).'px; padding-bottom: '.esc_attr($lawyer_lite_top_bottom_product_button_padding).'px;';
	$lawyer_lite_custom_css .='}';

	$lawyer_lite_left_right_product_button_padding = get_theme_mod('lawyer_lite_left_right_product_button_padding', 15);
	$lawyer_lite_custom_css .='.woocommerce #respond input#submit, .woocommerce a.button, .woocommerce button.button, .woocommerce input.button, .woocommerce #respond input#submit.alt, .woocommerce a.button.alt, .woocommerce button.button.alt, .woocommerce input.button.alt, .woocommerce input.button.alt, .woocommerce button.button:disabled, .woocommerce button.button:disabled[disabled],.woocommerce a.button.product_type_simple.add_to_cart_button.ajax_add_to_cart,.woocommerce .cart .button, .woocommerce .cart input.button{';
		$lawyer_lite_custom_css .='padding-left: '.esc_attr($lawyer_lite_left_right_product_button_padding).'px; padding-right: '.esc_attr($lawyer_lite_left_right_product_button_padding).'px;';
	$lawyer_lite_custom_css .='}';

	$lawyer_lite_product_button_border_radius = get_theme_mod('lawyer_lite_product_button_border_radius', 0);
	$lawyer_lite_custom_css .='.woocommerce #respond input#submit, .woocommerce a.button, .woocommerce button.button, .woocommerce input.button, .woocommerce #respond input#submit.alt, .woocommerce a.button.alt, .woocommerce button.button.alt, .woocommerce input.button.alt, .woocommerce input.button.alt, .woocommerce button.button:disabled, .woocommerce button.button:disabled[disabled],.woocommerce a.button.product_type_simple.add_to_cart_button.ajax_add_to_cart,.woocommerce .cart .button, .woocommerce .cart input.button{';
		$lawyer_lite_custom_css .='border-radius: '.esc_attr($lawyer_lite_product_button_border_radius).'px;';
	$lawyer_lite_custom_css .='}';

	$lawyer_lite_show_related_products = get_theme_mod('lawyer_lite_show_related_products',true);
	if($lawyer_lite_show_related_products == false){
		$lawyer_lite_custom_css .='.related.products{';
			$lawyer_lite_custom_css .='display: none;';
		$lawyer_lite_custom_css .='}';
	}

	$lawyer_lite_show_wooproducts_border = get_theme_mod('lawyer_lite_show_wooproducts_border', true);
	if($lawyer_lite_show_wooproducts_border == false){
		$lawyer_lite_custom_css .='.products li{';
			$lawyer_lite_custom_css .='border: none;';
		$lawyer_lite_custom_css .='}';
	}

	$lawyer_lite_top_bottom_wooproducts_padding = get_theme_mod('lawyer_lite_top_bottom_wooproducts_padding', 10);
	$lawyer_lite_custom_css .='.woocommerce ul.products li.product, .woocommerce-page ul.products li.product{';
		$lawyer_lite_custom_css .='padding-top: '.esc_attr($lawyer_lite_top_bottom_wooproducts_padding).'px !important; padding-bottom: '.esc_attr($lawyer_lite_top_bottom_wooproducts_padding).'px !important;';
	$lawyer_lite_custom_css .='}';

	$lawyer_lite_left_right_wooproducts_padding = get_theme_mod('lawyer_lite_left_right_wooproducts_padding', 10);
	$lawyer_lite_custom_css .='.woocommerce ul.products li.product, .woocommerce-page ul.products li.product{';
		$lawyer_lite_custom_css .='padding-left: '.esc_attr($lawyer_lite_left_right_wooproducts_padding).'px !important; padding-right: '.esc_attr($lawyer_lite_left_right_wooproducts_padding).'px !important;';
	$lawyer_lite_custom_css .='}';

	$lawyer_lite_wooproducts_border_radius = get_theme_mod('lawyer_lite_wooproducts_border_radius',0);
	$lawyer_lite_custom_css .='.woocommerce ul.products li.product, .woocommerce-page ul.products li.product{';
		$lawyer_lite_custom_css .='border-radius: '.esc_attr($lawyer_lite_wooproducts_border_radius).'px;';
	$lawyer_lite_custom_css .='}';

	$lawyer_lite_wooproducts_box_shadow = get_theme_mod('lawyer_lite_wooproducts_box_shadow',0);
	$lawyer_lite_custom_css .='.woocommerce ul.products li.product, .woocommerce-page ul.products li.product{';
		$lawyer_lite_custom_css .='box-shadow: '.esc_attr($lawyer_lite_wooproducts_box_shadow).'px '.esc_attr($lawyer_lite_wooproducts_box_shadow).'px '.esc_attr($lawyer_lite_wooproducts_box_shadow).'px #eee;';
	$lawyer_lite_custom_css .='}';

	/*-------------- Footer Text -------------------*/

	$lawyer_lite_footer_heading = get_theme_mod( 'lawyer_lite_footer_heading','Left');
    if($lawyer_lite_footer_heading == 'Left'){
		$lawyer_lite_custom_css .='#footer h3, #footer .wp-block-search .wp-block-search__label{';
		$lawyer_lite_custom_css .='text-align: left;';
		$lawyer_lite_custom_css .='}';
	}else if($lawyer_lite_footer_heading == 'Center'){
		$lawyer_lite_custom_css .='#footer h3, #footer .wp-block-search .wp-block-search__label{';
			$lawyer_lite_custom_css .='text-align: center;';
		$lawyer_lite_custom_css .='}';
	}else if($lawyer_lite_footer_heading == 'Right'){
		$lawyer_lite_custom_css .='#footer h3, #footer .wp-block-search .wp-block-search__label{';
			$lawyer_lite_custom_css .='text-align: right;';
		$lawyer_lite_custom_css .='}';
	}

	$lawyer_lite_footer_content = get_theme_mod( 'lawyer_lite_footer_content','Left');
    if($lawyer_lite_footer_content == 'Left'){
		$lawyer_lite_custom_css .='#footer .widget{';
		$lawyer_lite_custom_css .='text-align: left;';
		$lawyer_lite_custom_css .='}';
	}else if($lawyer_lite_footer_content == 'Center'){
		$lawyer_lite_custom_css .='#footer .widget{';
			$lawyer_lite_custom_css .='text-align: center;';
		$lawyer_lite_custom_css .='}';
	}else if($lawyer_lite_footer_content == 'Right'){
		$lawyer_lite_custom_css .='#footer .widget{';
			$lawyer_lite_custom_css .='text-align: right;';
		$lawyer_lite_custom_css .='}';
	}

	// Footer Heading Font Size
	$lawyer_lite_footer_font_size = get_theme_mod('lawyer_lite_footer_font_size',24);
	$lawyer_lite_custom_css .='#footer h3{';
		$lawyer_lite_custom_css .='font-size: '.esc_attr($lawyer_lite_footer_font_size).'px;';
	$lawyer_lite_custom_css .='}';

	// Footer heading font weight
	$lawyer_lite_footer_heading_font_weight = get_theme_mod('lawyer_lite_footer_heading_font_weight', '600');
  	$lawyer_lite_custom_css .='#footer h3{';
    $lawyer_lite_custom_css .='font-weight: '.esc_attr($lawyer_lite_footer_heading_font_weight).'!important;';
  	$lawyer_lite_custom_css .='}';

	// Footer Heading Text Transform
	$lawyer_lite_theme_lay = get_theme_mod( 'lawyer_lite_footer_text_tranform','Uppercase');
    if($lawyer_lite_theme_lay == 'Uppercase'){
		$lawyer_lite_custom_css .='#footer h3{';
			$lawyer_lite_custom_css .='text-transform: uppercase;';
		$lawyer_lite_custom_css .='}';
	}else if($lawyer_lite_theme_lay == 'Lowercase'){
		$lawyer_lite_custom_css .='#footer h3{';
			$lawyer_lite_custom_css .='text-transform: lowercase;';
		$lawyer_lite_custom_css .='}';
	}
	else if($lawyer_lite_theme_lay == 'Capitalize'){
		$lawyer_lite_custom_css .='#footer h3{';
			$lawyer_lite_custom_css .='text-transform: capitalize;';
		$lawyer_lite_custom_css .='}';
	}
	
	$lawyer_lite_copyright_content_align = get_theme_mod('lawyer_lite_copyright_content_align');
	if($lawyer_lite_copyright_content_align != false){
		$lawyer_lite_custom_css .='.copyright p{';
			$lawyer_lite_custom_css .='text-align: '.esc_attr($lawyer_lite_copyright_content_align).';';
		$lawyer_lite_custom_css .='}';
	}

	// Footer Icon Font Size
	$lawyer_lite_footer_icon_font_size = get_theme_mod('lawyer_lite_footer_icon_font_size');
	$lawyer_lite_custom_css .='.footer-social-icon i{';
		$lawyer_lite_custom_css .='font-size: '.esc_attr($lawyer_lite_footer_icon_font_size).'px;';
	$lawyer_lite_custom_css .='}';

		//footer icon color
	$lawyer_lite_footer_icon_color = get_theme_mod('lawyer_lite_footer_icon_color', '#fff');
	$lawyer_lite_custom_css .='.footer-social-icon i{';
		$lawyer_lite_custom_css .='color: '.esc_attr($lawyer_lite_footer_icon_color).'!important;';
	$lawyer_lite_custom_css .='}';

	$lawyer_lite_align_footer_social_icon = get_theme_mod('lawyer_lite_align_footer_social_icon');
	if($lawyer_lite_align_footer_social_icon != false){
		$lawyer_lite_custom_css .='.footer-social-icon{';
			$lawyer_lite_custom_css .='text-align: '.esc_attr($lawyer_lite_align_footer_social_icon).';';
		$lawyer_lite_custom_css .='}';
		$lawyer_lite_custom_css .='
		@media screen and (max-width:575px) {
			.footer-social-icon{';
			$lawyer_lite_custom_css .='text-align: center;} }';
	}

	$lawyer_lite_footer_content_font_size = get_theme_mod('lawyer_lite_footer_content_font_size', 14);
	$lawyer_lite_custom_css .='.copyright p{';
		$lawyer_lite_custom_css .='font-size: '.esc_attr($lawyer_lite_footer_content_font_size).'px !important;';
	$lawyer_lite_custom_css .='}';

	$lawyer_lite_copyright_padding = get_theme_mod('lawyer_lite_copyright_padding', 15);
	$lawyer_lite_custom_css .='.copyright{';
		$lawyer_lite_custom_css .='padding-top: '.esc_attr($lawyer_lite_copyright_padding).'px; padding-bottom: '.esc_attr($lawyer_lite_copyright_padding).'px;';
	$lawyer_lite_custom_css .='}';

	/*------ copyright text color -------*/
	$lawyer_lite_footer_text_color = get_theme_mod('lawyer_lite_footer_text_color');
	if($lawyer_lite_footer_text_color != false){
		$lawyer_lite_custom_css .='.copyright p, .copyright p a{';
			$lawyer_lite_custom_css .='color: '.esc_attr($lawyer_lite_footer_text_color).'!important;';
		$lawyer_lite_custom_css .='}';
	}

	/*------ copyright background css -------*/
	$lawyer_lite_footer_text_bg_color = get_theme_mod('lawyer_lite_footer_text_bg_color');
	if($lawyer_lite_footer_text_bg_color != false){
		$lawyer_lite_custom_css .='.copyright{';
			$lawyer_lite_custom_css .='background-color: '.esc_attr($lawyer_lite_footer_text_bg_color).';';
		$lawyer_lite_custom_css .='}';
	}

	$lawyer_lite_footer_widget_bg_color = get_theme_mod('lawyer_lite_footer_widget_bg_color');
	$lawyer_lite_custom_css .='#footer{';
		$lawyer_lite_custom_css .='background-color: '.esc_attr($lawyer_lite_footer_widget_bg_color).';';
	$lawyer_lite_custom_css .='}';

	$lawyer_lite_footer_widget_bg_image = get_theme_mod('lawyer_lite_footer_widget_bg_image');
	if($lawyer_lite_footer_widget_bg_image != false){
		$lawyer_lite_custom_css .='#footer{';
			$lawyer_lite_custom_css .='background: url('.esc_attr($lawyer_lite_footer_widget_bg_image).'); background-size: cover;';
		$lawyer_lite_custom_css .='}';
	}

	// scroll to top bg color
	$lawyer_lite_back_to_top_bg_color = get_theme_mod('lawyer_lite_back_to_top_bg_color');
	$lawyer_lite_custom_css .='#scroll-top{';
		$lawyer_lite_custom_css .='background-color: '.esc_attr($lawyer_lite_back_to_top_bg_color).';';
		$lawyer_lite_custom_css .='border-color: '.esc_attr($lawyer_lite_back_to_top_bg_color).';';
	$lawyer_lite_custom_css .='}';

	// scroll to top bg hover color
	$lawyer_lite_back_to_top_bg_hover_color = get_theme_mod('lawyer_lite_back_to_top_bg_hover_color');
	$lawyer_lite_custom_css .='#scroll-top:hover{';
		$lawyer_lite_custom_css .='background-color: '.esc_attr($lawyer_lite_back_to_top_bg_hover_color).';';
		$lawyer_lite_custom_css .='border-color: '.esc_attr($lawyer_lite_back_to_top_bg_hover_color).';';
	$lawyer_lite_custom_css .='}';

	// scroll to top
	$lawyer_lite_scroll_font_size_icon = get_theme_mod('lawyer_lite_scroll_font_size_icon', 22);
	$lawyer_lite_custom_css .='#scroll-top i{';
		$lawyer_lite_custom_css .='font-size: '.esc_attr($lawyer_lite_scroll_font_size_icon).'px;';
	$lawyer_lite_custom_css .='}';

	// Slider Height 
	$lawyer_lite_slider_image_height = get_theme_mod('lawyer_lite_slider_image_height');
	$lawyer_lite_custom_css .='#slider img{';
		$lawyer_lite_custom_css .='height: '.esc_attr($lawyer_lite_slider_image_height).'px;';
	$lawyer_lite_custom_css .='}';

	// button font size
	$lawyer_lite_button_font_size = get_theme_mod('lawyer_lite_button_font_size');
	$lawyer_lite_custom_css .='.page-box .new-text .second-border a{';
		$lawyer_lite_custom_css .='font-size: '.esc_attr($lawyer_lite_button_font_size).'px;';
	$lawyer_lite_custom_css .='}';

	// button letter spacing
	$lawyer_lite_button_letter_spacing = get_theme_mod('lawyer_lite_button_letter_spacing');
	$lawyer_lite_custom_css .='.page-box .new-text .second-border a{';
		$lawyer_lite_custom_css .='letter-spacing: '.esc_attr($lawyer_lite_button_letter_spacing).'px;';
	$lawyer_lite_custom_css .='}';

	// font weight
	$lawyer_lite_btn_font_weight = get_theme_mod('lawyer_lite_btn_font_weight');{
	$lawyer_lite_custom_css .='.page-box .new-text .second-border a{';
	$lawyer_lite_custom_css .='font-weight: '.esc_attr($lawyer_lite_btn_font_weight).';';
	$lawyer_lite_custom_css .='}';
	}

	// Button Text Transform
	$lawyer_lite_theme_lay = get_theme_mod( 'lawyer_lite_button_text_transform','Uppercase');
    if($lawyer_lite_theme_lay == 'Uppercase'){
		$lawyer_lite_custom_css .='.page-box .new-text .second-border a{';
			$lawyer_lite_custom_css .='text-transform: uppercase;';
		$lawyer_lite_custom_css .='}';
	}else if($lawyer_lite_theme_lay == 'Lowercase'){
		$lawyer_lite_custom_css .='.page-box .new-text .second-border a{';
			$lawyer_lite_custom_css .='text-transform: lowercase;';
		$lawyer_lite_custom_css .='}';
	}
	else if($lawyer_lite_theme_lay == 'Capitalize'){
		$lawyer_lite_custom_css .='.page-box .new-text .second-border a{';
			$lawyer_lite_custom_css .='text-transform: capitalize;';
		$lawyer_lite_custom_css .='}';
	}

	// Display Blog Post 
	$lawyer_lite_display_blog_page_post = get_theme_mod( 'lawyer_lite_display_blog_page_post','In Box');
    if($lawyer_lite_display_blog_page_post == 'Without Box'){
		$lawyer_lite_custom_css .='.our-services .page-box{';
			$lawyer_lite_custom_css .='border-bottom:1px solid #ebebeb; box-shadow: none;';
		$lawyer_lite_custom_css .='}';
	}

	// Display Grid Post 
	$lawyer_lite_display_grid_page_post = get_theme_mod( 'lawyer_lite_display_grid_page_post','In Box');
    if($lawyer_lite_display_grid_page_post == 'Without Box'){
		$lawyer_lite_custom_css .='.our-services .page-box.grid-box{';
			$lawyer_lite_custom_css .='border-bottom:1px solid #ebebeb; box-shadow: none;';
		$lawyer_lite_custom_css .='}';
	}

	// grid post content alignment
	$lawyer_lite_grid_post_alignment = get_theme_mod( 'lawyer_lite_grid_post_alignment','Left');
	if($lawyer_lite_grid_post_alignment == 'Left'){
		$lawyer_lite_custom_css .='.page-box.grid-box .new-text{';
		$lawyer_lite_custom_css .='text-align: left!important;';
		$lawyer_lite_custom_css .='}';
	}else if($lawyer_lite_grid_post_alignment == 'Center'){
		$lawyer_lite_custom_css .='.page-box.grid-box .new-text{';
			$lawyer_lite_custom_css .='text-align: center!important;';
		$lawyer_lite_custom_css .='}';
	}else if($lawyer_lite_grid_post_alignment == 'Right'){
		$lawyer_lite_custom_css .='.page-box.grid-box .new-text{';
			$lawyer_lite_custom_css .='text-align: right!important;';
		$lawyer_lite_custom_css .='}';
	}

	// Blog Post ALignment
	$lawyer_lite_blog_post_alignment = get_theme_mod( 'lawyer_lite_blog_post_alignment','Left');
    if($lawyer_lite_blog_post_alignment == 'Left'){
		$lawyer_lite_custom_css .='.page-box .new-text{';
		$lawyer_lite_custom_css .='text-align: left;';
		$lawyer_lite_custom_css .='}';
	}else if($lawyer_lite_blog_post_alignment == 'Center'){
		$lawyer_lite_custom_css .='.page-box .new-text{';
			$lawyer_lite_custom_css .='text-align: center;';
		$lawyer_lite_custom_css .='}';
		$lawyer_lite_custom_css .='.page-box .new-text h2:after{';
			$lawyer_lite_custom_css .='margin: 20px auto;';
		$lawyer_lite_custom_css .='}';
	}else if($lawyer_lite_blog_post_alignment == 'Right'){
		$lawyer_lite_custom_css .='.page-box .new-text{';
			$lawyer_lite_custom_css .='text-align: right;';
		$lawyer_lite_custom_css .='}';
		$lawyer_lite_custom_css .='.page-box .new-text h2{';
			$lawyer_lite_custom_css .='position: relative;';
		$lawyer_lite_custom_css .='}';
		$lawyer_lite_custom_css .='.page-box .new-text h2:after{';
			$lawyer_lite_custom_css .='position: absolute; right: 0; margin-top: 8px;';
		$lawyer_lite_custom_css .='}';
	}

	// Pagination ALignment
	$lawyer_lite_pagination_alignment = get_theme_mod( 'lawyer_lite_pagination_alignment','Left');
    if($lawyer_lite_pagination_alignment == 'Left'){
		$lawyer_lite_custom_css .='.pagination, .nav-links{';
		$lawyer_lite_custom_css .='float: left;';
		$lawyer_lite_custom_css .='}';
	}else if($lawyer_lite_pagination_alignment == 'Center'){
		$lawyer_lite_custom_css .='.pagination, .nav-links{';
			$lawyer_lite_custom_css .='justify-content: center; float: none;';
		$lawyer_lite_custom_css .='}';
	}else if($lawyer_lite_pagination_alignment == 'Right'){
		$lawyer_lite_custom_css .='.pagination, .nav-links{';
			$lawyer_lite_custom_css .='float: right;';
		$lawyer_lite_custom_css .='}';
	}

	//slider button bg color
	$lawyer_lite_slider_btn_bg_color = get_theme_mod('lawyer_lite_slider_btn_bg_color');
	$lawyer_lite_custom_css .='.free-consultant{';
		$lawyer_lite_custom_css .='background-color: '.esc_attr($lawyer_lite_slider_btn_bg_color).';';
	$lawyer_lite_custom_css .='}';

	// slider overlay
	$lawyer_lite_slider_overlay = get_theme_mod('lawyer_lite_slider_overlay', true);
	if($lawyer_lite_slider_overlay == false){
		$lawyer_lite_custom_css .='#slider img{';
			$lawyer_lite_custom_css .='opacity:1;';
		$lawyer_lite_custom_css .='}';
	} 
	$lawyer_lite_slider_image_overlay_color = get_theme_mod('lawyer_lite_slider_image_overlay_color', true);
	if($lawyer_lite_slider_overlay != false){
		$lawyer_lite_custom_css .='#slider{';
			$lawyer_lite_custom_css .='background-color: '.esc_attr($lawyer_lite_slider_image_overlay_color).';';
		$lawyer_lite_custom_css .='}';
	}

	// site title and tagline font size option
	$lawyer_lite_site_title_size_option = get_theme_mod('lawyer_lite_site_title_size_option', 25);{
	$lawyer_lite_custom_css .='.topbar .logo h1, .logo .site-title a{';
	$lawyer_lite_custom_css .='font-size: '.esc_attr($lawyer_lite_site_title_size_option).'px;';
		$lawyer_lite_custom_css .='}';
	}

	$lawyer_lite_site_tagline_size_option = get_theme_mod('lawyer_lite_site_tagline_size_option', 12);{
	$lawyer_lite_custom_css .='.logo p{';
	$lawyer_lite_custom_css .='font-size: '.esc_attr($lawyer_lite_site_tagline_size_option).'px !important;';
		$lawyer_lite_custom_css .='}';
	}

	// woocommerce product sale settings
	$lawyer_lite_border_radius_product_sale = get_theme_mod('lawyer_lite_border_radius_product_sale',0);
	$lawyer_lite_custom_css .='.woocommerce span.onsale {';
		$lawyer_lite_custom_css .='border-radius: '.esc_attr($lawyer_lite_border_radius_product_sale).'% !important;';
	$lawyer_lite_custom_css .='}';

	$lawyer_lite_align_product_sale = get_theme_mod('lawyer_lite_align_product_sale', 'Right');
	if($lawyer_lite_align_product_sale == 'Right' ){
		$lawyer_lite_custom_css .='.woocommerce ul.products li.product .onsale{';
			$lawyer_lite_custom_css .=' left:auto; right:0;';
		$lawyer_lite_custom_css .='}';
	}elseif($lawyer_lite_align_product_sale == 'Left' ){
		$lawyer_lite_custom_css .='.woocommerce ul.products li.product .onsale{';
			$lawyer_lite_custom_css .=' left:0; right:auto;';
		$lawyer_lite_custom_css .='}';
	}

	$lawyer_lite_product_sale_font_size = get_theme_mod('lawyer_lite_product_sale_font_size',14);
	$lawyer_lite_custom_css .='.woocommerce span.onsale{';
		$lawyer_lite_custom_css .='font-size: '.esc_attr($lawyer_lite_product_sale_font_size).'px !important;';
	$lawyer_lite_custom_css .='}';

	// product sale padding top /bottom
	$lawyer_lite_sale_padding_top = get_theme_mod('lawyer_lite_sale_padding_top', '');
	$lawyer_lite_custom_css .='.woocommerce ul.products li.product .onsale{';
	$lawyer_lite_custom_css .='padding-top: '.esc_attr($lawyer_lite_sale_padding_top).'px; padding-bottom: '.esc_attr($lawyer_lite_sale_padding_top).'px !important;';
	$lawyer_lite_custom_css .='}';

	// product sale padding left/right
	$lawyer_lite_sale_padding_left = get_theme_mod('lawyer_lite_sale_padding_left', '');
	$lawyer_lite_custom_css .='.woocommerce ul.products li.product .onsale{';
	$lawyer_lite_custom_css .='padding-left: '.esc_attr($lawyer_lite_sale_padding_left).'px; padding-right: '.esc_attr($lawyer_lite_sale_padding_left).'px;';
	$lawyer_lite_custom_css .='}';

	// product sale margin top/bottom
	$lawyer_lite_sale_margin_top = get_theme_mod('lawyer_lite_sale_margin_top', '');
	$lawyer_lite_custom_css .='.woocommerce ul.products li.product .onsale{';
	$lawyer_lite_custom_css .='margin-top: '.esc_attr($lawyer_lite_sale_margin_top).'px !important; margin-bottom: '.esc_attr($lawyer_lite_sale_margin_top).'px !important;';
	$lawyer_lite_custom_css .='}';

	// product sale margin left/right
	$lawyer_lite_sale_margin_left = get_theme_mod('lawyer_lite_sale_margin_left', '');
	$lawyer_lite_custom_css .='.woocommerce ul.products li.product .onsale{';
	$lawyer_lite_custom_css .='margin-left: '.esc_attr($lawyer_lite_sale_margin_left).'px !important; margin-right: '.esc_attr($lawyer_lite_sale_margin_left).'px !important;';
	$lawyer_lite_custom_css .='}';

	// preloader background image
	$lawyer_lite_preloader_bg_image = get_theme_mod('lawyer_lite_preloader_bg_image');
	if($lawyer_lite_preloader_bg_image != false){
		$lawyer_lite_custom_css .='#loader-wrapper .loader-section, #loader-wrapper{';
			$lawyer_lite_custom_css .='background: url('.esc_attr($lawyer_lite_preloader_bg_image).'); background-size: cover;';
		$lawyer_lite_custom_css .='}';
	}

	// preloader background option
	$lawyer_lite_loader_background_color_first = get_theme_mod('lawyer_lite_loader_background_color_first');
	$lawyer_lite_custom_css .='#loader-wrapper .loader-section, #loader-wrapper{';
		$lawyer_lite_custom_css .='background-color: '.esc_attr($lawyer_lite_loader_background_color_first).';';
	$lawyer_lite_custom_css .='} ';

	// breadcrumb color
	$lawyer_lite_breadcrumb_color = get_theme_mod('lawyer_lite_breadcrumb_color');
	$lawyer_lite_custom_css .='.bradcrumbs a, .bradcrumbs span{';
	$lawyer_lite_custom_css .='color: '.esc_attr($lawyer_lite_breadcrumb_color).';';
	$lawyer_lite_custom_css .='} ';

	// breadcrumb bg color
	$lawyer_lite_breadcrumb_bg_color = get_theme_mod('lawyer_lite_breadcrumb_bg_color');
	$lawyer_lite_custom_css .='.bradcrumbs a, .bradcrumbs span{';
	$lawyer_lite_custom_css .='background-color: '.esc_attr($lawyer_lite_breadcrumb_bg_color).';';
	$lawyer_lite_custom_css .='border-color: '.esc_attr($lawyer_lite_breadcrumb_bg_color).';';
	$lawyer_lite_custom_css .='} ';

	// fixed header padding option
	$lawyer_lite_sticky_header_padding_settings = get_theme_mod('lawyer_lite_sticky_header_padding_settings', 0);
	$lawyer_lite_custom_css .='.page-template-custom-front-page .fixed-header #header{';
		$lawyer_lite_custom_css .='padding: '.esc_attr($lawyer_lite_sticky_header_padding_settings).'px;';
	$lawyer_lite_custom_css .='}';
	$lawyer_lite_custom_css .='.page-template-custom-front-page .fixed-header{';
		$lawyer_lite_custom_css .='padding: 0 !important;';
	$lawyer_lite_custom_css .='}';
	$lawyer_lite_custom_css .='.fixed-header{';
		$lawyer_lite_custom_css .='padding: '.esc_attr($lawyer_lite_sticky_header_padding_settings).'px;';
	$lawyer_lite_custom_css .='}';

	// woocommerce Product Navigation
	$lawyer_lite_products_navigation = get_theme_mod('lawyer_lite_products_navigation', 'Yes');
	if($lawyer_lite_products_navigation == 'No'){
		$lawyer_lite_custom_css .='.woocommerce nav.woocommerce-pagination{';
			$lawyer_lite_custom_css .='display: none;';
		$lawyer_lite_custom_css .='}';
	}

	// featured image setting
	$lawyer_lite_featured_img_border_radius = get_theme_mod('lawyer_lite_featured_img_border_radius', 0);
	$lawyer_lite_custom_css .='.our-services img{';
		$lawyer_lite_custom_css .='border-radius: '.esc_attr($lawyer_lite_featured_img_border_radius).'px;';
	$lawyer_lite_custom_css .='}';

	$lawyer_lite_featured_img_box_shadow = get_theme_mod('lawyer_lite_featured_img_box_shadow',0);
	$lawyer_lite_custom_css .='.our-services img{';
		$lawyer_lite_custom_css .='box-shadow: '.esc_attr($lawyer_lite_featured_img_box_shadow).'px '.esc_attr($lawyer_lite_featured_img_box_shadow).'px '.esc_attr($lawyer_lite_featured_img_box_shadow).'px #ccc;';
	$lawyer_lite_custom_css .='}';

	// featured image setting
	$lawyer_lite_img_border_radius_grid_post = get_theme_mod('lawyer_lite_img_border_radius_grid_post', 0);
	$lawyer_lite_custom_css .='.our-services .grid-box img{';
		$lawyer_lite_custom_css .='border-radius: '.esc_attr($lawyer_lite_img_border_radius_grid_post).'px;';
	$lawyer_lite_custom_css .='}';

	// featured image dimention
	$lawyer_lite_blog_image_dimension = get_theme_mod('lawyer_lite_blog_image_dimension', 'default');
	$lawyer_lite_feature_image_custom_width = get_theme_mod('lawyer_lite_feature_image_custom_width');
	$lawyer_lite_feature_image_custom_height = get_theme_mod('lawyer_lite_feature_image_custom_height');
	if($lawyer_lite_blog_image_dimension == 'custom'){
		$lawyer_lite_custom_css .='.box-image img{';
			$lawyer_lite_custom_css .='width: '.esc_attr($lawyer_lite_feature_image_custom_width).'px!important; height: '.esc_attr($lawyer_lite_feature_image_custom_height).'px!important;';
		$lawyer_lite_custom_css .='}';
	}

	//First Cap (Blog Post)
	$lawyer_lite_show_first_caps = get_theme_mod('lawyer_lite_show_first_caps', 'false');
	if($lawyer_lite_show_first_caps == 'true' ){
	$lawyer_lite_custom_css .='.page-box .entry-content p:nth-of-type(1)::first-letter{';
	$lawyer_lite_custom_css .=' font-size: 55px; font-weight: 600;';
	$lawyer_lite_custom_css .=' margin-right: 6px;';
	$lawyer_lite_custom_css .=' line-height: 1;';
	$lawyer_lite_custom_css .='}';
	}elseif($lawyer_lite_show_first_caps == 'false' ){
	$lawyer_lite_custom_css .='.page-box .entry-content p:nth-of-type(1)::first-letter {';
	$lawyer_lite_custom_css .='display: none;';
	$lawyer_lite_custom_css .='}';
	}

	//First Cap (Single Post)
	$lawyer_lite_single_post_first_caps = get_theme_mod('lawyer_lite_single_post_first_caps', 'false');
	if($lawyer_lite_single_post_first_caps == 'true' ){
	$lawyer_lite_custom_css .='.page-box-single .new-text .entry-content p:nth-of-type(1)::first-letter{';
	$lawyer_lite_custom_css .=' font-size: 55px; font-weight: 600;';
	$lawyer_lite_custom_css .=' margin-right: 6px;';
	$lawyer_lite_custom_css .=' line-height: 1;';
	$lawyer_lite_custom_css .='}';
	}elseif($lawyer_lite_single_post_first_caps == 'false' ){
	$lawyer_lite_custom_css .='.page-box-single .new-text .entry-content p:nth-of-type(1)::first-letter {';
	$lawyer_lite_custom_css .='display: none;';
	$lawyer_lite_custom_css .='}';
	}

	// slider top and bottom padding
	$lawyer_lite_top_bottom_slider_content_space = get_theme_mod('lawyer_lite_top_bottom_slider_content_space');
	$lawyer_lite_left_right_slider_content_space = get_theme_mod('lawyer_lite_left_right_slider_content_space');
	$lawyer_lite_custom_css .='#slider .inner_carousel, #slider .inner_carousel h1, #slider .inner_carousel p, #slider .consultant{';
		$lawyer_lite_custom_css .='top: '.esc_attr($lawyer_lite_top_bottom_slider_content_space).'% !important; bottom: '.esc_attr($lawyer_lite_top_bottom_slider_content_space).'% !important;left: '.esc_attr($lawyer_lite_left_right_slider_content_space).'%;right: '.esc_attr($lawyer_lite_left_right_slider_content_space).'%;';
	$lawyer_lite_custom_css .='}';

	/*------ Footer background css -------*/
	$lawyer_lite_copyright_bg_color_settings = get_theme_mod('lawyer_lite_copyright_bg_color_settings');
	if($lawyer_lite_copyright_bg_color_settings != false){
		$lawyer_lite_custom_css .='.copyright{';
			$lawyer_lite_custom_css .='background-color: '.esc_attr($lawyer_lite_copyright_bg_color_settings).';';
		$lawyer_lite_custom_css .='}';
	}

	/*------------- Navigation Menu Font Size ------------------*/

	// Menu Text Transform
	$lawyer_lite_theme_lay = get_theme_mod( 'lawyer_lite_text_tranform_menu','Uppercase');
    if($lawyer_lite_theme_lay == 'Uppercase'){
		$lawyer_lite_custom_css .='.primary-navigation a{';
			$lawyer_lite_custom_css .='text-transform: uppercase;';
		$lawyer_lite_custom_css .='}';
	}else if($lawyer_lite_theme_lay == 'Lowercase'){
		$lawyer_lite_custom_css .='.primary-navigation a{';
			$lawyer_lite_custom_css .='text-transform: lowercase;';
		$lawyer_lite_custom_css .='}';
	}
	else if($lawyer_lite_theme_lay == 'Capitalize'){
		$lawyer_lite_custom_css .='.primary-navigation a{';
			$lawyer_lite_custom_css .='text-transform: capitalize;';
		$lawyer_lite_custom_css .='}';
	}

	// font size
	$lawyer_lite_menu_font_size = get_theme_mod('lawyer_lite_menu_font_size');{
		$lawyer_lite_custom_css .='.primary-navigation a, .primary-navigation ul ul a, .sf-arrows .sf-with-ul:after{';
			$lawyer_lite_custom_css .='font-size: '.esc_attr($lawyer_lite_menu_font_size).'px;';
		$lawyer_lite_custom_css .='}';
	}

	// font weight
	$lawyer_lite_menu_weight = get_theme_mod('lawyer_lite_menu_weight');{
		$lawyer_lite_custom_css .='.primary-navigation a, .primary-navigation ul ul a, .sf-arrows .sf-with-ul:after, #menu-sidebar .primary-navigation a{';
			$lawyer_lite_custom_css .='font-weight: '.esc_attr($lawyer_lite_menu_weight).';';
		$lawyer_lite_custom_css .='}';
	}

	// font size
	$lawyer_lite_menu_padding = get_theme_mod('lawyer_lite_menu_padding');{
		$lawyer_lite_custom_css .='.primary-navigation ul li{';
			$lawyer_lite_custom_css .='padding: '.esc_attr($lawyer_lite_menu_padding).'px;';
		$lawyer_lite_custom_css .='}';
	}

	// Menu hover effect
	$lawyer_lite_menus_item = get_theme_mod( 'lawyer_lite_menus_item_style','None');
    if($lawyer_lite_menus_item == 'None'){
		$lawyer_lite_custom_css .='.primary-navigation ul a{';
			$lawyer_lite_custom_css .='';
		$lawyer_lite_custom_css .='}';
	}else if($lawyer_lite_menus_item == 'Zoom In'){
		$lawyer_lite_custom_css .='.primary-navigation ul a:hover{';
			$lawyer_lite_custom_css .='transition: all 0.3s ease-in-out !important; transform: scale(1.2) !important;';
		$lawyer_lite_custom_css .='}';
	}

	// Menu Color Option
	$lawyer_lite_menu_color_settings = get_theme_mod('lawyer_lite_menu_color_settings');
	$lawyer_lite_custom_css .='.primary-navigation ul li a{';
		$lawyer_lite_custom_css .='color: '.esc_attr($lawyer_lite_menu_color_settings).';';
	$lawyer_lite_custom_css .='} ';

	// Menu Hover Color Option
	$lawyer_lite_menu_hover_color_settings = get_theme_mod('lawyer_lite_menu_hover_color_settings');
	$lawyer_lite_custom_css .='.primary-navigation ul li a:hover {';
		$lawyer_lite_custom_css .='color: '.esc_attr($lawyer_lite_menu_hover_color_settings).';';
	$lawyer_lite_custom_css .='} ';

	// Submenu Color Option
	$lawyer_lite_submenu_color_settings = get_theme_mod('lawyer_lite_submenu_color_settings');
	$lawyer_lite_custom_css .='.primary-navigation ul.sub-menu li a, .primary-navigation ul.children li a {';
		$lawyer_lite_custom_css .='color: '.esc_attr($lawyer_lite_submenu_color_settings).';';
	$lawyer_lite_custom_css .='} ';

	// Submenu Hover Color Option
	$lawyer_lite_submenu_hover_color_settings = get_theme_mod('lawyer_lite_submenu_hover_color_settings');
	$lawyer_lite_custom_css .='.primary-navigation ul.sub-menu li a:hover, .primary-navigation ul.children li a:hover {';
	$lawyer_lite_custom_css .='color: '.esc_attr($lawyer_lite_submenu_hover_color_settings).';';
	$lawyer_lite_custom_css .='} ';

	// site tagline color
	$lawyer_lite_site_tagline_color = get_theme_mod('lawyer_lite_site_tagline_color');
	$lawyer_lite_custom_css .='.logo p {';
		$lawyer_lite_custom_css .='color: '.esc_attr($lawyer_lite_site_tagline_color).' !important;';
	$lawyer_lite_custom_css .='}';

	// site title color
	$lawyer_lite_site_title_color = get_theme_mod('lawyer_lite_site_title_color');
	$lawyer_lite_custom_css .='.site-title a{';
		$lawyer_lite_custom_css .='color: '.esc_attr($lawyer_lite_site_title_color).' !important;';
	$lawyer_lite_custom_css .='}';

	// site top-bottom logo padding 
	$lawyer_lite_logo_padding_top = get_theme_mod('lawyer_lite_logo_padding_top', '');
	$lawyer_lite_custom_css .='.logo{';
	$lawyer_lite_custom_css .='padding-top: '.esc_attr($lawyer_lite_logo_padding_top).'px !important; padding-bottom: '.esc_attr($lawyer_lite_logo_padding_top).'px !important;';
	$lawyer_lite_custom_css .='}';

	// site left-right logo padding 
	$lawyer_lite_logo_padding_left = get_theme_mod('lawyer_lite_logo_padding_left', '');
	$lawyer_lite_custom_css .='.logo{';
	$lawyer_lite_custom_css .='padding-left: '.esc_attr($lawyer_lite_logo_padding_left).'px !important; padding-right: '.esc_attr($lawyer_lite_logo_padding_left).'px !important;';
	$lawyer_lite_custom_css .='}';

	// site top-bottom logo margin 
	$lawyer_lite_logo_margin_top = get_theme_mod('lawyer_lite_logo_margin_top', '');
	$lawyer_lite_custom_css .='.logo{';
	$lawyer_lite_custom_css .='margin-top: '.esc_attr($lawyer_lite_logo_margin_top).'px !important; margin-bottom: '.esc_attr($lawyer_lite_logo_margin_top).'px !important;';
	$lawyer_lite_custom_css .='}';

	// site left-right logo margin
	$lawyer_lite_logo_margin_left = get_theme_mod('lawyer_lite_logo_margin_left', '');
	$lawyer_lite_custom_css .='.logo{';
	$lawyer_lite_custom_css .='margin-left: '.esc_attr($lawyer_lite_logo_margin_left).'px !important; margin-right: '.esc_attr($lawyer_lite_logo_margin_left).'px !important;';
	$lawyer_lite_custom_css .='}';

	// responsive menu alignment
	$lawyer_lite_button_alignment = get_theme_mod('lawyer_lite_button_alignment');
	if($lawyer_lite_button_alignment != false){
		$lawyer_lite_custom_css .='.toggle-menu.responsive-menu{';
			$lawyer_lite_custom_css .='text-align: '.esc_attr($lawyer_lite_button_alignment).';';
		$lawyer_lite_custom_css .='}';
	} 

	// toggle button color 
	$lawyer_lite_taggle_menu_bg_color_settings = get_theme_mod('lawyer_lite_taggle_menu_bg_color_settings', '');
	$lawyer_lite_custom_css .='.toggle-menu i {';
	$lawyer_lite_custom_css .='background-color:'.esc_attr($lawyer_lite_taggle_menu_bg_color_settings).'';
	$lawyer_lite_custom_css .='}';

	// single post image setting
	$lawyer_lite_single_post_img_border_radius = get_theme_mod('lawyer_lite_single_post_img_border_radius', 0);
	$lawyer_lite_custom_css .='.page-box-single .feature-box img{';
		$lawyer_lite_custom_css .='border-radius: '.esc_attr($lawyer_lite_single_post_img_border_radius).'px;';
	$lawyer_lite_custom_css .='}';

	$lawyer_lite_single_post_img_box_shadow = get_theme_mod('lawyer_lite_single_post_img_box_shadow',0);
	$lawyer_lite_custom_css .='.page-box-single .feature-box img{';
		$lawyer_lite_custom_css .='box-shadow: '.esc_attr($lawyer_lite_single_post_img_box_shadow).'px '.esc_attr($lawyer_lite_single_post_img_box_shadow).'px '.esc_attr($lawyer_lite_single_post_img_box_shadow).'px #ccc;';
	$lawyer_lite_custom_css .='}';

	/*----Comment title text----*/
	$lawyer_lite_title_comment_form = get_theme_mod('
		lawyer_lite_title_comment_form', 'Leave a Reply');
	if($lawyer_lite_title_comment_form == ''){
	$lawyer_lite_custom_css .='#comments h2#reply-title {';
	$lawyer_lite_custom_css .='display: none;';
	$lawyer_lite_custom_css .='}';
	}

	/*----Comment button text----*/
	$lawyer_lite_comment_form_button_content = get_theme_mod('lawyer_lite_comment_form_button_content', 'Post Comment');
	if($lawyer_lite_comment_form_button_content == ''){
	$lawyer_lite_custom_css .='#comments p.form-submit {';
	$lawyer_lite_custom_css .='display: none;';
	$lawyer_lite_custom_css .='}';
	}

	/*---- Comment form ----*/
	$lawyer_lite_comment_width = get_theme_mod('lawyer_lite_comment_width', '100');
	$lawyer_lite_custom_css .='#comments textarea{';
	$lawyer_lite_custom_css .=' width:'.esc_attr($lawyer_lite_comment_width).'%;';
	$lawyer_lite_custom_css .='}';



