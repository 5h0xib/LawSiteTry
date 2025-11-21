<?php
/**
 * Lawyer Lite Theme Customizer
 *
 * @package lawyer-lite
 */

/**
 * Add postMessage support for site title and description for the Theme Customizer.
 *
 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
 */

function lawyer_lite_customize_register( $wp_customize ) {	

	load_template( trailingslashit( get_template_directory() ) . '/inc/icon-changer.php' );

	//Selective Refresh
	$wp_customize->selective_refresh->add_partial( 'blogname', array(
		'selector' => '.logo .site-title a',
	 	'render_callback' => 'lawyer_lite_customize_partial_blogname',
	));

	$wp_customize->selective_refresh->add_partial( 'blogdescription', array(
		'selector' => 'p.site-description',
		'render_callback' => 'lawyer_lite_customize_partial_blogdescription',
	));

	//add home page setting pannel
	$wp_customize->add_panel( 'lawyer_lite_panel_id', array(
	    'priority' => 12,
	    'capability' => 'edit_theme_options',
	    'theme_supports' => '',
	    'title' => __( 'Theme Settings', 'lawyer-lite' ),
	    'description' => __( 'Description of what this panel does.', 'lawyer-lite' ),
	) );

	// font array
	$lawyer_lite_font_array = array(
        '' => 'No Fonts',
        'Abril Fatface' => 'Abril Fatface',
        'Acme' => 'Acme',
        'Anton' => 'Anton',
        'Architects Daughter' => 'Architects Daughter',
        'Arimo' => 'Arimo',
        'Arsenal' => 'Arsenal', 
        'Arvo' => 'Arvo',
        'Alegreya' => 'Alegreya',
        'Alfa Slab One' => 'Alfa Slab One',
        'Averia Serif Libre' => 'Averia Serif Libre',
        'Bangers' => 'Bangers', 
        'Boogaloo' => 'Boogaloo',
        'Bad Script' => 'Bad Script',
        'Bitter' => 'Bitter',
        'Bree Serif' => 'Bree Serif',
        'BenchNine' => 'BenchNine', 
        'Cabin' => 'Cabin', 
        'Cardo' => 'Cardo',
        'Courgette' => 'Courgette',
        'Coming Soon' => 'Coming Soon',
        'Cherry Swash' => 'Cherry Swash',
        'Cormorant Garamond' => 'Cormorant Garamond',
        'Crimson Text' => 'Crimson Text',
        'Cuprum' => 'Cuprum', 
        'Cookie' => 'Cookie', 
        'Chewy' => 'Chewy', 
        'Days One' => 'Days One', 
        'Dosis' => 'Dosis',
        'Droid Sans' => 'Droid Sans',
        'Economica' => 'Economica',
        'Fredoka One' => 'Fredoka One',
        'Fjalla One' => 'Fjalla One',
        'Francois One' => 'Francois One',
        'Frank Ruhl Libre' => 'Frank Ruhl Libre',
        'Gloria Hallelujah' => 'Gloria Hallelujah',
        'Great Vibes' => 'Great Vibes',
        'Handlee' => 'Handlee', 
        'Hammersmith One' => 'Hammersmith One',
        'Inconsolata' => 'Inconsolata', 
        'Indie Flower' => 'Indie Flower', 
        'IM Fell English SC' => 'IM Fell English SC', 
        'Julius Sans One' => 'Julius Sans One',
        'Josefin Slab' => 'Josefin Slab', 
        'Josefin Sans' => 'Josefin Sans', 
        'Kanit' => 'Kanit', 
        'Lobster' => 'Lobster', 
        'Lato' => 'Lato',
        'Lora' => 'Lora', 
        'Libre Baskerville' =>'Libre Baskerville',
        'Lobster Two' => 'Lobster Two',
        'Merriweather' =>'Merriweather', 
        'Monda' => 'Monda',
        'Montserrat' => 'Montserrat',
        'Muli' => 'Muli', 
        'Marck Script' => 'Marck Script',
        'Noto Serif' => 'Noto Serif',
        'Noto Sans' => 'Noto Sans',
        'Open Sans' => 'Open Sans', 
        'Overpass' => 'Overpass',
        'Overpass Mono' => 'Overpass Mono',
        'Oxygen' => 'Oxygen', 
        'Orbitron' => 'Orbitron', 
        'Patua One' => 'Patua One', 
        'Pacifico' => 'Pacifico',
        'Padauk' => 'Padauk', 
        'Playball' => 'Playball',
        'Playfair Display' => 'Playfair Display', 
        'PT Sans' => 'PT Sans',
        'Philosopher' => 'Philosopher',
        'Permanent Marker' => 'Permanent Marker',
        'Poiret One' => 'Poiret One', 
        'Poppins' => 'Poppins',
        'Quicksand' => 'Quicksand', 
        'Quattrocento Sans' => 'Quattrocento Sans', 
        'Raleway' => 'Raleway', 
        'Rubik' => 'Rubik', 
        'Rokkitt' => 'Rokkitt', 
        'Roboto' => 'Roboto',
        'Roboto Condensed' => 'Roboto Condensed',
        'Russo One' => 'Russo One', 
        'Righteous' => 'Righteous', 
        'Slabo' => 'Slabo', 
        'Satisfy' => 'Satisfy',
        'Source Sans Pro' => 'Source Sans Pro', 
        'Shadows Into Light Two' =>'Shadows Into Light Two', 
        'Shadows Into Light' => 'Shadows Into Light', 
        'Sacramento' => 'Sacramento', 
        'Shrikhand' => 'Shrikhand', 
        'Tangerine' => 'Tangerine',
        'Unica One' => 'Unica One',
        'Ubuntu' => 'Ubuntu', 
        'VT323' => 'VT323', 
        'Varela Round' => 'Varela Round', 
        'Vampiro One' => 'Vampiro One',
        'Vollkorn' => 'Vollkorn',
        'Volkhov' => 'Volkhov', 
        'Yanone Kaffeesatz' => 'Yanone Kaffeesatz'
    );

	//Typography
	$wp_customize->add_section( 'lawyer_lite_typography', array(
    	'title'      => __( 'Typography', 'lawyer-lite' ),
		'priority'   => 30,
		'panel' => 'lawyer_lite_panel_id'
	) );

	$wp_customize->add_setting('lawyer_lite_typography_premium_info',array(
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('lawyer_lite_typography_premium_info',array(
		'type'=> 'hidden',
		'description' => "<p>". esc_html__('Upgrade to premium for more features.','lawyer-lite') ."</p><a target='_blank' href='". esc_url(LAWYER_LITE_BUY_NOW) ." '>". esc_html__('Upgrade to Pro','lawyer-lite') ."</a>",
		'section'=> 'lawyer_lite_typography'
	));
	
	// This is Paragraph Color picker setting
	$wp_customize->add_setting( 'lawyer_lite_paragraph_color', array(
		'default' => '',
		'sanitize_callback'	=> 'sanitize_hex_color'
	));
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'lawyer_lite_paragraph_color', array(
		'label' => __('Paragraph Color', 'lawyer-lite'),
		'section' => 'lawyer_lite_typography',
		'settings' => 'lawyer_lite_paragraph_color',
	)));

	//This is Paragraph FontFamily picker setting
	$wp_customize->add_setting('lawyer_lite_paragraph_font_family',array(
	  'default' => '',
	  'capability' => 'edit_theme_options',
	  'sanitize_callback' => 'lawyer_lite_sanitize_choices'
	));
	$wp_customize->add_control(
	    'lawyer_lite_paragraph_font_family', array(
	    'section'  => 'lawyer_lite_typography',
	    'label'    => __( 'Paragraph Fonts','lawyer-lite'),
	    'type'     => 'select',
	    'choices'  => $lawyer_lite_font_array,
	));

	$wp_customize->add_setting('lawyer_lite_paragraph_font_size',array(
		'default'	=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('lawyer_lite_paragraph_font_size',array(
		'label'	=> __('Paragraph Font Size','lawyer-lite'),
		'section'	=> 'lawyer_lite_typography',
		'setting'	=> 'lawyer_lite_paragraph_font_size',
		'type'	=> 'text'
	));

	// This is "a" Tag Color picker setting
	$wp_customize->add_setting( 'lawyer_lite_atag_color', array(
		'default' => '',
		'sanitize_callback'	=> 'sanitize_hex_color'
	));
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'lawyer_lite_atag_color', array(
		'label' => __('"a" Tag Color', 'lawyer-lite'),
		'section' => 'lawyer_lite_typography',
		'settings' => 'lawyer_lite_atag_color',
	)));

	//This is "a" Tag FontFamily picker setting
	$wp_customize->add_setting('lawyer_lite_atag_font_family',array(
	  'default' => '',
	  'capability' => 'edit_theme_options',
	  'sanitize_callback' => 'lawyer_lite_sanitize_choices'
	));
	$wp_customize->add_control(
	    'lawyer_lite_atag_font_family', array(
	    'section'  => 'lawyer_lite_typography',
	    'label'    => __( '"a" Tag Fonts','lawyer-lite'),
	    'type'     => 'select',
	    'choices'  => $lawyer_lite_font_array,
	));

	// This is "a" Tag Color picker setting
	$wp_customize->add_setting( 'lawyer_lite_li_color', array(
		'default' => '',
		'sanitize_callback'	=> 'sanitize_hex_color'
	));
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'lawyer_lite_li_color', array(
		'label' => __('"li" Tag Color', 'lawyer-lite'),
		'section' => 'lawyer_lite_typography',
		'settings' => 'lawyer_lite_li_color',
	)));

	//This is "li" Tag FontFamily picker setting
	$wp_customize->add_setting('lawyer_lite_li_font_family',array(
	  'default' => '',
	  'capability' => 'edit_theme_options',
	  'sanitize_callback' => 'lawyer_lite_sanitize_choices'
	));
	$wp_customize->add_control(
	    'lawyer_lite_li_font_family', array(
	    'section'  => 'lawyer_lite_typography',
	    'label'    => __( '"li" Tag Fonts','lawyer-lite'),
	    'type'     => 'select',
	    'choices'  => $lawyer_lite_font_array,
	));

	// This is H1 Color picker setting
	$wp_customize->add_setting( 'lawyer_lite_h1_color', array(
		'default' => '',
		'sanitize_callback'	=> 'sanitize_hex_color'
	));
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'lawyer_lite_h1_color', array(
		'label' => __('H1 Color', 'lawyer-lite'),
		'section' => 'lawyer_lite_typography',
		'settings' => 'lawyer_lite_h1_color',
	)));

	//This is H1 FontFamily picker setting
	$wp_customize->add_setting('lawyer_lite_h1_font_family',array(
	  'default' => '',
	  'capability' => 'edit_theme_options',
	  'sanitize_callback' => 'lawyer_lite_sanitize_choices'
	));
	$wp_customize->add_control(
	    'lawyer_lite_h1_font_family', array(
	    'section'  => 'lawyer_lite_typography',
	    'label'    => __( 'H1 Fonts','lawyer-lite'),
	    'type'     => 'select',
	    'choices'  => $lawyer_lite_font_array,
	));

	//This is H1 FontSize setting
	$wp_customize->add_setting('lawyer_lite_h1_font_size',array(
		'default'	=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('lawyer_lite_h1_font_size',array(
		'label'	=> __('H1 Font Size','lawyer-lite'),
		'section'	=> 'lawyer_lite_typography',
		'setting'	=> 'lawyer_lite_h1_font_size',
		'type'	=> 'text'
	));

	// This is H2 Color picker setting
	$wp_customize->add_setting( 'lawyer_lite_h2_color', array(
		'default' => '',
		'sanitize_callback'	=> 'sanitize_hex_color'
	));
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'lawyer_lite_h2_color', array(
		'label' => __('h2 Color', 'lawyer-lite'),
		'section' => 'lawyer_lite_typography',
		'settings' => 'lawyer_lite_h2_color',
	)));

	//This is H2 FontFamily picker setting
	$wp_customize->add_setting('lawyer_lite_h2_font_family',array(
	  'default' => '',
	  'capability' => 'edit_theme_options',
	  'sanitize_callback' => 'lawyer_lite_sanitize_choices'
	));
	$wp_customize->add_control(
	    'lawyer_lite_h2_font_family', array(
	    'section'  => 'lawyer_lite_typography',
	    'label'    => __( 'h2 Fonts','lawyer-lite'),
	    'type'     => 'select',
	    'choices'  => $lawyer_lite_font_array,
	));

	//This is H2 FontSize setting
	$wp_customize->add_setting('lawyer_lite_h2_font_size',array(
		'default'	=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('lawyer_lite_h2_font_size',array(
		'label'	=> __('h2 Font Size','lawyer-lite'),
		'section'	=> 'lawyer_lite_typography',
		'setting'	=> 'lawyer_lite_h2_font_size',
		'type'	=> 'text'
	));

	// This is H3 Color picker setting
	$wp_customize->add_setting( 'lawyer_lite_h3_color', array(
		'default' => '',
		'sanitize_callback'	=> 'sanitize_hex_color'
	));
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'lawyer_lite_h3_color', array(
		'label' => __('h3 Color', 'lawyer-lite'),
		'section' => 'lawyer_lite_typography',
		'settings' => 'lawyer_lite_h3_color',
	)));

	//This is H3 FontFamily picker setting
	$wp_customize->add_setting('lawyer_lite_h3_font_family',array(
	  'default' => '',
	  'capability' => 'edit_theme_options',
	  'sanitize_callback' => 'lawyer_lite_sanitize_choices'
	));
	$wp_customize->add_control(
	    'lawyer_lite_h3_font_family', array(
	    'section'  => 'lawyer_lite_typography',
	    'label'    => __( 'h3 Fonts','lawyer-lite'),
	    'type'     => 'select',
	    'choices'  => $lawyer_lite_font_array,
	));

	//This is H3 FontSize setting
	$wp_customize->add_setting('lawyer_lite_h3_font_size',array(
		'default'	=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('lawyer_lite_h3_font_size',array(
		'label'	=> __('h3 Font Size','lawyer-lite'),
		'section'	=> 'lawyer_lite_typography',
		'setting'	=> 'lawyer_lite_h3_font_size',
		'type'	=> 'text'
	));

	// This is H4 Color picker setting
	$wp_customize->add_setting( 'lawyer_lite_h4_color', array(
		'default' => '',
		'sanitize_callback'	=> 'sanitize_hex_color'
	));
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'lawyer_lite_h4_color', array(
		'label' => __('h4 Color', 'lawyer-lite'),
		'section' => 'lawyer_lite_typography',
		'settings' => 'lawyer_lite_h4_color',
	)));

	//This is H4 FontFamily picker setting
	$wp_customize->add_setting('lawyer_lite_h4_font_family',array(
	  'default' => '',
	  'capability' => 'edit_theme_options',
	  'sanitize_callback' => 'lawyer_lite_sanitize_choices'
	));
	$wp_customize->add_control(
	    'lawyer_lite_h4_font_family', array(
	    'section'  => 'lawyer_lite_typography',
	    'label'    => __( 'h4 Fonts','lawyer-lite'),
	    'type'     => 'select',
	    'choices'  => $lawyer_lite_font_array,
	));

	//This is H4 FontSize setting
	$wp_customize->add_setting('lawyer_lite_h4_font_size',array(
		'default'	=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('lawyer_lite_h4_font_size',array(
		'label'	=> __('h4 Font Size','lawyer-lite'),
		'section'	=> 'lawyer_lite_typography',
		'setting'	=> 'lawyer_lite_h4_font_size',
		'type'	=> 'text'
	));

	// This is H5 Color picker setting
	$wp_customize->add_setting( 'lawyer_lite_h5_color', array(
		'default' => '',
		'sanitize_callback'	=> 'sanitize_hex_color'
	));
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'lawyer_lite_h5_color', array(
		'label' => __('h5 Color', 'lawyer-lite'),
		'section' => 'lawyer_lite_typography',
		'settings' => 'lawyer_lite_h5_color',
	)));

	//This is H5 FontFamily picker setting
	$wp_customize->add_setting('lawyer_lite_h5_font_family',array(
	  'default' => '',
	  'capability' => 'edit_theme_options',
	  'sanitize_callback' => 'lawyer_lite_sanitize_choices'
	));
	$wp_customize->add_control(
	    'lawyer_lite_h5_font_family', array(
	    'section'  => 'lawyer_lite_typography',
	    'label'    => __( 'h5 Fonts','lawyer-lite'),
	    'type'     => 'select',
	    'choices'  => $lawyer_lite_font_array,
	));

	//This is H5 FontSize setting
	$wp_customize->add_setting('lawyer_lite_h5_font_size',array(
		'default'	=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('lawyer_lite_h5_font_size',array(
		'label'	=> __('h5 Font Size','lawyer-lite'),
		'section'	=> 'lawyer_lite_typography',
		'setting'	=> 'lawyer_lite_h5_font_size',
		'type'	=> 'text'
	));

	// This is H6 Color picker setting
	$wp_customize->add_setting( 'lawyer_lite_h6_color', array(
		'default' => '',
		'sanitize_callback'	=> 'sanitize_hex_color'
	));
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'lawyer_lite_h6_color', array(
		'label' => __('h6 Color', 'lawyer-lite'),
		'section' => 'lawyer_lite_typography',
		'settings' => 'lawyer_lite_h6_color',
	)));

	//This is H6 FontFamily picker setting
	$wp_customize->add_setting('lawyer_lite_h6_font_family',array(
	  'default' => '',
	  'capability' => 'edit_theme_options',
	  'sanitize_callback' => 'lawyer_lite_sanitize_choices'
	));
	$wp_customize->add_control(
	    'lawyer_lite_h6_font_family', array(
	    'section'  => 'lawyer_lite_typography',
	    'label'    => __( 'h6 Fonts','lawyer-lite'),
	    'type'     => 'select',
	    'choices'  => $lawyer_lite_font_array,
	));

	//This is H6 FontSize setting
	$wp_customize->add_setting('lawyer_lite_h6_font_size',array(
		'default'	=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('lawyer_lite_h6_font_size',array(
		'label'	=> __('h6 Font Size','lawyer-lite'),
		'section'	=> 'lawyer_lite_typography',
		'setting'	=> 'lawyer_lite_h6_font_size',
		'type'	=> 'text'
	));

	$wp_customize->add_setting('lawyer_lite_background_skin_mode',array(
        'default' => 'Transparent Background',
  		'sanitize_callback' => 'lawyer_lite_sanitize_choices'
	));
	$wp_customize->add_control('lawyer_lite_background_skin_mode',array(
        'type' => 'select',
        'label' => __('Background Type','lawyer-lite'),
        'section' => 'background_image',
        'choices' => array(
            'With Background' => __('With Background','lawyer-lite'),
            'Transparent Background' => __('Transparent Background','lawyer-lite'),
        ),
	) );

	// woocommerce section
	$wp_customize->add_section('lawyer_lite_woocommerce_settings', array(
		'title'    => __('WooCommerce Settings', 'lawyer-lite'),
		'priority' => null,
		'panel'    => 'woocommerce',
	));

   $wp_customize->add_setting( 'lawyer_lite_shop_page_sidebar',array(
		'default' => false,
		'sanitize_callback'	=> 'lawyer_lite_sanitize_checkbox'
   ) );
   $wp_customize->add_control('lawyer_lite_shop_page_sidebar',array(
    	'type' => 'checkbox',
       	'label' => __('Show / Hide Woocommerce Page Sidebar','lawyer-lite'),
		'section' => 'lawyer_lite_woocommerce_settings'
   ));

   // shop page sidebar alignment
   $wp_customize->add_setting('lawyer_lite_shop_page_layout', array(
		'default'           => 'Right Sidebar',
		'sanitize_callback' => 'lawyer_lite_sanitize_choices',
	));
	$wp_customize->add_control('lawyer_lite_shop_page_layout',array(
		'type'           => 'radio',
		'label'          => __('Shop Page layout', 'lawyer-lite'),
		'section'        => 'lawyer_lite_woocommerce_settings',
		'choices'        => array(
			'Left Sidebar'  => __('Left Sidebar', 'lawyer-lite'),
			'Right Sidebar' => __('Right Sidebar', 'lawyer-lite'),
		),
	));

	$wp_customize->add_setting( 'lawyer_lite_wocommerce_single_page_sidebar',array(
		'default' => false,
		'sanitize_callback'	=> 'lawyer_lite_sanitize_checkbox'
    ) );
	$wp_customize->add_control('lawyer_lite_wocommerce_single_page_sidebar',array(
		'type' => 'checkbox',
			'label' => __('Show / Hide Single Product Page Sidebar','lawyer-lite'),
		'section' => 'lawyer_lite_woocommerce_settings'
	));
	
	// single product page sidebar alignment
    $wp_customize->add_setting('lawyer_lite_single_product_page_layout', array(
		'default'           => 'Right Sidebar',
		'sanitize_callback' => 'lawyer_lite_sanitize_choices',
	));
	$wp_customize->add_control('lawyer_lite_single_product_page_layout',array(
		'type'           => 'radio',
		'label'          => __('Single product Page layout', 'lawyer-lite'),
		'section'        => 'lawyer_lite_woocommerce_settings',
		'choices'        => array(
			'Left Sidebar'  => __('Left Sidebar', 'lawyer-lite'),
			'Right Sidebar' => __('Right Sidebar', 'lawyer-lite'),
		),
	));

	$wp_customize->add_setting('lawyer_lite_show_related_products',array(
       'default' => true,
       'sanitize_callback'	=> 'lawyer_lite_sanitize_checkbox'
    ));
    $wp_customize->add_control('lawyer_lite_show_related_products',array(
       'type' => 'checkbox',
       'label' => __('Show / Hide Related Product','lawyer-lite'),
       'section' => 'lawyer_lite_woocommerce_settings',
    ));

	$wp_customize->add_setting('lawyer_lite_show_wooproducts_border',array(
       'default' => true,
       'sanitize_callback'	=> 'lawyer_lite_sanitize_checkbox'
    ));
    $wp_customize->add_control('lawyer_lite_show_wooproducts_border',array(
       'type' => 'checkbox',
       'label' => __('Show / Hide Product Border','lawyer-lite'),
       'section' => 'lawyer_lite_woocommerce_settings',
    ));

    $wp_customize->add_setting( 'lawyer_lite_wooproducts_per_columns' , array(
		'default'           => 4,
		'transport'         => 'refresh',
  		'sanitize_callback' => 'lawyer_lite_sanitize_choices'
	) );
	$wp_customize->add_control( 'lawyer_lite_wooproducts_per_columns', array(
		'label'    => __( 'Display Product Per Columns', 'lawyer-lite' ),
		'section'  => 'lawyer_lite_woocommerce_settings',
		'type'     => 'select',
		'choices'  => array(
			'2' => '2',
			'3' => '3',
			'4' => '4',
			'5' => '5',
		),
	)  );

	$wp_customize->add_setting('lawyer_lite_wooproducts_per_page',array(
		'default'	=> 9,
		'sanitize_callback'	=> 'lawyer_lite_sanitize_float',
	));	
	$wp_customize->add_control('lawyer_lite_wooproducts_per_page',array(
		'label'	=> __('Display Product Per Page','lawyer-lite'),
		'section'	=> 'lawyer_lite_woocommerce_settings',
		'type'		=> 'number'
	));

	$wp_customize->add_setting( 'lawyer_lite_top_bottom_wooproducts_padding',array(
		'default' => 10,
		'sanitize_callback'	=> 'lawyer_lite_sanitize_float',
	));
	$wp_customize->add_control( 'lawyer_lite_top_bottom_wooproducts_padding',	array(
		'label' => esc_html__( 'Top Bottom Product Padding','lawyer-lite' ),
		'section' => 'lawyer_lite_woocommerce_settings',
		'input_attrs' => array(
			'min' => 0,
			'max' => 50,
			'step' => 1,
		),
		'type'		=> 'number'
	));

	$wp_customize->add_setting( 'lawyer_lite_left_right_wooproducts_padding',array(
		'default' => 10,
		'sanitize_callback'	=> 'lawyer_lite_sanitize_float',
	));
	$wp_customize->add_control( 'lawyer_lite_left_right_wooproducts_padding',	array(
		'label' => esc_html__( 'Right Left Product Padding','lawyer-lite' ),
		'section' => 'lawyer_lite_woocommerce_settings',
		'input_attrs' => array(
			'min' => 0,
			'max' => 50,
			'step' => 1,
		),
		'type'		=> 'number'
	));

	$wp_customize->add_setting( 'lawyer_lite_wooproducts_border_radius',array(
		'default' => 0,
		'sanitize_callback'    => 'lawyer_lite_sanitize_number_range',
	));
	$wp_customize->add_control('lawyer_lite_wooproducts_border_radius',array(
		'label' => esc_html__( 'Product Border Radius','lawyer-lite' ),
		'section' => 'lawyer_lite_woocommerce_settings',
		'input_attrs' => array(
			'min' => 0,
			'max' => 50,
			'step' => 1,
		),
		'type'		=> 'range'
	));

	$wp_customize->add_setting( 'lawyer_lite_wooproducts_box_shadow',array(
		'default' => 0,
		'sanitize_callback'    => 'lawyer_lite_sanitize_number_range',
	));
	$wp_customize->add_control('lawyer_lite_wooproducts_box_shadow',array(
		'label' => esc_html__( 'Product Box Shadow','lawyer-lite' ),
		'section' => 'lawyer_lite_woocommerce_settings',
		'input_attrs' => array(
			'min' => 0,
			'max' => 50,
			'step' => 1,
		),
		'type'		=> 'range'
	));

	$wp_customize->add_setting('lawyer_lite_products_navigation',array(
       'default' => 'Yes',
       'sanitize_callback'	=> 'lawyer_lite_sanitize_choices'
   ));
   $wp_customize->add_control('lawyer_lite_products_navigation',array(
       'type' => 'radio',
       'label' => __('Woocommerce Products Navigation','lawyer-lite'),
       'choices' => array(
            'Yes' => __('Yes','lawyer-lite'),
            'No' => __('No','lawyer-lite'),
        ),
       'section' => 'lawyer_lite_woocommerce_settings',
   ));

	$wp_customize->add_setting( 'lawyer_lite_top_bottom_product_button_padding',array(
		'default' => 15,
		'sanitize_callback'	=> 'lawyer_lite_sanitize_float',
	));
	$wp_customize->add_control('lawyer_lite_top_bottom_product_button_padding',	array(
		'label' => esc_html__( 'Product Button Top Bottom Padding','lawyer-lite' ),
		'section' => 'lawyer_lite_woocommerce_settings',
		'input_attrs' => array(
			'min' => 0,
			'max' => 50,
			'step' => 1,
		),
		'type'		=> 'number',

	));

	$wp_customize->add_setting( 'lawyer_lite_left_right_product_button_padding',array(
		'default' => 15,
		'sanitize_callback'	=> 'lawyer_lite_sanitize_float',
	));
	$wp_customize->add_control('lawyer_lite_left_right_product_button_padding',array(
		'label' => esc_html__( 'Product Button Right Left Padding','lawyer-lite' ),
		'section' => 'lawyer_lite_woocommerce_settings',
		'type'		=> 'number',
		'input_attrs' => array(
			'min' => 0,
			'max' => 50,
			'step' => 1,
		),
	));

	$wp_customize->add_setting( 'lawyer_lite_product_button_border_radius',array(
		'default' => 0,
		'sanitize_callback'    => 'lawyer_lite_sanitize_number_range',
	));
	$wp_customize->add_control('lawyer_lite_product_button_border_radius',array(
		'label' => esc_html__( 'Product Button Border Radius','lawyer-lite' ),
		'section' => 'lawyer_lite_woocommerce_settings',
		'type'		=> 'range',
		'input_attrs' => array(
			'min' => 0,
			'max' => 50,
			'step' => 1,
	),));

	$wp_customize->add_setting('lawyer_lite_align_product_sale',array(
        'default' => 'Right',
        'sanitize_callback' => 'lawyer_lite_sanitize_choices'
	));
	$wp_customize->add_control('lawyer_lite_align_product_sale',array(
        'type' => 'radio',
        'label' => __('Product Sale Button Alignment','lawyer-lite'),
        'section' => 'lawyer_lite_woocommerce_settings',
        'choices' => array(
            'Right' => __('Right','lawyer-lite'),
            'Left' => __('Left','lawyer-lite'),
        ),
	) );

	$wp_customize->add_setting( 'lawyer_lite_border_radius_product_sale',array(
		'default' => 0,
		'sanitize_callback'	=> 'lawyer_lite_sanitize_float',
	));
	$wp_customize->add_control('lawyer_lite_border_radius_product_sale', array(
        'label'  => __('Product Sale Button Border Radius','lawyer-lite'),
        'section'  => 'lawyer_lite_woocommerce_settings',
        'type'        => 'number',
        'input_attrs' => array(
        	'step'=> 1,
            'min' => 0,
            'max' => 50,
        )
    ) );

	$wp_customize->add_setting('lawyer_lite_product_sale_font_size',array(
		'default'=> 14,
		'sanitize_callback'	=> 'lawyer_lite_sanitize_float'
	));
	$wp_customize->add_control('lawyer_lite_product_sale_font_size',array(
		'label'	=> __('Product Sale Button Font Size','lawyer-lite'),
		'input_attrs' => array(
            'step'             => 1,
			'min'              => 0,
			'max'              => 50,
        ),
		'section'=> 'lawyer_lite_woocommerce_settings',
		'type'=> 'number'
	));

		// sale button padding
	$wp_customize->add_setting( 'lawyer_lite_sale_padding_top',array(
		'default' => 0,
		'sanitize_callback'	=> 'lawyer_lite_sanitize_float',
	));
	$wp_customize->add_control( 'lawyer_lite_sale_padding_top',	array(
		'label' => esc_html__( ' Product Sale Top Bottom Padding','lawyer-lite' ),
		'section' => 'lawyer_lite_woocommerce_settings',
		'input_attrs' => array(
			'min' => 0,
			'max' => 50,
			'step' => 1,
		),
		'type'		=> 'number'
	));

	$wp_customize->add_setting( 'lawyer_lite_sale_padding_left',array(
		'default' => 0,
		'sanitize_callback'	=> 'lawyer_lite_sanitize_float',
	));
	$wp_customize->add_control( 'lawyer_lite_sale_padding_left',	array(
		'label' => esc_html__( ' Product Sale Left Right Padding','lawyer-lite' ),
		'section' => 'lawyer_lite_woocommerce_settings',
		'input_attrs' => array(
			'min' => 0,
			'max' => 50,
			'step' => 1,
		),
		'type'		=> 'number'
	));

	// sale button margin
	$wp_customize->add_setting( 'lawyer_lite_sale_margin_top',array(
		'default' => 0,
		'sanitize_callback'	=> 'lawyer_lite_sanitize_float',
	));
	$wp_customize->add_control( 'lawyer_lite_sale_margin_top',	array(
		'label' => esc_html__( 'Product Sale Top Bottom Margin','lawyer-lite' ),
		'section' => 'lawyer_lite_woocommerce_settings',
		'input_attrs' => array(
			'min' => 0,
			'max' => 50,
			'step' => 1,
		),
		'type'		=> 'number'
	));

	$wp_customize->add_setting( 'lawyer_lite_sale_margin_left',array(
		'default' => 0,
		'sanitize_callback'	=> 'lawyer_lite_sanitize_float',
	));
	$wp_customize->add_control( 'lawyer_lite_sale_margin_left',	array(
		'label' => esc_html__( 'Product Sale Left Right Margin','lawyer-lite' ),
		'section' => 'lawyer_lite_woocommerce_settings',
		'input_attrs' => array(
			'min' => 0,
			'max' => 50,
			'step' => 1,
		),
		'type'		=> 'number'
	));

	// Add the Theme Color Option section.
	$wp_customize->add_section( 'lawyer_lite_theme_color_option', array( 
		'panel' => 'lawyer_lite_panel_id', 
		'title' => esc_html__( 'Theme Color Option', 'lawyer-lite' ) 
	) );

	$wp_customize->add_setting('lawyer_lite_theme_color_premium_info',array(
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('lawyer_lite_theme_color_premium_info',array(
		'type'=> 'hidden',
		'description' => "<p>". esc_html__('Upgrade to premium for more features.','lawyer-lite') ."</p><a target='_blank' href='". esc_url(LAWYER_LITE_BUY_NOW) ." '>". esc_html__('Upgrade to Pro','lawyer-lite') ."</a>",
		'section'=> 'lawyer_lite_theme_color_option'
	));

  	$wp_customize->add_setting( 'lawyer_lite_theme_color', array(
	    'default' => '#14cab4',
	    'sanitize_callback' => 'sanitize_hex_color'
  	));
  	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'lawyer_lite_theme_color', array(
  		'label' => __('Color Option','lawyer-lite'),
	    'description' => __('One can change complete theme color on just one click.', 'lawyer-lite'),
	    'section' => 'lawyer_lite_theme_color_option',
	    'settings' => 'lawyer_lite_theme_color',
  	)));
	
	//Top Bar
	$wp_customize->add_section('lawyer_lite_topbar_header',array(
		'title'	=> __('Top Bar Section','lawyer-lite'),
		'description'	=> __('Add Top Bar Content here','lawyer-lite'),
		'priority'	=> null,
		'panel' => 'lawyer_lite_panel_id',
	) );

	$wp_customize->add_setting('lawyer_lite_topbar_header_premium_info',array(
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('lawyer_lite_topbar_header_premium_info',array(
		'type'=> 'hidden',
		'description' => "<p>". esc_html__('Upgrade to premium for more features.','lawyer-lite') ."</p><a target='_blank' href='". esc_url(LAWYER_LITE_BUY_NOW) ." '>". esc_html__('Upgrade to Pro','lawyer-lite') ."</a>",
		'section'=> 'lawyer_lite_topbar_header'
	));

	$wp_customize->add_setting('lawyer_lite_search_option',array(
       'default' => true,
       'sanitize_callback'	=> 'lawyer_lite_sanitize_checkbox'
    ));
    $wp_customize->add_control('lawyer_lite_search_option',array(
       'type' => 'checkbox',
       'label' => __('Search','lawyer-lite'),
       'section' => 'lawyer_lite_topbar_header'
    ));

	$wp_customize->add_setting('lawyer_lite_search_icon',array(
		'default'	=> 'fas fa-search',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control(new Lawyer_Lite_Icon_Changer(
        $wp_customize,'lawyer_lite_search_icon',array(
		'label'	=> __('Search Icon','lawyer-lite'),
		'transport' => 'refresh',
		'section'	=> 'lawyer_lite_topbar_header',
		'type'		=> 'icon'
	)));

	//Sticky Header
	$wp_customize->add_setting( 'lawyer_lite_sticky_header',array(
		'default'	=> false,
      	'sanitize_callback'	=> 'lawyer_lite_sanitize_checkbox'
    ) );
    $wp_customize->add_control('lawyer_lite_sticky_header',array(
    	'type' => 'checkbox',
        'label' => __( 'Sticky Header','lawyer-lite' ),
        'section' => 'lawyer_lite_topbar_header'
    ));

    $wp_customize->add_setting( 'lawyer_lite_sticky_header_padding_settings', array(
		'default'=> '',
		'sanitize_callback'	=> 'lawyer_lite_sanitize_float',
	) );
	$wp_customize->add_control( 'lawyer_lite_sticky_header_padding_settings', array(
		'label'       => esc_html__( 'Sticky Header Padding','lawyer-lite' ),
		'section'     => 'lawyer_lite_topbar_header',
		'type'        => 'number',
		'input_attrs' => array(
			'step'             => 1,
			'min'              => 0,
			'max'              => 50,
		),
	) );

	$wp_customize->add_setting('lawyer_lite_email_icon',array(
		'default'	=> 'fas fa-at',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control(new Lawyer_Lite_Icon_Changer(
        $wp_customize,'lawyer_lite_email_icon',array(
		'label'	=> __('Email Icon','lawyer-lite'),
		'transport' => 'refresh',
		'section'	=> 'lawyer_lite_topbar_header',
		'type'		=> 'icon'
	)));

	$wp_customize->add_setting('lawyer_lite_mail',array(
		'default'	=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('lawyer_lite_mail',array(
		'label'	=> __('Email Text','lawyer-lite'),
		'section'	=> 'lawyer_lite_topbar_header',
		'type'		=> 'text'
	));

	$wp_customize->add_setting('lawyer_lite_email',array(
		'default'	=> '',
		'sanitize_callback'	=> 'sanitize_email'
	));
	$wp_customize->add_control('lawyer_lite_email',array(
		'label'	=> __('Add Email','lawyer-lite'),
		'section'	=> 'lawyer_lite_topbar_header',
		'setting'	=> 'lawyer_lite_email',
		'type'		=> 'text'
	));

	$wp_customize->add_setting('lawyer_lite_phone_icon',array(
		'default'	=> 'fas fa-phone',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control(new Lawyer_Lite_Icon_Changer(
        $wp_customize,'lawyer_lite_phone_icon',array(
		'label'	=> __('Phone Icon','lawyer-lite'),
		'transport' => 'refresh',
		'section'	=> 'lawyer_lite_topbar_header',
		'type'		=> 'icon'
	)));

	$wp_customize->add_setting('lawyer_lite_call',array(
		'default'	=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('lawyer_lite_call',array(
		'label'	=> __('Phone Text','lawyer-lite'),
		'section'	=> 'lawyer_lite_topbar_header',
		'type'		=> 'text'
	));

	$wp_customize->add_setting('lawyer_lite_call1',array(
		'default'	=> '',
		'sanitize_callback'	=> 'lawyer_lite_sanitize_phone_number'
	));	
	$wp_customize->add_control('lawyer_lite_call1',array(
		'label'	=> __('Add Phone Number','lawyer-lite'),
		'section'	=> 'lawyer_lite_topbar_header',
		'setting'	=> 'lawyer_lite_call',
		'type'		=> 'text'
	));

	$wp_customize->add_setting('lawyer_lite_location_icon',array(
		'default'	=> 'fas fa-map-marker-alt',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control(new Lawyer_Lite_Icon_Changer(
        $wp_customize,'lawyer_lite_location_icon',array(
		'label'	=> __('Location Icon','lawyer-lite'),
		'transport' => 'refresh',
		'section'	=> 'lawyer_lite_topbar_header',
		'type'		=> 'icon'
	)));

	$wp_customize->add_setting('lawyer_lite_location',array(
		'default'	=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('lawyer_lite_location',array(
		'label'	=> __('Location','lawyer-lite'),
		'section'	=> 'lawyer_lite_topbar_header',
		'type'		=> 'text'
	));

	$wp_customize->add_setting('lawyer_lite_location1',array(
		'default'	=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('lawyer_lite_location1',array(
		'label'	=> __('Add address','lawyer-lite'),
		'section'	=> 'lawyer_lite_topbar_header',
		'setting'	=> 'lawyer_lite_time',
		'type'		=> 'text'
	));

	$wp_customize->add_setting('lawyer_lite_header_time_icon',array(
		'default'	=> 'fas fa-clock',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control(new Lawyer_Lite_Icon_Changer(
        $wp_customize,'lawyer_lite_header_time_icon',array(
		'label'	=> __('Time Icon','lawyer-lite'),
		'transport' => 'refresh',
		'section'	=> 'lawyer_lite_topbar_header',
		'type'		=> 'icon'
	)));

	$wp_customize->add_setting('lawyer_lite_time',array(
		'default'	=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('lawyer_lite_time',array(
		'label'	=> __('Timing','lawyer-lite'),
		'section'	=> 'lawyer_lite_topbar_header',
		'type'		=> 'text'
	));

	$wp_customize->add_setting('lawyer_lite_time1',array(
		'default'	=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('lawyer_lite_time1',array(
		'label'	=> __('Add Time','lawyer-lite'),
		'section'	=> 'lawyer_lite_topbar_header',
		'setting'	=> 'lawyer_lite_time',
		'type'		=> 'text'
	));
	
	//Social Icons
	$wp_customize->add_section('lawyer_lite_social_icon',array(
		'title'	=> __('Social Icons Section','lawyer-lite'),
		'priority'	=> null,
		'panel' => 'lawyer_lite_panel_id',
	) );

	$wp_customize->add_setting('lawyer_lite_social_icon_premium_info',array(
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('lawyer_lite_social_icon_premium_info',array(
		'type'=> 'hidden',
		'description' => "<p>". esc_html__('Upgrade to premium for more features.','lawyer-lite') ."</p><a target='_blank' href='". esc_url(LAWYER_LITE_BUY_NOW) ." '>". esc_html__('Upgrade to Pro','lawyer-lite') ."</a>",
		'section'=> 'lawyer_lite_social_icon'
	));

	$wp_customize->add_setting('lawyer_lite_facebook_icon',array(
		'default'	=> 'fab fa-facebook-f',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control(new Lawyer_Lite_Icon_Changer(
        $wp_customize,'lawyer_lite_facebook_icon',array(
		'label'	=> __('Facebook Icon','lawyer-lite'),
		'transport' => 'refresh',
		'section'	=> 'lawyer_lite_social_icon',
		'type'		=> 'icon'
	)));

	$wp_customize->add_setting('lawyer_lite_facebook_url',array(
		'default'	=> '',
		'sanitize_callback'	=> 'esc_url_raw'
	) );
	$wp_customize->add_control('lawyer_lite_facebook_url',array(
		'label'	=> __('Add Facebook link','lawyer-lite'),
		'section'	=> 'lawyer_lite_social_icon',
		'setting'	=> 'lawyer_lite_facebook_url',
		'type'	=> 'url'
	) );

	$wp_customize->add_setting('lawyer_lite_twitter_icon',array(
		'default'	=> 'fab fa-twitter',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control(new Lawyer_Lite_Icon_Changer(
        $wp_customize,'lawyer_lite_twitter_icon',array(
		'label'	=> __('Twitter Icon','lawyer-lite'),
		'transport' => 'refresh',
		'section'	=> 'lawyer_lite_social_icon',
		'type'		=> 'icon'
	)));

	$wp_customize->add_setting('lawyer_lite_twitter_url',array(
		'default'	=> '',
		'sanitize_callback'	=> 'esc_url_raw'
	) );	
	$wp_customize->add_control('lawyer_lite_twitter_url',array(
		'label'	=> __('Add Twitter link','lawyer-lite'),
		'section'	=> 'lawyer_lite_social_icon',
		'setting'	=> 'lawyer_lite_twitter_url',
		'type'	=> 'url'
	) );

	$wp_customize->add_setting('lawyer_lite_linkdin_icon',array(
		'default'	=> 'fab fa-linkedin-in',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control(new Lawyer_Lite_Icon_Changer(
        $wp_customize,'lawyer_lite_linkdin_icon',array(
		'label'	=> __('Linkdin Icon','lawyer-lite'),
		'transport' => 'refresh',
		'section'	=> 'lawyer_lite_social_icon',
		'type'		=> 'icon'
	)));

	$wp_customize->add_setting('lawyer_lite_linkdin_url',array(
		'default'	=> '',
		'sanitize_callback'	=> 'esc_url_raw'
	) );	
	$wp_customize->add_control('lawyer_lite_linkdin_url',array(
		'label'	=> __('Add Linkdin link','lawyer-lite'),
		'section'	=> 'lawyer_lite_social_icon',
		'setting'	=> 'lawyer_lite_linkdin_url',
		'type'	=> 'url'
	) );

	$wp_customize->add_setting('lawyer_lite_youtube_icon',array(
		'default'	=> 'fab fa-youtube',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control(new Lawyer_Lite_Icon_Changer(
        $wp_customize,'lawyer_lite_youtube_icon',array(
		'label'	=> __('Youtube Icon','lawyer-lite'),
		'transport' => 'refresh',
		'section'	=> 'lawyer_lite_social_icon',
		'type'		=> 'icon'
	)));

	$wp_customize->add_setting('lawyer_lite_youtube_url',array(
		'default'	=> '',
		'sanitize_callback'	=> 'esc_url_raw'
	) );	
	$wp_customize->add_control('lawyer_lite_youtube_url',array(
		'label'	=> __('Add Youtube link','lawyer-lite'),
		'section'	=> 'lawyer_lite_social_icon',
		'setting'	=> 'lawyer_lite_youtube_url',
		'type'		=> 'url'
	) );

	// navigation menu 
	$wp_customize->add_section( 'lawyer_lite_menu_settings' , array(
    	'title'      => __( 'Menus Settings', 'lawyer-lite' ),
		'priority'   => null,
		'panel' => 'lawyer_lite_panel_id'
	) );

	$wp_customize->add_setting('lawyer_lite_menu_settings_premium_info',array(
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('lawyer_lite_menu_settings_premium_info',array(
		'type'=> 'hidden',
		'description' => "<p>". esc_html__('Upgrade to premium for more features.','lawyer-lite') ."</p><a target='_blank' href='". esc_url(LAWYER_LITE_BUY_NOW) ." '>". esc_html__('Upgrade to Pro','lawyer-lite') ."</a>",
		'section'=> 'lawyer_lite_menu_settings'
	));

	$wp_customize->add_setting('lawyer_lite_text_tranform_menu',array(
		'default' => 'Uppercase',
		'sanitize_callback' => 'lawyer_lite_sanitize_choices'
 	));
 	$wp_customize->add_control('lawyer_lite_text_tranform_menu',array(
		'type' => 'radio',
		'label' => __('Menu Text Transform','lawyer-lite'),
		'section' => 'lawyer_lite_menu_settings',
		'choices' => array(
		   'Uppercase' => __('Uppercase','lawyer-lite'),
		   'Lowercase' => __('Lowercase','lawyer-lite'),
		   'Capitalize' => __('Capitalize','lawyer-lite'),
		),
	) );

	$wp_customize->add_setting('lawyer_lite_menu_font_size',array(
		'default'=> '',
		'sanitize_callback'	=> 'lawyer_lite_sanitize_float',
	));
	$wp_customize->add_control('lawyer_lite_menu_font_size',array(
		'label'	=> __('Menus Font Size','lawyer-lite'),
		'section'=> 'lawyer_lite_menu_settings',
		'input_attrs' => array(
            'step'             => 1,
			'min'              => 0,
			'max'              => 50,
        ),
		'type'=> 'number'
	));

	$wp_customize->add_setting('lawyer_lite_menu_weight',array(
		'default'=> '',
		'sanitize_callback'	=> 'lawyer_lite_sanitize_choices',
	));
	$wp_customize->add_control('lawyer_lite_menu_weight',array(
		'label'	=> __('Menus Font Weight','lawyer-lite'),
		'section'=> 'lawyer_lite_menu_settings',
		'type' => 'select',
		'choices' => array(
            '100' => __('100','lawyer-lite'),
            '200' => __('200','lawyer-lite'),
            '300' => __('300','lawyer-lite'),
            '400' => __('400','lawyer-lite'),
            '500' => __('500','lawyer-lite'),
            '600' => __('600','lawyer-lite'),
            '700' => __('700','lawyer-lite'),
            '800' => __('800','lawyer-lite'),
            '900' => __('900','lawyer-lite'),
        ),
	));

	$wp_customize->add_setting('lawyer_lite_menu_padding',array(
		'default'=> '',
		'sanitize_callback'	=> 'lawyer_lite_sanitize_float',
	));
	$wp_customize->add_control('lawyer_lite_menu_padding',array(
		'label'	=> __('Menus Padding','lawyer-lite'),
		'section'=> 'lawyer_lite_menu_settings',
		'input_attrs' => array(
            'step'             => 1,
			'min'              => 0,
			'max'              => 50,
        ),
		'type'=> 'number'
	));

	$wp_customize->add_setting('lawyer_lite_menus_item_style',array(
		'default' => '',
		'transport' => 'refresh',
		'sanitize_callback' => 'lawyer_lite_sanitize_choices'
	));
	$wp_customize->add_control('lawyer_lite_menus_item_style',array(
		'type' => 'select',
		'section' => 'lawyer_lite_menu_settings',
		'label' => __('Menu Hover Effect','lawyer-lite'),
		'choices' => array(
			'None' => __('None','lawyer-lite'),
			'Zoom In' => __('Zoom In','lawyer-lite'),
		),
	) );

	$wp_customize->add_setting( 'lawyer_lite_menu_color_settings', array(
	    'default' => '',
	    'sanitize_callback' => 'sanitize_hex_color'
  	));
  	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'lawyer_lite_menu_color_settings', array(
  		'label' => __('Menu Color', 'lawyer-lite'),
	    'section' => 'lawyer_lite_menu_settings',
	    'settings' => 'lawyer_lite_menu_color_settings',
  	)));

  	$wp_customize->add_setting( 'lawyer_lite_menu_hover_color_settings', array(
	    'default' => '',
	    'sanitize_callback' => 'sanitize_hex_color'
  	));
  	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'lawyer_lite_menu_hover_color_settings', array(
  		'label' => __('Menu Hover Color', 'lawyer-lite'),
	    'section' => 'lawyer_lite_menu_settings',
	    'settings' => 'lawyer_lite_menu_hover_color_settings',
  	)));
 
  	$wp_customize->add_setting( 'lawyer_lite_submenu_color_settings', array(
	    'default' => '',
	    'sanitize_callback' => 'sanitize_hex_color'
  	));
  	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'lawyer_lite_submenu_color_settings', array(
  		'label' => __('Sub-menu Color', 'lawyer-lite'),
	    'section' => 'lawyer_lite_menu_settings',
	    'settings' => 'lawyer_lite_submenu_color_settings',
  	)));

  	$wp_customize->add_setting( 'lawyer_lite_submenu_hover_color_settings', array(
	    'default' => '',
	    'sanitize_callback' => 'sanitize_hex_color'
  	));
  	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'lawyer_lite_submenu_hover_color_settings', array(
  		'label' => __('Sub-menu Hover Color', 'lawyer-lite'),
	    'section' => 'lawyer_lite_menu_settings',
	    'settings' => 'lawyer_lite_submenu_hover_color_settings',
  	)));

	//Slider
	$wp_customize->add_section( 'lawyer_lite_slidersettings' , array(
    	'title'      => __( 'Slider Settings', 'lawyer-lite' ),
		'priority'   => null,
		'panel' => 'lawyer_lite_panel_id'
	) );

	$wp_customize->add_setting('lawyer_lite_slider_premium_info',array(
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('lawyer_lite_slider_premium_info',array(
		'type'=> 'hidden',
		'label'	=> __('Premium Features','lawyer-lite'),
		'description' => "<ul><li>". esc_html__('You can change how many slides there are.','lawyer-lite') ."</li><li>". esc_html__('You can change the font family and the colours of headings and subheadings.','lawyer-lite') ."</li><li>". esc_html__('And so on...','lawyer-lite') ."</li></ul><a target='_blank' href='". esc_url(LAWYER_LITE_BUY_NOW) ." '>". esc_html__('Upgrade to Pro','lawyer-lite') ."</a>",
		'section'=> 'lawyer_lite_slidersettings'
	));

	$wp_customize->add_setting('lawyer_lite_slider_hide_show',array(
      'default' => true,
      'sanitize_callback'	=> 'lawyer_lite_sanitize_checkbox'
	));
	$wp_customize->add_control('lawyer_lite_slider_hide_show',array(
	  'type' => 'checkbox',
	  'label' => __('Show / Hide slider','lawyer-lite'),
	  'section' => 'lawyer_lite_slidersettings',
	));

	$wp_customize->add_setting('lawyer_lite_slider_title_Show_hide',array(
       'default' => true,
       'sanitize_callback'	=> 'lawyer_lite_sanitize_checkbox'
   ));
   $wp_customize->add_control('lawyer_lite_slider_title_Show_hide',array(
       'type' => 'checkbox',
       'label' => __('Show / Hide Slider Title','lawyer-lite'),
       'section' => 'lawyer_lite_slidersettings'
   ));

   //show/hide slider content
   $wp_customize->add_setting('lawyer_lite_slider_content_Show_hide',array(
       'default' => true,
       'sanitize_callback'	=> 'lawyer_lite_sanitize_checkbox'
   ));
   $wp_customize->add_control('lawyer_lite_slider_content_Show_hide',array(
       'type' => 'checkbox',
       'label' => __('Show / Hide Slider Content','lawyer-lite'),
       'section' => 'lawyer_lite_slidersettings'
   ));

   $wp_customize->add_setting('lawyer_lite_slider_button_show_hide',array(
       'default' => true,
       'sanitize_callback'	=> 'lawyer_lite_sanitize_checkbox'
   ));
   $wp_customize->add_control('lawyer_lite_slider_button_show_hide',array(
       'type' => 'checkbox',
       'label' => __('Show / Hide Slider Button','lawyer-lite'),
       'section' => 'lawyer_lite_slidersettings'
   ));

	for ( $count = 0; $count <= 3; $count++ ) {
		// Add color scheme setting and control.
		$wp_customize->add_setting( 'lawyer_lite_slider_page' . $count, array(
			'default'           => '',
			'sanitize_callback' => 'lawyer_lite_sanitize_dropdown_pages'
		) );
		$wp_customize->add_control( 'lawyer_lite_slider_page' . $count, array(
			'label'    => __( 'Select Slide Image Page', 'lawyer-lite' ),
			'section'  => 'lawyer_lite_slidersettings',
			'type'     => 'dropdown-pages'
		) );
	}

	$wp_customize->add_setting('lawyer_lite_slider_overlay',array(
       'default' => true,
       'sanitize_callback'	=> 'lawyer_lite_sanitize_checkbox'
    ));
    $wp_customize->add_control('lawyer_lite_slider_overlay',array(
       'type' => 'checkbox',
       'label' => __('Home Page Slider Overlay','lawyer-lite'),
		'description'    => __('This option will add colors over the slider.','lawyer-lite'),
       'section' => 'lawyer_lite_slidersettings'
    ));

    $wp_customize->add_setting('lawyer_lite_slider_image_overlay_color', array(
		'default'           => '',
		'sanitize_callback' => 'sanitize_hex_color',
	));
	$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'lawyer_lite_slider_image_overlay_color', array(
		'label'    => __('Home Page Slider Overlay Color', 'lawyer-lite'),
		'section'  => 'lawyer_lite_slidersettings',
		'description'    => __('It will add the color overlay of the slider. To make it transparent, use the below option.','lawyer-lite'),
		'settings' => 'lawyer_lite_slider_image_overlay_color',
	)));

	//content layout
    $wp_customize->add_setting('lawyer_lite_slider_content_alignment',array(
    'default' => 'Left',
        'sanitize_callback' => 'lawyer_lite_sanitize_choices'
	));
	$wp_customize->add_control('lawyer_lite_slider_content_alignment',array(
        'type' => 'radio',
        'label' => __('Slider Content Alignment','lawyer-lite'),
        'section' => 'lawyer_lite_slidersettings',
        'choices' => array(
            'Center' => __('Center','lawyer-lite'),
            'Left' => __('Left','lawyer-lite'),
            'Right' => __('Right','lawyer-lite'),
        ),
	) );

   //Slider excerpt
	$wp_customize->add_setting( 'lawyer_lite_slider_excerpt_length', array(
		'default'              => 20,
		'sanitize_callback'	=> 'absint',
	) );
	$wp_customize->add_control( 'lawyer_lite_slider_excerpt_length', array(
		'label'       => esc_html__( 'Slider Excerpt length','lawyer-lite' ),
		'section'     => 'lawyer_lite_slidersettings',
		'type'        => 'number',
		'settings'    => 'lawyer_lite_slider_excerpt_length',
		'input_attrs' => array(
			'step'             => 2,
			'min'              => 0,
			'max'              => 50,
		),
	) );

	//Opacity
	$wp_customize->add_setting('lawyer_lite_slider_image_opacity',array(
      'default'              => 0.6,
	  'sanitize_callback' => 'lawyer_lite_sanitize_choices'
	));
	$wp_customize->add_control( 'lawyer_lite_slider_image_opacity', array(
	'label'       => esc_html__( 'Slider Image Opacity','lawyer-lite' ),
	'section'     => 'lawyer_lite_slidersettings',
	'type'        => 'select',
	'settings'    => 'lawyer_lite_slider_image_opacity',
	'choices' => array(
		'0' =>  esc_attr__('0','lawyer-lite'),
		'0.1' =>  esc_attr__('0.1','lawyer-lite'),
		'0.2' =>  esc_attr__('0.2','lawyer-lite'),
		'0.3' =>  esc_attr__('0.3','lawyer-lite'),
		'0.4' =>  esc_attr__('0.4','lawyer-lite'),
		'0.5' =>  esc_attr__('0.5','lawyer-lite'),
		'0.6' =>  esc_attr__('0.6','lawyer-lite'),
		'0.7' =>  esc_attr__('0.7','lawyer-lite'),
		'0.8' =>  esc_attr__('0.8','lawyer-lite'),
		'0.9' =>  esc_attr__('0.9','lawyer-lite')
	),
	));

	$wp_customize->add_setting( 'lawyer_lite_slider_speed_option',array(
		'default' => 3000,
		'sanitize_callback'    => 'lawyer_lite_sanitize_number_range',
	));
	$wp_customize->add_control( 'lawyer_lite_slider_speed_option',array(
		'label' => esc_html__( 'Slider Speed Option','lawyer-lite' ),
		'section' => 'lawyer_lite_slidersettings',
		'type'        => 'range',
		'input_attrs' => array(
			'min' => 1000,
			'max' => 5000,
			'step' => 500,
		),
	));

	$wp_customize->add_setting('lawyer_lite_slider_image_height',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('lawyer_lite_slider_image_height',array(
		'label'	=> __('Slider Image Height','lawyer-lite'),
		'section'=> 'lawyer_lite_slidersettings',
		'type'=> 'text'
	));

	$wp_customize->add_setting('lawyer_lite_slider_button',array(
		'default'=> __('FREE CONSULTATIONS','lawyer-lite'),
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('lawyer_lite_slider_button',array(
		'label'	=> __('Slider Button Text','lawyer-lite'),
		'section'=> 'lawyer_lite_slidersettings',
		'type'=> 'text'
	));

	$wp_customize->add_setting('lawyer_lite_slider_button_url',array(
		'default'=> '',
		'sanitize_callback'	=> 'esc_url_raw'
	));
	$wp_customize->add_control('lawyer_lite_slider_button_url',array(
		'label'	=> esc_html__('Add Button Link','lawyer-lite'),
		'section'=> 'lawyer_lite_slidersettings',
		'type'=> 'url'
	));

	$wp_customize->add_setting('lawyer_lite_slider_btn_bg_color', array(
		'default'           => '',
		'sanitize_callback' => 'sanitize_hex_color',
	));
	$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'lawyer_lite_slider_btn_bg_color', array(
		'label'    => __('Slider Button Background Color', 'lawyer-lite'),
		'section'  => 'lawyer_lite_slidersettings',
	)));

	$wp_customize->add_setting('lawyer_lite_top_bottom_slider_content_space',array(
		'default'=> '',
		'sanitize_callback'	=> 'lawyer_lite_sanitize_float',
	));
	$wp_customize->add_control('lawyer_lite_top_bottom_slider_content_space',array(
		'label'	=> __('Top Bottom Slider Content Space','lawyer-lite'),
		'section'=> 'lawyer_lite_slidersettings',
		'input_attrs' => array(
            'step'             => 1,
			'min'              => 0,
			'max'              => 50,
        ),
		'type'=> 'number'
	));

	$wp_customize->add_setting('lawyer_lite_left_right_slider_content_space',array(
		'default'=> '',
		'sanitize_callback'	=> 'lawyer_lite_sanitize_float',
	));
	$wp_customize->add_control('lawyer_lite_left_right_slider_content_space',array(
		'label'	=> __('Left Right Slider Content Space','lawyer-lite'),
		'section'=> 'lawyer_lite_slidersettings',
		'input_attrs' => array(
            'step'             => 1,
			'min'              => 0,
			'max'              => 50,
        ),
		'type'=> 'number'
	));
	
	//About
	$wp_customize->add_section('lawyer_lite_about',array(
		'title'	=> __('About Section','lawyer-lite'),
		'description'	=> __('Add About sections below.','lawyer-lite'),
		'panel' => 'lawyer_lite_panel_id',
	));

	$wp_customize->add_setting('lawyer_lite_about_sec_premium_info',array(
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('lawyer_lite_about_sec_premium_info',array(
		'type'=> 'hidden',
		'label'	=> __('Premium Features','lawyer-lite'),
		'description' => "<ul><li>". esc_html__('Includes settings to set section title.','lawyer-lite') ."</li><li>". esc_html__('Contains settings for the background colour.','lawyer-lite') ."</li><li>". esc_html__('Contains options for background images.','lawyer-lite') ."</li><li>". esc_html__('You can change the font family and colours of heading.','lawyer-lite') ."</li><li>". esc_html__('And so on...','lawyer-lite') ."</li></ul><a target='_blank' href='". esc_url(LAWYER_LITE_BUY_NOW) ." '>". esc_html__('Upgrade to Pro','lawyer-lite') ."</a>",
		'section'=> 'lawyer_lite_about'
	));

	$args = array('numberposts' => -1);
	$post_list = get_posts($args);
	$i = 0;
	$pst[]='Select';  
	foreach($post_list as $post){
	$pst[$post->ID] = $post->post_title;
	}

	$wp_customize->add_setting('lawyer_lite_post',array(
	  'sanitize_callback' => 'lawyer_lite_sanitize_choices'
	));
	$wp_customize->add_control('lawyer_lite_post',array(
	 'type'    => 'select',
	 'choices' => $pst,
	 'label' => __('Select post','lawyer-lite'),
	 'section' => 'lawyer_lite_about',
	));

	$wp_customize->add_setting( 'lawyer_lite_about_button_text', array(
		'default'   => __('Discover More','lawyer-lite' ),
		'sanitize_callback'	=> 'sanitize_text_field'
	) );
	$wp_customize->add_control( 'lawyer_lite_about_button_text', array(
		'label'    => __( 'About Button text','lawyer-lite' ),
		'section'  => 'lawyer_lite_about',
		'type'     => 'text',
		'settings' => 'lawyer_lite_about_button_text'
	) );

	//Blog Post
	$wp_customize->add_section('lawyer_lite_blog_post',array(
		'title'	=> __('Blog Post Settings','lawyer-lite'),
		'panel' => 'lawyer_lite_panel_id',
	));	

	$wp_customize->add_setting('lawyer_lite_blog_post_premium_info',array(
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('lawyer_lite_blog_post_premium_info',array(
		'type'=> 'hidden',
		'description' => "<p>". esc_html__('Upgrade to premium for more features.','lawyer-lite') ."</p><a target='_blank' href='". esc_url(LAWYER_LITE_BUY_NOW) ." '>". esc_html__('Upgrade to Pro','lawyer-lite') ."</a>",
		'section'=> 'lawyer_lite_blog_post'
	));

	$wp_customize->selective_refresh->add_partial( 'lawyer_lite_date_hide', array(
		'selector' => '.our-services .page-box',
		'render_callback' => 'lawyer_lite_customize_partial_lawyer_lite_date_hide',
	));

	$wp_customize->add_setting('lawyer_lite_date_hide',array(
       'default' => true,
       'sanitize_callback'	=> 'lawyer_lite_sanitize_checkbox'
    ));
    $wp_customize->add_control('lawyer_lite_date_hide',array(
       'type' => 'checkbox',
       'label' => __('Post Date','lawyer-lite'),
       'section' => 'lawyer_lite_blog_post'
    ));

	$wp_customize->add_setting('lawyer_lite_date_icon',array(
		'default'	=> 'fa fa-calendar',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control(new Lawyer_Lite_Icon_Changer(
        $wp_customize,'lawyer_lite_date_icon',array(
		'label'	=> __('Post Date Icon','lawyer-lite'),
		'transport' => 'refresh',
		'section'	=> 'lawyer_lite_blog_post',
		'type'		=> 'icon'
	)));

   	$wp_customize->add_setting('lawyer_lite_author_hide',array(
       'default' => true,
       'sanitize_callback'	=> 'lawyer_lite_sanitize_checkbox'
    ));
   	$wp_customize->add_control('lawyer_lite_author_hide',array(
       'type' => 'checkbox',
       'label' => __('Author','lawyer-lite'),
       'section' => 'lawyer_lite_blog_post'
    ));

	$wp_customize->add_setting('lawyer_lite_author_icon',array(
		'default'	=> 'fa fa-user',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control(new Lawyer_Lite_Icon_Changer(
        $wp_customize,'lawyer_lite_author_icon',array(
		'label'	=> __('Author Icon','lawyer-lite'),
		'transport' => 'refresh',
		'section'	=> 'lawyer_lite_blog_post',
		'type'		=> 'icon'
	)));

   $wp_customize->add_setting('lawyer_lite_comment_hide',array(
       'default' => true,
       'sanitize_callback'	=> 'lawyer_lite_sanitize_checkbox'
    ));
   $wp_customize->add_control('lawyer_lite_comment_hide',array(
       'type' => 'checkbox',
       'label' => __('Comments','lawyer-lite'),
       'section' => 'lawyer_lite_blog_post'
    ));

	$wp_customize->add_setting('lawyer_lite_comment_icon',array(
		'default'	=> 'fas fa-comments',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control(new Lawyer_Lite_Icon_Changer(
        $wp_customize,'lawyer_lite_comment_icon',array(
		'label'	=> __('Comments Icon','lawyer-lite'),
		'transport' => 'refresh',
		'section'	=> 'lawyer_lite_blog_post',
		'type'		=> 'icon'
	)));

   $wp_customize->add_setting('lawyer_lite_time_hide',array(
       'default' => true,
       'sanitize_callback'	=> 'lawyer_lite_sanitize_checkbox'
    ));
   $wp_customize->add_control('lawyer_lite_time_hide',array(
       'type' => 'checkbox',
       'label' => __('Time','lawyer-lite'),
       'section' => 'lawyer_lite_blog_post'
    ));

	$wp_customize->add_setting('lawyer_lite_time_icon',array(
		'default'	=> 'fas fa-clock',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control(new Lawyer_Lite_Icon_Changer(
        $wp_customize,'lawyer_lite_time_icon',array(
		'label'	=> __('Time Icon','lawyer-lite'),
		'transport' => 'refresh',
		'section'	=> 'lawyer_lite_blog_post',
		'type'		=> 'icon'
	)));

	$wp_customize->add_setting('lawyer_lite_show_post_category',array(
       'default' => true,
       'sanitize_callback'	=> 'lawyer_lite_sanitize_checkbox'
    ));
    $wp_customize->add_control('lawyer_lite_show_post_category',array(
       'type' => 'checkbox',
       'label' => __('Show / Hide Category','lawyer-lite'),
       'section' => 'lawyer_lite_blog_post'
    ));

   	$wp_customize->add_setting('lawyer_lite_show_featured_image_post',array(
       'default' => true,
       'sanitize_callback'	=> 'lawyer_lite_sanitize_checkbox'
    ));
   	$wp_customize->add_control('lawyer_lite_show_featured_image_post',array(
       'type' => 'checkbox',
       'label' => __('Blog Post Image','lawyer-lite'),
       'section' => 'lawyer_lite_blog_post'
    ));

   $wp_customize->add_setting( 'lawyer_lite_featured_img_border_radius', array(
		'default'=> 0,
		'sanitize_callback'	=> 'lawyer_lite_sanitize_float',
	) );
	$wp_customize->add_control( 'lawyer_lite_featured_img_border_radius', array(
		'label'       => esc_html__( 'Blog Post Image Border Radius','lawyer-lite' ),
		'section'     => 'lawyer_lite_blog_post',
		'type'        => 'number',
		'input_attrs' => array(
			'step'             => 1,
			'min'              => 0,
			'max'              => 100,
		),
	) );

	$wp_customize->add_setting( 'lawyer_lite_featured_img_box_shadow',array(
		'default' => 0,
		'sanitize_callback'    => 'lawyer_lite_sanitize_float',
	));
	$wp_customize->add_control('lawyer_lite_featured_img_box_shadow',array(
		'label' => esc_html__( 'Blog Post Image Shadow','lawyer-lite' ),
		'section' => 'lawyer_lite_blog_post',
		'input_attrs' => array(
			'min' => 0,
			'max' => 50,
			'step' => 1,
		),
		'type' => 'number'
	));

	// Image Dimension Option
	$wp_customize->add_setting('lawyer_lite_blog_image_dimension', array(
		'default'           => 'default',
		'sanitize_callback' => 'lawyer_lite_sanitize_choices'
	));
	$wp_customize->add_control('lawyer_lite_blog_image_dimension', array(
		'type'    => 'radio',
		'label'   => __('Blog Post Featured Image Dimension', 'lawyer-lite'),
		'section' => 'lawyer_lite_blog_post',
		'choices' => array(
			'default' => __('Default', 'lawyer-lite'),
			'custom'  => __('Custom Image Size', 'lawyer-lite'),
		),
	));

	// Custom Width 
	$wp_customize->add_setting('lawyer_lite_feature_image_custom_width', array(
		'default'           => '',
		'sanitize_callback' => 'sanitize_text_field'
	));
	$wp_customize->add_control('lawyer_lite_feature_image_custom_width', array(
		'label'       => __('Featured Image Custom Width', 'lawyer-lite'),
		'section'     => 'lawyer_lite_blog_post',
		'description' => __('Measurement is in pixel.', 'lawyer-lite'),
		'input_attrs' => array(
			'min'  => 0,
			'max'  => 800,
			'step' => 1,
		),
		'type'             => 'number',
		'active_callback'  => 'lawyer_lite_blog_image_dimension'
	));

	// Custom Height 
	$wp_customize->add_setting('lawyer_lite_feature_image_custom_height', array(
		'default'           => '',
		'sanitize_callback' => 'sanitize_text_field'
	));
	$wp_customize->add_control('lawyer_lite_feature_image_custom_height', array(
		'label'       => __('Featured Image Custom Height', 'lawyer-lite'),
		'section'     => 'lawyer_lite_blog_post',
		'description' => __('Measurement is in pixel.', 'lawyer-lite'),
		'input_attrs' => array(
			'min'  => 0,
			'max'  => 500,
			'step' => 1,
		),
		'type'             => 'number',
		'active_callback'  => 'lawyer_lite_blog_image_dimension'
	));

	$wp_customize->add_setting('lawyer_lite_show_first_caps',array(
        'default' => false,
        'sanitize_callback' => 'lawyer_lite_sanitize_checkbox',
    ));
	$wp_customize->add_control( 'lawyer_lite_show_first_caps',array(
		'label' => esc_html__('First Cap (First Capital Letter)', 'lawyer-lite'),
		'type' => 'checkbox',
		'section' => 'lawyer_lite_blog_post',
	));

    $wp_customize->add_setting('lawyer_lite_blog_post_description_option',array(
    	'default'   => 'Excerpt Content',
        'sanitize_callback' => 'lawyer_lite_sanitize_choices'
	));
	$wp_customize->add_control('lawyer_lite_blog_post_description_option',array(
        'type' => 'radio',
        'label' => __('Post Description Length','lawyer-lite'),
        'section' => 'lawyer_lite_blog_post',
        'choices' => array(
            'No Content' => __('No Content','lawyer-lite'),
            'Excerpt Content' => __('Excerpt Content','lawyer-lite'),
            'Full Content' => __('Full Content','lawyer-lite'),
        ),
	) );

   $wp_customize->add_setting( 'lawyer_lite_excerpt_number', array(
		'default'              => 20,
		'sanitize_callback'	=> 'absint',
	) );
	$wp_customize->add_control( 'lawyer_lite_excerpt_number', array(
		'label'       => esc_html__( 'Excerpt length','lawyer-lite' ),
		'section'     => 'lawyer_lite_blog_post',
		'type'        => 'number',
		'settings'    => 'lawyer_lite_excerpt_number',
		'input_attrs' => array(
			'step'             => 2,
			'min'              => 0,
			'max'              => 50,
		),
	) );

	$wp_customize->add_setting( 'lawyer_lite_post_suffix_option', array(
		'default'   => __('...','lawyer-lite'),
		'sanitize_callback'	=> 'sanitize_text_field'
	) );
	$wp_customize->add_control( 'lawyer_lite_post_suffix_option', array(
		'label'       => esc_html__( 'Post Excerpt Indicator Option','lawyer-lite' ),
		'section'     => 'lawyer_lite_blog_post',
		'type'        => 'text',
		'settings'    => 'lawyer_lite_post_suffix_option',
	) );

	$wp_customize->add_setting( 'lawyer_lite_metabox_separator_blog_post', array(
		'default'   => '|',
		'sanitize_callback'	=> 'sanitize_text_field'
	) );
	$wp_customize->add_control( 'lawyer_lite_metabox_separator_blog_post', array(
		'label'       => esc_html__( 'Meta Box Separator','lawyer-lite' ),
		'input_attrs' => array(
            'placeholder' => __( 'Add Meta Separator. e.g.: "|", "/", etc.', 'lawyer-lite' ),
        ),
		'section'     => 'lawyer_lite_blog_post',
		'type'        => 'text',
		'settings'    => 'lawyer_lite_metabox_separator_blog_post',
	) );

	$wp_customize->add_setting('lawyer_lite_display_blog_page_post',array(
        'default' => 'In Box',
        'sanitize_callback' => 'lawyer_lite_sanitize_choices'
	));
	$wp_customize->add_control('lawyer_lite_display_blog_page_post',array(
        'type' => 'radio',
        'label' => __('Display Blog Page Post :','lawyer-lite'),
        'section' => 'lawyer_lite_blog_post',
        'choices' => array(
            'In Box' => __('In Box','lawyer-lite'),
            'Without Box' => __('Without Box','lawyer-lite'),
        ),
	) );

	$wp_customize->add_setting('lawyer_lite_blog_post_alignment',array(
	    'default' => 'Left',
	    'transport' => 'refresh',
	    'sanitize_callback' => 'lawyer_lite_sanitize_choices'
	));
	$wp_customize->add_control('lawyer_lite_blog_post_alignment',array(
	    'type' => 'select',
	    'label' => __('Blog Post Alignment','lawyer-lite'),
	    'section' => 'lawyer_lite_blog_post',
	    'choices' => array(
	    	'Left' => __('Left','lawyer-lite'),
	        'Center' => __('Center','lawyer-lite'),
	        'Right' => __('Right','lawyer-lite')
	    ),
	) );

	$wp_customize->add_setting('lawyer_lite_blog_post_pagination',array(
       'default' => true,
       'sanitize_callback'	=> 'lawyer_lite_sanitize_checkbox'
    ));
    $wp_customize->add_control('lawyer_lite_blog_post_pagination',array(
       'type' => 'checkbox',
       'label' => __('Pagination in Blog Page','lawyer-lite'),
       'section' => 'lawyer_lite_blog_post'
    ));

	$wp_customize->add_setting( 'lawyer_lite_pagination_settings', array(
        'default'			=> 'Numeric Pagination',
        'sanitize_callback'	=> 'lawyer_lite_sanitize_choices'
    ));
    $wp_customize->add_control( 'lawyer_lite_pagination_settings', array(
        'section' => 'lawyer_lite_blog_post',
        'type' => 'radio',
        'label' => __( 'Post Pagination', 'lawyer-lite' ),
        'choices'		=> array(
            'Numeric Pagination'  => __( 'Numeric Pagination', 'lawyer-lite' ),
            'next-prev' => __( 'Next / Previous', 'lawyer-lite' ),
    )));

	$wp_customize->add_setting('lawyer_lite_pagination_alignment',array(
	    'default' => 'Left',
	    'transport' => 'refresh',
	    'sanitize_callback' => 'lawyer_lite_sanitize_choices'
	));
	$wp_customize->add_control('lawyer_lite_pagination_alignment',array(
	    'type' => 'select',
	    'label' => __('Pagination Alignment','lawyer-lite'),
	    'section' => 'lawyer_lite_blog_post',
	    'choices' => array(
	    	'Left' => __('Left','lawyer-lite'),
	        'Center' => __('Center','lawyer-lite'),
	        'Right' => __('Right','lawyer-lite')
	    ),
	) );

	// Button
	$wp_customize->add_section( 'lawyer_lite_theme_button', array(
		'title' => __('Button Option','lawyer-lite'),
		'panel' => 'lawyer_lite_panel_id',
	));

	$wp_customize->add_setting('lawyer_lite_theme_button_premium_info',array(
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('lawyer_lite_theme_button_premium_info',array(
		'type'=> 'hidden',
		'description' => "<p>". esc_html__('Upgrade to premium for more features.','lawyer-lite') ."</p><a target='_blank' href='". esc_url(LAWYER_LITE_BUY_NOW) ." '>". esc_html__('Upgrade to Pro','lawyer-lite') ."</a>",
		'section'=> 'lawyer_lite_theme_button'
	));

	$wp_customize->selective_refresh->add_partial( 'lawyer_lite_button_text', array(
		'selector' => '.page-box .new-text .second-border a',
		'render_callback' => 'lawyer_lite_customize_partial_lawyer_lite_button_text',
	));

	$wp_customize->add_setting('lawyer_lite_button_text',array(
		'default'=> __('Read More','lawyer-lite'),
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('lawyer_lite_button_text',array(
		'label'	=> __('Add Button Text','lawyer-lite'),
		'section'=> 'lawyer_lite_theme_button',
		'type'=> 'text'
	));

	$wp_customize->add_setting('lawyer_lite_button_font_size',array(
		'default'=> '',
		'sanitize_callback'	=> 'lawyer_lite_sanitize_float'
	));
	$wp_customize->add_control('lawyer_lite_button_font_size',array(
		'label'	=> __('Button Font Size','lawyer-lite'),
		'input_attrs' => array(
            'step'             => 1,
			'min'              => 0,
			'max'              => 50,
        ),
		'section'=> 'lawyer_lite_theme_button',
		'type'=> 'number'
	));

	$wp_customize->add_setting('lawyer_lite_btn_font_weight',array(
		'default'=> '',
		'sanitize_callback'	=> 'lawyer_lite_sanitize_choices',
	));
	$wp_customize->add_control('lawyer_lite_btn_font_weight',array(
		'label'	=> __('Button Font Weight','lawyer-lite'),
		'section'=> 'lawyer_lite_theme_button',
		'type' => 'select',
		'choices' => array(
            '100' => __('100','lawyer-lite'),
            '200' => __('200','lawyer-lite'),
            '300' => __('300','lawyer-lite'),
            '400' => __('400','lawyer-lite'),
            '500' => __('500','lawyer-lite'),
            '600' => __('600','lawyer-lite'),
            '700' => __('700','lawyer-lite'),
            '800' => __('800','lawyer-lite'),
            '900' => __('900','lawyer-lite'),
        ),
	));

	// button letter spacing
	$wp_customize->add_setting( 'lawyer_lite_button_letter_spacing',array(
		'default' => '',
		'sanitize_callback' => 'lawyer_lite_sanitize_float'
	));
	$wp_customize->add_control('lawyer_lite_button_letter_spacing', array(
		'label'  =>  esc_html__('Button Letter Spacing','lawyer-lite'),
		'type'=> 'number',
		'section'  => 'lawyer_lite_theme_button',
		'input_attrs' => array(
			'step' => 1,
			'min' => 0,
			'max' => 50,
		)
	));

	$wp_customize->add_setting('lawyer_lite_button_text_transform',array(
		'default' => 'Uppercase',
		'sanitize_callback' => 'lawyer_lite_sanitize_choices'
 	));
 	$wp_customize->add_control('lawyer_lite_button_text_transform',array(
		'type' => 'radio',
		'label' => __('Button Text Transform','lawyer-lite'),
		'section' => 'lawyer_lite_theme_button',
		'choices' => array(
		   'Uppercase' => __('Uppercase','lawyer-lite'),
		   'Lowercase' => __('Lowercase','lawyer-lite'),
		   'Capitalize' => __('Capitalize','lawyer-lite'),
		),
	) );

	$wp_customize->add_setting('lawyer_lite_button_padding_top_bottom',array(
		'default'=> '',
		'sanitize_callback'	=> 'lawyer_lite_sanitize_float',
	));
	$wp_customize->add_control('lawyer_lite_button_padding_top_bottom',array(
		'label'	=> __('Top and Bottom Padding','lawyer-lite'),
		'input_attrs' => array(
            'step'             => 1,
			'min'              => 0,
			'max'              => 50,
        ),
		'section'=> 'lawyer_lite_theme_button',
		'type'=> 'number'
	));

	$wp_customize->add_setting('lawyer_lite_button_padding_left_right',array(
		'default'=> '',
		'sanitize_callback'	=> 'lawyer_lite_sanitize_float',
	));
	$wp_customize->add_control('lawyer_lite_button_padding_left_right',array(
		'label'	=> __('Left and Right Padding','lawyer-lite'),
		'input_attrs' => array(
            'step'             => 1,
			'min'              => 0,
			'max'              => 50,
        ),
		'section'=> 'lawyer_lite_theme_button',
		'type'=> 'number'
	));

	$wp_customize->add_setting( 'lawyer_lite_button_border_radius', array(
		'default'=> '',
		'sanitize_callback'	=> 'lawyer_lite_sanitize_float',
	) );
	$wp_customize->add_control( 'lawyer_lite_button_border_radius', array(
		'label'       => esc_html__( 'Button Border Radius','lawyer-lite' ),
		'section'     => 'lawyer_lite_theme_button',
		'type'        => 'number',
		'input_attrs' => array(
			'step'             => 1,
			'min'              => 0,
			'max'              => 50,
		),
	) );

	//Single Post Settings
	$wp_customize->add_section('lawyer_lite_single_post',array(
		'title'	=> __('Single Post Settings','lawyer-lite'),
		'panel' => 'lawyer_lite_panel_id',
	));

	$wp_customize->add_setting('lawyer_lite_single_post_premium_info',array(
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('lawyer_lite_single_post_premium_info',array(
		'type'=> 'hidden',
		'description' => "<p>". esc_html__('Upgrade to premium for more features.','lawyer-lite') ."</p><a target='_blank' href='". esc_url(LAWYER_LITE_BUY_NOW) ." '>". esc_html__('Upgrade to Pro','lawyer-lite') ."</a>",
		'section'=> 'lawyer_lite_single_post'
	));

	$wp_customize->selective_refresh->add_partial( 'lawyer_lite_single_post_date_hide', array(
		'selector' => '.single-post .page-box-single',
		'render_callback' => 'lawyer_lite_customize_partial_lawyer_lite_single_post_date_hide',
	));

	$wp_customize->add_setting('lawyer_lite_single_post_date_hide',array(
       'default' => true,
       'sanitize_callback'	=> 'lawyer_lite_sanitize_checkbox'
   ));
   $wp_customize->add_control('lawyer_lite_single_post_date_hide',array(
       'type' => 'checkbox',
       'label' => __('Single Post Date','lawyer-lite'),
       'section' => 'lawyer_lite_single_post'
   ));

	$wp_customize->add_setting('lawyer_lite_single_post_date_icon',array(
		'default'	=> 'fa fa-calendar',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control(new Lawyer_Lite_Icon_Changer(
        $wp_customize,'lawyer_lite_single_post_date_icon',array(
		'label'	=> __('Single Post Date Icon','lawyer-lite'),
		'transport' => 'refresh',
		'section'	=> 'lawyer_lite_single_post',
		'type'		=> 'icon'
	)));

   $wp_customize->add_setting('lawyer_lite_single_post_author_hide',array(
       'default' => true,
       'sanitize_callback'	=> 'lawyer_lite_sanitize_checkbox'
   ));
   $wp_customize->add_control('lawyer_lite_single_post_author_hide',array(
       'type' => 'checkbox',
       'label' => __('Single Post Author','lawyer-lite'),
       'section' => 'lawyer_lite_single_post'
   ));

	$wp_customize->add_setting('lawyer_lite_single_post_author_icon',array(
		'default'	=> 'fa fa-user',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control(new Lawyer_Lite_Icon_Changer(
        $wp_customize,'lawyer_lite_single_post_author_icon',array(
		'label'	=> __('Single Post Author Icon','lawyer-lite'),
		'transport' => 'refresh',
		'section'	=> 'lawyer_lite_single_post',
		'type'		=> 'icon'
	)));

   $wp_customize->add_setting('lawyer_lite_single_post_comment_hide',array(
       'default' => true,
       'sanitize_callback'	=> 'lawyer_lite_sanitize_checkbox'
   ));
   $wp_customize->add_control('lawyer_lite_single_post_comment_hide',array(
       'type' => 'checkbox',
       'label' => __('Single Post Comments','lawyer-lite'),
       'section' => 'lawyer_lite_single_post'
   ));

	$wp_customize->add_setting('lawyer_lite_single_post_comment_icon',array(
		'default'	=> 'fas fa-comments',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control(new Lawyer_Lite_Icon_Changer(
        $wp_customize,'lawyer_lite_single_post_comment_icon',array(
		'label'	=> __('Single Post Comments Icon','lawyer-lite'),
		'transport' => 'refresh',
		'section'	=> 'lawyer_lite_single_post',
		'type'		=> 'icon'
	)));

   $wp_customize->add_setting('lawyer_lite_single_post_time_hide',array(
       'default' => true,
       'sanitize_callback'	=> 'lawyer_lite_sanitize_checkbox'
   ));
   $wp_customize->add_control('lawyer_lite_single_post_time_hide',array(
       'type' => 'checkbox',
       'label' => __('Single Post Time','lawyer-lite'),
       'section' => 'lawyer_lite_single_post'
   ));

	$wp_customize->add_setting('lawyer_lite_single_post_time_icon',array(
		'default'	=> 'fas fa-clock',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control(new Lawyer_Lite_Icon_Changer(
        $wp_customize,'lawyer_lite_single_post_time_icon',array(
		'label'	=> __('Single Post Time Icon','lawyer-lite'),
		'transport' => 'refresh',
		'section'	=> 'lawyer_lite_single_post',
		'type'		=> 'icon'
	)));

	$wp_customize->add_setting('lawyer_lite_tags_hide',array(
		'default' => true,
		'sanitize_callback'	=> 'lawyer_lite_sanitize_checkbox'
	));
	$wp_customize->add_control('lawyer_lite_tags_hide',array(
		'type' => 'checkbox',
		'label' => __('Single Post Tags','lawyer-lite'),
		'section' => 'lawyer_lite_single_post'
	));

	$wp_customize->add_setting('lawyer_lite_show_featured_image_single_post',array(
		'default' => true,
		'sanitize_callback'	=> 'lawyer_lite_sanitize_checkbox'
	));
	$wp_customize->add_control('lawyer_lite_show_featured_image_single_post',array(
		'type' => 'checkbox',
		'label' => __('Single Post Image','lawyer-lite'),
		'section' => 'lawyer_lite_single_post'
	));

    $wp_customize->add_setting( 'lawyer_lite_single_post_img_border_radius', array(
		'default'=> 0,
		'sanitize_callback'	=> 'lawyer_lite_sanitize_float',
	) );
	$wp_customize->add_control( 'lawyer_lite_single_post_img_border_radius', array(
		'label'       => esc_html__( 'Single Post Image Border Radius','lawyer-lite' ),
		'section'     => 'lawyer_lite_single_post',
		'type'        => 'number',
		'input_attrs' => array(
			'step'             => 1,
			'min'              => 0,
			'max'              => 100,
		),
	) );

	$wp_customize->add_setting( 'lawyer_lite_single_post_img_box_shadow',array(
		'default' => 0,
		'sanitize_callback'    => 'lawyer_lite_sanitize_float',
	));
	$wp_customize->add_control('lawyer_lite_single_post_img_box_shadow',array(
		'label' => esc_html__( 'Single Post Image Shadow','lawyer-lite' ),
		'section' => 'lawyer_lite_single_post',
		'input_attrs' => array(
			'min' => 0,
			'max' => 50,
			'step' => 1,
		),
		'type' => 'number'
	));

	$wp_customize->add_setting('lawyer_lite_single_post_first_caps',array(
        'default' => false,
        'sanitize_callback' => 'lawyer_lite_sanitize_checkbox',
    ));
	$wp_customize->add_control( 'lawyer_lite_single_post_first_caps',array(
		'label' => esc_html__('First Cap (First Capital Letter)', 'lawyer-lite'),
		'type' => 'checkbox',
		'section' => 'lawyer_lite_single_post',
	));

    $wp_customize->add_setting('lawyer_lite_show_single_post_pagination',array(
        'default' => true,
        'sanitize_callback'	=> 'lawyer_lite_sanitize_checkbox'
    ));
    $wp_customize->add_control('lawyer_lite_show_single_post_pagination',array(
        'type' => 'checkbox',
        'label' => __('Single Post Pagination','lawyer-lite'),
        'section' => 'lawyer_lite_single_post'
    ));

   $wp_customize->add_setting( 'lawyer_lite_post_comment',array(
		'default' => true,
      	'sanitize_callback'	=> 'lawyer_lite_sanitize_checkbox'
    ) );
	$wp_customize->add_control('lawyer_lite_post_comment',array(
       'type' => 'checkbox',
       'label' => __('Single Post Comment Box','lawyer-lite'),
       'section' => 'lawyer_lite_single_post'
    ));

	$wp_customize->add_setting( 'lawyer_lite_single_post_breadcrumb',array(
		'default' => false,
		'transport' => 'refresh',
      	'sanitize_callback'	=> 'lawyer_lite_sanitize_checkbox'
    ) );
   $wp_customize->add_control('lawyer_lite_single_post_breadcrumb',array(
    	'type' => 'checkbox',
        'label' => __( 'Show / Hide Single Post Breadcrumb','lawyer-lite' ),
        'section' => 'lawyer_lite_single_post'
    ));

   $wp_customize->add_setting('lawyer_lite_category_show_hide',array(
       'default' => true,
       'sanitize_callback'	=> 'lawyer_lite_sanitize_checkbox'
    ));
   $wp_customize->add_control('lawyer_lite_category_show_hide',array(
       'type' => 'checkbox',
       'label' => __('Single Post Category','lawyer-lite'),
       'section' => 'lawyer_lite_single_post'
    ));

   $wp_customize->add_setting('lawyer_lite_title_comment_form',array(
       'default' => __('Leave a Reply','lawyer-lite'),
       'sanitize_callback'	=> 'sanitize_text_field'
    ));
   $wp_customize->add_control('lawyer_lite_title_comment_form',array(
       'type' => 'text',
       'label' => __('Comment Form Heading Text','lawyer-lite'),
       'section' => 'lawyer_lite_single_post'
    ));

   $wp_customize->add_setting('lawyer_lite_comment_form_button_content',array(
       'default' => __('Post Comment','lawyer-lite'),
       'sanitize_callback'	=> 'sanitize_text_field'
    ));
   $wp_customize->add_control('lawyer_lite_comment_form_button_content',array(
       'type' => 'text',
       'label' => __('Comment Form Button Text','lawyer-lite'),
       'section' => 'lawyer_lite_single_post'
    ));

   //Comment Textarea Width
   $wp_customize->add_setting( 'lawyer_lite_comment_width', array(
		'default'=> '100',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control(
	   'lawyer_lite_comment_width', array(
		'label'  => __('Comment Textarea Width','lawyer-lite'),
		'section'  => 'lawyer_lite_single_post',
		'description' => __('Measurement is in %.','lawyer-lite'),
		'input_attrs' => array(
		   'step'=> 1,
		   'min' => 0,
		   'max' => 100,
		),
		'type'		=> 'number'
   ));

   $wp_customize->add_setting( 'lawyer_lite_single_post_meta_seperator', array(
		'default'   => '|',
		'sanitize_callback'	=> 'sanitize_text_field'
	) );
	$wp_customize->add_control( 'lawyer_lite_single_post_meta_seperator', array(
		'label'       => esc_html__( 'Single Post Meta Box Seperator','lawyer-lite' ),
		'section'     => 'lawyer_lite_single_post',
		'description' => __('Here you can add the seperator for meta box. e.g. "|",  ",", "/", etc. ','lawyer-lite'),
		'type'        => 'text',
		'settings'    => 'lawyer_lite_single_post_meta_seperator',
	) );

	//Grid Post Settings
	$wp_customize->add_section('lawyer_lite_grid_post',array(
		'title'	=> __('Grid Post Settings','lawyer-lite'),
		'panel' => 'lawyer_lite_panel_id',
	));

	$wp_customize->add_setting('lawyer_lite_grid_post_premium_info',array(
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('lawyer_lite_grid_post_premium_info',array(
		'type'=> 'hidden',
		'description' => "<p>". esc_html__('Upgrade to premium for more features.','lawyer-lite') ."</p><a target='_blank' href='". esc_url(LAWYER_LITE_BUY_NOW) ." '>". esc_html__('Upgrade to Pro','lawyer-lite') ."</a>",
		'section'=> 'lawyer_lite_grid_post'
	));

	$wp_customize->add_setting('lawyer_lite_grid_post_date',array(
       'default' => true,
       'sanitize_callback'	=> 'lawyer_lite_sanitize_checkbox'
    ));
    $wp_customize->add_control('lawyer_lite_grid_post_date',array(
       'type' => 'checkbox',
       'label' => __('Post Date','lawyer-lite'),
       'section' => 'lawyer_lite_grid_post'
    ));

	$wp_customize->add_setting('lawyer_lite_grid_post_date_icon',array(
		'default'	=> 'fa fa-calendar',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control(new Lawyer_Lite_Icon_Changer(
        $wp_customize,'lawyer_lite_grid_post_date_icon',array(
		'label'	=> __('Date Icon','lawyer-lite'),
		'transport' => 'refresh',
		'section'	=> 'lawyer_lite_grid_post',
		'type'		=> 'icon'
	)));

	$wp_customize->add_setting('lawyer_lite_grid_post_author',array(
       'default' => true,
       'sanitize_callback'	=> 'lawyer_lite_sanitize_checkbox'
    ));
    $wp_customize->add_control('lawyer_lite_grid_post_author',array(
       'type' => 'checkbox',
       'label' => __('Post Author','lawyer-lite'),
       'section' => 'lawyer_lite_grid_post'
    ));

	$wp_customize->add_setting('lawyer_lite_grid_post_author_icon',array(
		'default'	=> 'fa fa-user',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control(new Lawyer_Lite_Icon_Changer(
        $wp_customize,'lawyer_lite_grid_post_author_icon',array(
		'label'	=> __('Author Icon','lawyer-lite'),
		'transport' => 'refresh',
		'section'	=> 'lawyer_lite_grid_post',
		'type'		=> 'icon'
	)));

	$wp_customize->add_setting('lawyer_lite_grid_post_comment',array(
       'default' => true,
       'sanitize_callback'	=> 'lawyer_lite_sanitize_checkbox'
    ));
    $wp_customize->add_control('lawyer_lite_grid_post_comment',array(
       'type' => 'checkbox',
       'label' => __('Post Comment','lawyer-lite'),
       'section' => 'lawyer_lite_grid_post'
    ));

	$wp_customize->add_setting('lawyer_lite_grid_post_comment_icon',array(
		'default'	=> 'fas fa-comments',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control(new Lawyer_Lite_Icon_Changer(
        $wp_customize,'lawyer_lite_grid_post_comment_icon',array(
		'label'	=> __('Comment Icon','lawyer-lite'),
		'transport' => 'refresh',
		'section'	=> 'lawyer_lite_grid_post',
		'type'		=> 'icon'
	)));

	$wp_customize->add_setting('lawyer_lite_grid_post_time',array(
       'default' => true,
       'sanitize_callback'	=> 'lawyer_lite_sanitize_checkbox'
    ));
    $wp_customize->add_control('lawyer_lite_grid_post_time',array(
       'type' => 'checkbox',
       'label' => __('Post Time','lawyer-lite'),
       'section' => 'lawyer_lite_grid_post'
    ));

	$wp_customize->add_setting('lawyer_lite_grid_post_time_icon',array(
		'default'	=> 'fas fa-clock',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control(new Lawyer_Lite_Icon_Changer(
        $wp_customize,'lawyer_lite_grid_post_time_icon',array(
		'label'	=> __('Time Icon','lawyer-lite'),
		'transport' => 'refresh',
		'section'	=> 'lawyer_lite_grid_post',
		'type'		=> 'icon'
	)));

	$wp_customize->add_setting('lawyer_lite_grid_post_alignment',array(
	    'default' => 'Left',
	    'transport' => 'refresh',
	    'sanitize_callback' => 'lawyer_lite_sanitize_choices'
	));
	$wp_customize->add_control('lawyer_lite_grid_post_alignment',array(
	    'type' => 'select',
	    'label' => __('Grid Post Alignment','lawyer-lite'),
	    'section' => 'lawyer_lite_grid_post',
	    'choices' => array(
	    	'Left' => __('Left','lawyer-lite'),
	        'Center' => __('Center','lawyer-lite'),
	        'Right' => __('Right','lawyer-lite')
	    ),
	) );

	$wp_customize->add_setting('lawyer_lite_grid_post_description_option',array(
    	'default'   => 'Excerpt Content',
        'sanitize_callback' => 'lawyer_lite_sanitize_choices'
	));
	$wp_customize->add_control('lawyer_lite_grid_post_description_option',array(
        'type' => 'radio',
        'label' => __('Post Description Length','lawyer-lite'),
        'section' => 'lawyer_lite_grid_post',
        'choices' => array(
            'No Content' => __('No Content','lawyer-lite'),
            'Excerpt Content' => __('Excerpt Content','lawyer-lite'),
            'Full Content' => __('Full Content','lawyer-lite'),
        ),
	) );

   $wp_customize->add_setting( 'lawyer_lite_grid_excerpt_number', array(
		'default'              => 20,
		'sanitize_callback'	=> 'absint',
	) );
	$wp_customize->add_control( 'lawyer_lite_grid_excerpt_number', array(
		'label'       => esc_html__( 'Excerpt length','lawyer-lite' ),
		'section'     => 'lawyer_lite_grid_post',
		'type'        => 'number',
		'settings'    => 'lawyer_lite_grid_excerpt_number',
		'input_attrs' => array(
			'step'             => 2,
			'min'              => 0,
			'max'              => 50,
		),
	) );

	$wp_customize->add_setting( 'lawyer_lite_grid_post_suffix_option', array(
		'default'   => __('...','lawyer-lite'),
		'sanitize_callback'	=> 'sanitize_text_field'
	) );
	$wp_customize->add_control( 'lawyer_lite_grid_post_suffix_option', array(
		'label'       => esc_html__( 'Excerpt Indicator Option','lawyer-lite' ),
		'section'     => 'lawyer_lite_grid_post',
		'type'        => 'text',
		'settings'    => 'lawyer_lite_grid_post_suffix_option',
	) );

	$wp_customize->add_setting( 'lawyer_lite_metabox_separator_grid_post', array(
		'default'   => '|',
		'sanitize_callback'	=> 'sanitize_text_field'
	) );
	$wp_customize->add_control( 'lawyer_lite_metabox_separator_grid_post', array(
		'label'       => esc_html__( 'Meta Box Separator','lawyer-lite' ),
		'input_attrs' => array(
            'placeholder' => __( 'Add Meta Separator. e.g.: "|", "/", etc.', 'lawyer-lite' ),
        ),
		'section'     => 'lawyer_lite_grid_post',
		'type'        => 'text',
		'settings'    => 'lawyer_lite_metabox_separator_grid_post',
	) );

   	$wp_customize->add_setting('lawyer_lite_show_featured_image_grid_post',array(
       'default' => true,
       'sanitize_callback'	=> 'lawyer_lite_sanitize_checkbox'
    ));
   	$wp_customize->add_control('lawyer_lite_show_featured_image_grid_post',array(
       'type' => 'checkbox',
       'label' => __('Grid Post Image','lawyer-lite'),
       'section' => 'lawyer_lite_grid_post'
    ));

    $wp_customize->add_setting( 'lawyer_lite_img_border_radius_grid_post', array(
		'default'=> 0,
		'sanitize_callback'	=> 'lawyer_lite_sanitize_float',
	) );
	$wp_customize->add_control( 'lawyer_lite_img_border_radius_grid_post', array(
		'label'       => esc_html__( 'Grid Post Image Border Radius','lawyer-lite' ),
		'section'     => 'lawyer_lite_grid_post',
		'type'        => 'number',
		'input_attrs' => array(
			'step'             => 1,
			'min'              => 0,
			'max'              => 100,
		),
	) );

	$wp_customize->add_setting('lawyer_lite_display_grid_page_post',array(
        'default' => 'In Box',
        'sanitize_callback' => 'lawyer_lite_sanitize_choices'
	));
	$wp_customize->add_control('lawyer_lite_display_grid_page_post',array(
        'type' => 'radio',
        'label' => __('Display Blog Page Post :','lawyer-lite'),
        'section' => 'lawyer_lite_grid_post',
        'choices' => array(
            'In Box' => __('In Box','lawyer-lite'),
            'Without Box' => __('Without Box','lawyer-lite'),
        ),
	) );

	//Related Post Settings
	$wp_customize->add_section('lawyer_lite_related_post',array(
		'title'	=> __('Related Post Settings','lawyer-lite'),
		'panel' => 'lawyer_lite_panel_id',
	));

	$wp_customize->add_setting('lawyer_lite_related_post_premium_info',array(
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('lawyer_lite_related_post_premium_info',array(
		'type'=> 'hidden',
		'description' => "<p>". esc_html__('Upgrade to premium for more features.','lawyer-lite') ."</p><a target='_blank' href='". esc_url(LAWYER_LITE_BUY_NOW) ." '>". esc_html__('Upgrade to Pro','lawyer-lite') ."</a>",
		'section'=> 'lawyer_lite_related_post'
	));

	$wp_customize->selective_refresh->add_partial( 'lawyer_lite_show_related_post', array(
		'selector' => '.related-posts',
		'render_callback' => 'lawyer_lite_customize_partial_lawyer_lite_show_related_post',
	));

   $wp_customize->add_setting( 'lawyer_lite_show_related_post',array(
		'default' => true,
      'sanitize_callback'	=> 'lawyer_lite_sanitize_checkbox'
   ) );
   $wp_customize->add_control('lawyer_lite_show_related_post',array(
    	'type' => 'checkbox',
      'label' => __( 'Related Post','lawyer-lite' ),
      'section' => 'lawyer_lite_related_post'
   ));

   $wp_customize->add_setting('lawyer_lite_related_posts_taxanomies_options',array(
      'default' => 'categories',
      'sanitize_callback' => 'lawyer_lite_sanitize_choices'
	));
	$wp_customize->add_control('lawyer_lite_related_posts_taxanomies_options',array(
        'type' => 'radio',
        'label' => __('Related Post Taxonomies','lawyer-lite'),
        'section' => 'lawyer_lite_related_post',
        'choices' => array(
            'categories' => __('Categories','lawyer-lite'),
            'tags' => __('Tags','lawyer-lite'),
        ),
	) );

	$wp_customize->add_setting('lawyer_lite_related_post_title',array(
		'default'=> __('Related Posts','lawyer-lite'),
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('lawyer_lite_related_post_title',array(
		'label'	=> __('Related Post Title','lawyer-lite'),
		'section'=> 'lawyer_lite_related_post',
		'type'=> 'text'
	));

	$wp_customize->add_setting('lawyer_lite_show_featured_image_related_post',array(
		'default' => true,
		'sanitize_callback'	=> 'lawyer_lite_sanitize_checkbox'
	));
	$wp_customize->add_control('lawyer_lite_show_featured_image_related_post',array(
		'type' => 'checkbox',
		'label' => __('Related Post Image','lawyer-lite'),
		'section' => 'lawyer_lite_related_post'
	));

    $wp_customize->add_setting('lawyer_lite_related_posts_number',array(
		'default'=> 3,
		'sanitize_callback'	=> 'lawyer_lite_sanitize_float',
	));
	$wp_customize->add_control('lawyer_lite_related_posts_number',array(
		'label'	=> __('Related Post Number','lawyer-lite'),
		'section'=> 'lawyer_lite_related_post',
		'type'=> 'number',
		'input_attrs' => array(
            'step'             => 1,
			'min'              => 0,
			'max'              => 50,
        ),
	));

	$wp_customize->add_setting('lawyer_lite_related_post_excerpt_number',array(
		'default'=> 20,
		'sanitize_callback'	=> 'lawyer_lite_sanitize_float',
	));
	$wp_customize->add_control('lawyer_lite_related_post_excerpt_number',array(
		'label'	=> __('Related Post Content Limit','lawyer-lite'),
		'section'=> 'lawyer_lite_related_post',
		'type'=> 'number',
		'input_attrs' => array(
         'step'             => 1,
			'min'              => 0,
			'max'              => 50,
        ),
	));

	$wp_customize->add_setting('lawyer_lite_related_post_date_hide',array(
       'default' => true,
       'sanitize_callback'	=> 'lawyer_lite_sanitize_checkbox'
    ));
    $wp_customize->add_control('lawyer_lite_related_post_date_hide',array(
       'type' => 'checkbox',
       'label' => __('Post Date','lawyer-lite'),
       'section' => 'lawyer_lite_related_post'
    ));

	$wp_customize->add_setting('lawyer_lite_related_post_date_icon',array(
		'default'	=> 'fa fa-calendar',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control(new Lawyer_Lite_Icon_Changer(
        $wp_customize,'lawyer_lite_related_post_date_icon',array(
		'label'	=> __('Post Date Icon','lawyer-lite'),
		'transport' => 'refresh',
		'section'	=> 'lawyer_lite_related_post',
		'type'		=> 'icon'
	)));

	$wp_customize->add_setting('lawyer_lite_related_button_text',array(
		'default'=> esc_html__('Read More','lawyer-lite'),
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('lawyer_lite_related_button_text',array(
		'label'	=> esc_html__('Add Button Text','lawyer-lite'),
		'input_attrs' => array(
        'placeholder' => esc_html__( 'Read More', 'lawyer-lite' ),
        ),
		'section'=> 'lawyer_lite_related_post',
		'type'=> 'text'
	));

	//Layouts
	$wp_customize->add_section( 'lawyer_lite_left_right', array(
    	'title'      => __( 'Layout Settings', 'lawyer-lite' ),
		'priority'   => null,
		'panel' => 'lawyer_lite_panel_id'
	) );

	$wp_customize->add_setting('lawyer_lite_left_right_premium_info',array(
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('lawyer_lite_left_right_premium_info',array(
		'type'=> 'hidden',
		'description' => "<p>". esc_html__('Upgrade to premium for more features.','lawyer-lite') ."</p><a target='_blank' href='". esc_url(LAWYER_LITE_BUY_NOW) ." '>". esc_html__('Upgrade to Pro','lawyer-lite') ."</a>",
		'section'=> 'lawyer_lite_left_right'
	));

	$wp_customize->add_setting('lawyer_lite_theme_options',array(
        'default' => 'Default',
        'sanitize_callback' => 'lawyer_lite_sanitize_choices'
	));
	$wp_customize->add_control('lawyer_lite_theme_options',array(
        'type' => 'radio',
        'label' => __('Container Box','lawyer-lite'),
        'description' => __('Here you can change the Width layout. ','lawyer-lite'),
        'section' => 'lawyer_lite_left_right',
        'choices' => array(
            'Default' => __('Default','lawyer-lite'),
            'Container' => __('Container','lawyer-lite'),
            'Box Container' => __('Box Container','lawyer-lite'),
        ),
	) );

	$wp_customize->add_setting('lawyer_lite_preloader_option',array(
       'default' => false,
       'sanitize_callback'	=> 'lawyer_lite_sanitize_checkbox'
    ));
   $wp_customize->add_control('lawyer_lite_preloader_option',array(
       'type' => 'checkbox',
       'label' => __('Show / Hide Preloader','lawyer-lite'),
       'section' => 'lawyer_lite_left_right'
    ));

   $wp_customize->add_setting('lawyer_lite_preloader_type_options', array(
		'default'           => 'Preloader 1',
		'sanitize_callback' => 'lawyer_lite_sanitize_choices',
	));
	$wp_customize->add_control('lawyer_lite_preloader_type_options',array(
		'type'           => 'radio',
		'label'          => __('Preloader Type', 'lawyer-lite'),
		'section'        => 'lawyer_lite_left_right',
		'choices'        => array(
			'Preloader 1'  => __('Preloader 1', 'lawyer-lite'),
			'Preloader 2' => __('Preloader 2', 'lawyer-lite'),
		),
	));

	$wp_customize->add_setting('lawyer_lite_preloader_bg_image',array(
		'default'	=> '',
		'sanitize_callback'	=> 'esc_url_raw',
	));
	$wp_customize->add_control( new WP_Customize_Image_Control($wp_customize,'lawyer_lite_preloader_bg_image',array(
        'label' => __('Preloader Background Image','lawyer-lite'),
        'section' => 'lawyer_lite_left_right'
	)));

   $wp_customize->add_setting( 'lawyer_lite_loader_background_color_first', array(
	    'default' => '',
	    'sanitize_callback' => 'sanitize_hex_color'
  	));
  	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'lawyer_lite_loader_background_color_first', array(
  		'label' => __('Background Color for Preloader', 'lawyer-lite'),
	   'section' => 'lawyer_lite_left_right',
	   'settings' => 'lawyer_lite_loader_background_color_first',
  	)));

	$wp_customize->add_setting( 'lawyer_lite_breadcrumb_color', array(
	   'default' => '#000',
	   'sanitize_callback' => 'sanitize_hex_color'
  	));
  	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'lawyer_lite_breadcrumb_color', array(
  		'label' => __('Breadcrumb Color', 'lawyer-lite'),
	   'section' => 'lawyer_lite_left_right',
	   'settings' => 'lawyer_lite_breadcrumb_color',
  	)));

  	$wp_customize->add_setting( 'lawyer_lite_breadcrumb_bg_color', array(
	   'default' => '',
	   'sanitize_callback' => 'sanitize_hex_color'
  	));
  	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'lawyer_lite_breadcrumb_bg_color', array(
  		'label' => __('Breadcrumb Background Color', 'lawyer-lite'),
	   'section' => 'lawyer_lite_left_right',
	   'settings' => 'lawyer_lite_breadcrumb_bg_color',
  	)));

	$wp_customize->add_setting( 'lawyer_lite_single_page_breadcrumb',array(
		'default' => false,
		'sanitize_callback'	=> 'lawyer_lite_sanitize_checkbox'
	) );
	$wp_customize->add_control('lawyer_lite_single_page_breadcrumb',array(
		'type' => 'checkbox',
		'label' => __( 'Show / Hide Single Page Breadcrumb','lawyer-lite' ),
		'section' => 'lawyer_lite_left_right'
		));

	// Add Settings and Controls for Layout
	$wp_customize->add_setting('lawyer_lite_layout_options',array(
        'default' => 'Right Sidebar',
        'sanitize_callback' => 'lawyer_lite_sanitize_choices'	        
	)  );
	$wp_customize->add_control('lawyer_lite_layout_options',array(
	    'type' => 'radio',
	    'label' => __('Blog Post Layouts','lawyer-lite'),
	    'section' => 'lawyer_lite_left_right',
	    'choices' => array(
	        'Left Sidebar' => __('Left Sidebar','lawyer-lite'),
	        'Right Sidebar' => __('Right Sidebar','lawyer-lite'),
	        'One Column' => __('One Column','lawyer-lite'),
	        'Three Columns' => __('Three Columns','lawyer-lite'),
	        'Four Columns' => __('Four Columns','lawyer-lite'),
	        'Grid Layout' => __('Grid Layout','lawyer-lite')
	    ),
	) );

	$wp_customize->add_setting('lawyer_lite_single_post_sidebar_layout', array(
		'default'           => 'Right Sidebar',
		'sanitize_callback' => 'lawyer_lite_sanitize_choices',
	));
	$wp_customize->add_control('lawyer_lite_single_post_sidebar_layout',array(
		'type'           => 'radio',
		'label'          => __('Single Post Layouts', 'lawyer-lite'),
		'section'        => 'lawyer_lite_left_right',
		'choices'        => array(
			'Left Sidebar'  => __('Left Sidebar', 'lawyer-lite'),
			'Right Sidebar' => __('Right Sidebar', 'lawyer-lite'),
			'One Column'    => __('One Column', 'lawyer-lite'),
		),
	));

	$wp_customize->add_setting('lawyer_lite_single_page_sidebar_layout', array(
		'default'           => 'One Column',
		'sanitize_callback' => 'lawyer_lite_sanitize_choices',
	));
	$wp_customize->add_control('lawyer_lite_single_page_sidebar_layout',array(
		'type'           => 'radio',
		'label'          => __('Single Page Layouts', 'lawyer-lite'),
		'section'        => 'lawyer_lite_left_right',
		'choices'        => array(
			'Left Sidebar'  => __('Left Sidebar', 'lawyer-lite'),
			'Right Sidebar' => __('Right Sidebar', 'lawyer-lite'),
			'One Column'    => __('One Column', 'lawyer-lite'),
		),
	));

	//no Result Found
	$wp_customize->add_section('lawyer_lite_noresult_found',array(
		'title'	=> __('No Result Found','lawyer-lite'),
		'panel' => 'lawyer_lite_panel_id',
	));	

	$wp_customize->add_setting('lawyer_lite_noresult_premium_info',array(
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('lawyer_lite_noresult_premium_info',array(
		'type'=> 'hidden',
		'description' => "<p>". esc_html__('Upgrade to premium for more features.','lawyer-lite') ."</p><a target='_blank' href='". esc_url(LAWYER_LITE_BUY_NOW) ." '>". esc_html__('Upgrade to Pro','lawyer-lite') ."</a>",
		'section'=> 'lawyer_lite_noresult_found'
	));

	$wp_customize->add_setting('lawyer_lite_nosearch_found_title',array(
		'default'=> __('Nothing Found','lawyer-lite'),
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('lawyer_lite_nosearch_found_title',array(
		'label'	=> __('No Result Found Title','lawyer-lite'),
		'section'=> 'lawyer_lite_noresult_found',
		'type'=> 'text'
	));

	$wp_customize->add_setting('lawyer_lite_nosearch_found_content',array(
		'default'=> __('Sorry, but nothing matched your search terms. Please try again with some different keywords.','lawyer-lite'),
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('lawyer_lite_nosearch_found_content',array(
		'label'	=> __('No Result Found Content','lawyer-lite'),
		'section'=> 'lawyer_lite_noresult_found',
		'type'=> 'text'
	));

	$wp_customize->add_setting('lawyer_lite_show_noresult_search',array(
       'default' => true,
       'sanitize_callback'	=> 'lawyer_lite_sanitize_checkbox'
    ));
    $wp_customize->add_control('lawyer_lite_show_noresult_search',array(
       'type' => 'checkbox',
       'label' => __('No Result search','lawyer-lite'),
       'section' => 'lawyer_lite_noresult_found'
    ));

	//404 Page Setting
	$wp_customize->add_section('lawyer_lite_404_page_setting',array(
		'title'	=> __('404 Page','lawyer-lite'),
		'panel' => 'lawyer_lite_panel_id',
	));	

	$wp_customize->add_setting('lawyer_lite_404_page_premium_info',array(
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('lawyer_lite_404_page_premium_info',array(
		'type'=> 'hidden',
		'description' => "<p>". esc_html__('Upgrade to premium for more features.','lawyer-lite') ."</p><a target='_blank' href='". esc_url(LAWYER_LITE_BUY_NOW) ." '>". esc_html__('Upgrade to Pro','lawyer-lite') ."</a>",
		'section'=> 'lawyer_lite_404_page_setting'
	));

	$wp_customize->add_setting('lawyer_lite_title_404_page',array(
		'default'=> __('404 Not Found', 'lawyer-lite'),
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('lawyer_lite_title_404_page',array(
		'label'	=> __('404 Page Title','lawyer-lite'),
		'section'=> 'lawyer_lite_404_page_setting',
		'type'=> 'text'
	));

	$wp_customize->add_setting('lawyer_lite_content_404_page',array(
		'default'=> __('Looks like you have taken a wrong turn&hellip. Dont worry&hellip it happens to the best of us.', 'lawyer-lite'),
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('lawyer_lite_content_404_page',array(
		'label'	=> __('404 Page Content','lawyer-lite'),
		'section'=> 'lawyer_lite_404_page_setting',
		'type'=> 'text'
	));

	$wp_customize->add_setting('lawyer_lite_button_404_page',array(
		'default'=> __('Back to Home Page', 'lawyer-lite'),
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('lawyer_lite_button_404_page',array(
		'label'	=> __('404 Page Button','lawyer-lite'),
		'section'=> 'lawyer_lite_404_page_setting',
		'type'=> 'text'
	));

	//Responsive Media Settings
	$wp_customize->add_section('lawyer_lite_responsive_setting',array(
		'title'	=> __('Responsive Settings','lawyer-lite'),
		'panel' => 'lawyer_lite_panel_id',
	));

	$wp_customize->add_setting('lawyer_lite_responsive_premium_info',array(
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('lawyer_lite_responsive_premium_info',array(
		'type'=> 'hidden',
		'description' => "<p>". esc_html__('Upgrade to premium for more features.','lawyer-lite') ."</p><a target='_blank' href='". esc_url(LAWYER_LITE_BUY_NOW) ." '>". esc_html__('Upgrade to Pro','lawyer-lite') ."</a>",
		'section'=> 'lawyer_lite_responsive_setting'
	));

	$wp_customize->add_setting('lawyer_lite_button_alignment',array(
        'default' => 'Left',
        'sanitize_callback' => 'lawyer_lite_sanitize_choices'
	));
	$wp_customize->add_control('lawyer_lite_button_alignment',array(
        'type' => 'select',
        'label' => __('Menu Button Alignment','lawyer-lite'),
        'section' => 'lawyer_lite_responsive_setting',
        'choices' => array(
            'Left' => __('Left','lawyer-lite'),
            'Right' => __('Right','lawyer-lite'),
            'Center' => __('Center','lawyer-lite'),
        ),
	) );

	// taggle button color
    $wp_customize->add_setting( 'lawyer_lite_taggle_menu_bg_color_settings', array(
	    'default' => '#222',
	    'sanitize_callback' => 'sanitize_hex_color'
  	));
  	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'lawyer_lite_taggle_menu_bg_color_settings', array(
  		'label' => __('Toggle Menu Bg Color', 'lawyer-lite'),
	    'section' => 'lawyer_lite_responsive_setting',
	    'settings' => 'lawyer_lite_taggle_menu_bg_color_settings',
  	)));

	$wp_customize->add_setting('lawyer_lite_open_menu_icon',array(
		'default'	=> 'fas fa-bars',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control(new Lawyer_Lite_Icon_Changer(
        $wp_customize,'lawyer_lite_open_menu_icon',array(
		'label'	=> __('Open Menu Icon','lawyer-lite'),
		'transport' => 'refresh',
		'section'	=> 'lawyer_lite_responsive_setting',
		'type'		=> 'icon'
	)));

	$wp_customize->add_setting('lawyer_lite_close_menu_icon',array(
		'default'	=> 'far fa-times-circle',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control(new Lawyer_Lite_Icon_Changer(
        $wp_customize,'lawyer_lite_close_menu_icon',array(
		'label'	=> __('Close Menu Icon','lawyer-lite'),
		'transport' => 'refresh',
		'section'	=> 'lawyer_lite_responsive_setting',
		'type'		=> 'icon'
	)));

	$wp_customize->add_setting('lawyer_lite_mobile_search_option',array(
       'default' => true,
       'sanitize_callback'	=> 'lawyer_lite_sanitize_checkbox'
    ));
   $wp_customize->add_control('lawyer_lite_mobile_search_option',array(
       'type' => 'checkbox',
       'label' => __('Search','lawyer-lite'),
       'section' => 'lawyer_lite_responsive_setting'
    ));

   $wp_customize->add_setting('lawyer_lite_responsive_sticky_header',array(
       'default' => false,
       'sanitize_callback'	=> 'lawyer_lite_sanitize_checkbox'
    ));
   $wp_customize->add_control('lawyer_lite_responsive_sticky_header',array(
       'type' => 'checkbox',
       'label' => __('Sticky Header','lawyer-lite'),
       'section' => 'lawyer_lite_responsive_setting'
    ));

   $wp_customize->add_setting('lawyer_lite_responsive_slider',array(
       'default' => true,
       'sanitize_callback'	=> 'lawyer_lite_sanitize_checkbox'
    ));
   $wp_customize->add_control('lawyer_lite_responsive_slider',array(
       'type' => 'checkbox',
       'label' => __('Slider','lawyer-lite'),
       'section' => 'lawyer_lite_responsive_setting'
    ));

   $wp_customize->add_setting('lawyer_lite_responsive_scroll',array(
       'default' => true,
       'sanitize_callback'	=> 'lawyer_lite_sanitize_checkbox'
    ));
   $wp_customize->add_control('lawyer_lite_responsive_scroll',array(
       'type' => 'checkbox',
       'label' => __('Scroll To Top','lawyer-lite'),
       'section' => 'lawyer_lite_responsive_setting'
    ));

   $wp_customize->add_setting('lawyer_lite_responsive_sidebar',array(
       'default' => true,
       'sanitize_callback'	=> 'lawyer_lite_sanitize_checkbox'
    ));
   $wp_customize->add_control('lawyer_lite_responsive_sidebar',array(
       'type' => 'checkbox',
       'label' => __('Sidebar','lawyer-lite'),
       'section' => 'lawyer_lite_responsive_setting'
    ));

   $wp_customize->add_setting('lawyer_lite_responsive_preloader',array(
       'default' => false,
       'sanitize_callback'	=> 'lawyer_lite_sanitize_checkbox'
    ));
   $wp_customize->add_control('lawyer_lite_responsive_preloader',array(
       'type' => 'checkbox',
       'label' => __('Preloader','lawyer-lite'),
       'section' => 'lawyer_lite_responsive_setting'
    ));

	//footer
	$wp_customize->add_section('lawyer_lite_footer_section',array(
		'title'	=> __('Footer Text','lawyer-lite'),
		'priority'	=> null,
		'panel' => 'lawyer_lite_panel_id',
	));

	$wp_customize->add_setting('lawyer_lite_footer_premium_info',array(
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('lawyer_lite_footer_premium_info',array(
		'type'=> 'hidden',
		'description' => "<p>". esc_html__('Upgrade to premium for more features.','lawyer-lite') ."</p><a target='_blank' href='". esc_url(LAWYER_LITE_BUY_NOW) ." '>". esc_html__('Upgrade to Pro','lawyer-lite') ."</a>",
		'section'=> 'lawyer_lite_footer_section'
	));

	$wp_customize->selective_refresh->add_partial( 'lawyer_lite_show_hide_footer', array(
		'selector' => '#footer',
		'render_callback' => 'lawyer_lite_customize_partial_lawyer_lite_show_hide_footer',
	));

	$wp_customize->add_setting('lawyer_lite_show_hide_footer',array(
		'default' => true,
		'sanitize_callback'	=> 'lawyer_lite_sanitize_checkbox'
	));
	$wp_customize->add_control('lawyer_lite_show_hide_footer',array(
     	'type' => 'checkbox',
      'label' => __('Show / Hide Footer','lawyer-lite'),
      'section' => 'lawyer_lite_footer_section',
	));

	$wp_customize->add_setting('lawyer_lite_footer_widget_areas',array(
        'default'           => 4,
	  'sanitize_callback' => 'lawyer_lite_sanitize_choices',
   ));
   $wp_customize->add_control('lawyer_lite_footer_widget_areas',array(
        'type'        => 'select',
        'label'       => __('Footer widget area', 'lawyer-lite'),
        'section'     => 'lawyer_lite_footer_section',
        'description' => __('Select the number of widget areas you want in the footer. After that, go to Appearance > Widgets and add your widgets.', 'lawyer-lite'),
        'choices' => array(
            '1'     => __('One', 'lawyer-lite'),
            '2'     => __('Two', 'lawyer-lite'),
            '3'     => __('Three', 'lawyer-lite'),
            '4'     => __('Four', 'lawyer-lite')
        ),
   ));

   $wp_customize->add_setting('lawyer_lite_footer_widget_bg_color', array(
		'default'           => '',
		'sanitize_callback' => 'sanitize_hex_color',
	));
	$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'lawyer_lite_footer_widget_bg_color', array(
		'label'    => __('Footer Widget Background Color', 'lawyer-lite'),
		'section'  => 'lawyer_lite_footer_section',
	)));

	$wp_customize->add_setting('lawyer_lite_footer_widget_bg_image',array(
		'default'	=> '',
		'sanitize_callback'	=> 'esc_url_raw',
	));
	$wp_customize->add_control( new WP_Customize_Image_Control($wp_customize,'lawyer_lite_footer_widget_bg_image',array(
      'label' => __('Footer Widget Background Image','lawyer-lite'),
      'section' => 'lawyer_lite_footer_section'
	)));

	$wp_customize->add_setting('lawyer_lite_footer_heading',array(
	    'default' => 'Left',
	    'transport' => 'refresh',
	    'sanitize_callback' => 'lawyer_lite_sanitize_choices'
	));
	$wp_customize->add_control('lawyer_lite_footer_heading',array(
	    'type' => 'select',
	    'label' => __('Footer Heading Alignment','lawyer-lite'),
	    'section' => 'lawyer_lite_footer_section',
	    'choices' => array(
	    	'Left' => __('Left','lawyer-lite'),
	        'Center' => __('Center','lawyer-lite'),
	        'Right' => __('Right','lawyer-lite')
	    ),
	) );

	$wp_customize->add_setting('lawyer_lite_footer_content',array(
	    'default' => 'Left',
	    'transport' => 'refresh',
	    'sanitize_callback' => 'lawyer_lite_sanitize_choices'
	));
	$wp_customize->add_control('lawyer_lite_footer_content',array(
	    'type' => 'select',
	    'label' => __('Footer Content Alignment','lawyer-lite'),
	    'section' => 'lawyer_lite_footer_section',
	    'choices' => array(
	    	'Left' => __('Left','lawyer-lite'),
	        'Center' => __('Center','lawyer-lite'),
	        'Right' => __('Right','lawyer-lite')
	    ),
	) );

	$wp_customize->add_setting('lawyer_lite_footer_font_size',array(
		'default'=> 24,
		'sanitize_callback'	=> 'lawyer_lite_sanitize_float'
	));
	$wp_customize->add_control('lawyer_lite_footer_font_size',array(
		'label'	=> __('Footer Heading Font Size','lawyer-lite'),
		'input_attrs' => array(
            'step'             => 1,
			'min'              => 0,
			'max'              => 50,
        ),
		'section'=> 'lawyer_lite_footer_section',
		'type'=> 'number'
	));

	$wp_customize->add_setting('lawyer_lite_footer_heading_font_weight',array(
        'default' => '600',
        'sanitize_callback' => 'lawyer_lite_sanitize_choices'
    ));
    $wp_customize->add_control('lawyer_lite_footer_heading_font_weight',array(
        'type' => 'select',
        'label' => __('Footer Heading Font Weight','lawyer-lite'),
        'section' => 'lawyer_lite_footer_section',
        'choices' => array(
            '100' => __('100','lawyer-lite'),
            '200' => __('200','lawyer-lite'),
            '300' => __('300','lawyer-lite'),
            '400' => __('400','lawyer-lite'),
            '500' => __('500','lawyer-lite'),
            '600' => __('600','lawyer-lite'),
            '700' => __('700','lawyer-lite'),
            '800' => __('800','lawyer-lite'),
            '900' => __('900','lawyer-lite'),
        ),
	) );

	$wp_customize->add_setting('lawyer_lite_footer_text_tranform',array(
		'default' => 'Uppercase',
		'sanitize_callback' => 'lawyer_lite_sanitize_choices'
 	));
 	$wp_customize->add_control('lawyer_lite_footer_text_tranform',array(
		'type' => 'radio',
		'label' => __('Footer Heading Text Transform','lawyer-lite'),
		'section' => 'lawyer_lite_footer_section',
		'choices' => array(
		   'Uppercase' => __('Uppercase','lawyer-lite'),
		   'Lowercase' => __('Lowercase','lawyer-lite'),
		   'Capitalize' => __('Capitalize','lawyer-lite'),
		),
	) );

	$wp_customize->selective_refresh->add_partial('lawyer_lite_show_hide_copyright', array(
		'selector' => '.copyright p',
		'render_callback' => 'lawyer_lite_customize_partial_lawyer_lite_show_hide_copyright',
	));

	$wp_customize->add_setting('lawyer_lite_show_hide_copyright',array(
		'default' => true,
		'sanitize_callback'	=> 'lawyer_lite_sanitize_checkbox'
	));
	$wp_customize->add_control('lawyer_lite_show_hide_copyright',array(
     	'type' => 'checkbox',
      'label' => __('Show / Hide Copyright','lawyer-lite'),
      'section' => 'lawyer_lite_footer_section',
	));
	
	$wp_customize->add_setting('lawyer_lite_footer_copy',array(
		'default'	=> '',
		'sanitize_callback'	=> 'sanitize_text_field',
	));	
	$wp_customize->add_control('lawyer_lite_footer_copy',array(
		'label'	=> __('Copyright Text','lawyer-lite'),
		'section'	=> 'lawyer_lite_footer_section',
		'type'		=> 'text'
	));

	$wp_customize->add_setting('lawyer_lite_copyright_bg_color_settings', array(
		'default'           => '',
		'sanitize_callback' => 'sanitize_hex_color',
	));
	$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'lawyer_lite_copyright_bg_color_settings', array(
		'label'    => __('Copyright Background Color', 'lawyer-lite'),
		'section'  => 'lawyer_lite_footer_section',
	)));

	$wp_customize->add_setting('lawyer_lite_copyright_content_align',array(
        'default' => 'center',
  		'sanitize_callback' => 'lawyer_lite_sanitize_choices',
	));
	$wp_customize->add_control('lawyer_lite_copyright_content_align',array(
        'type' => 'select',
        'label' => __('Copyright Text Alignment ','lawyer-lite'),
        'section' => 'lawyer_lite_footer_section',
        'choices' => array(
            'left' => __('Left','lawyer-lite'),
            'right' => __('Right','lawyer-lite'),
            'center' => __('Center','lawyer-lite'),
        ),
	) );

	$wp_customize->add_setting('lawyer_lite_footer_content_font_size',array(
		'default'=> 14,
		'sanitize_callback'	=> 'lawyer_lite_sanitize_float',
	));
	$wp_customize->add_control('lawyer_lite_footer_content_font_size',array(
		'label' => esc_html__( 'Copyright Font Size','lawyer-lite' ),
		'section'=> 'lawyer_lite_footer_section',
		'input_attrs' => array(
            'step'             => 1,
			'min'              => 0,
			'max'              => 50,
        ),
        'type' => 'number',
	));

	$wp_customize->add_setting('lawyer_lite_copyright_padding',array(
		'default'=> 15,
		'sanitize_callback'	=> 'lawyer_lite_sanitize_float',
	));
	$wp_customize->add_control('lawyer_lite_copyright_padding',array(
		'label'	=> __('Copyright Padding','lawyer-lite'),
		'input_attrs' => array(
            'step'             => 1,
			'min'              => 0,
			'max'              => 50,
        ),
		'section'=> 'lawyer_lite_footer_section',
		'type'=> 'number'
	));

	$wp_customize->add_setting('lawyer_lite_footer_text_color', array(
		'default'           => '#fff',
		'sanitize_callback' => 'sanitize_hex_color',
	));
	$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'lawyer_lite_footer_text_color', array(
		'label'    => __('Copyright Text Color', 'lawyer-lite'),
		'section'  => 'lawyer_lite_footer_section',
	)));

	$wp_customize->add_setting('lawyer_lite_footer_text_bg_color', array(
		'default'           => '#000',
		'sanitize_callback' => 'sanitize_hex_color',
	));
	$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'lawyer_lite_footer_text_bg_color', array(
		'label'    => __('Copyright Background Color', 'lawyer-lite'),
		'section'  => 'lawyer_lite_footer_section',
	)));

	$wp_customize->selective_refresh->add_partial( 'lawyer_lite_enable_disable_scroll', array(
		'selector' => '#scroll-top i',
		'render_callback' => 'lawyer_lite_customize_partial_lawyer_lite_enable_disable_scroll',
	));

	$wp_customize->add_setting('lawyer_lite_enable_disable_scroll',array(
        'default' => true,
        'sanitize_callback'	=> 'lawyer_lite_sanitize_checkbox'
	));
	$wp_customize->add_control('lawyer_lite_enable_disable_scroll',array(
     	'type' => 'checkbox',
      	'label' => __('Show / Hide Scroll Top Button','lawyer-lite'),
      	'section' => 'lawyer_lite_footer_section',
	));

	$wp_customize->add_setting('lawyer_lite_back_to_top_icon',array(
		'default'	=> 'fas fa-chevron-up',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control(new Lawyer_Lite_Icon_Changer(
        $wp_customize,'lawyer_lite_back_to_top_icon',array(
		'label'	=> __('Scroll Back to Top Icon','lawyer-lite'),
		'transport' => 'refresh',
		'section'	=> 'lawyer_lite_footer_section',
		'type'		=> 'icon'
	)));

   $wp_customize->add_setting('lawyer_lite_back_to_top_bg_color', array(
		'default'           => 'var(--primary-color)',
		'sanitize_callback' => 'sanitize_hex_color',
	));
	$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'lawyer_lite_back_to_top_bg_color', array(
		'label'    => __('Back to Top Background Color', 'lawyer-lite'),
		'section'  => 'lawyer_lite_footer_section',
	)));

   $wp_customize->add_setting('lawyer_lite_back_to_top_bg_hover_color', array(
		'default'           => 'var(--primary-color)',
		'sanitize_callback' => 'sanitize_hex_color',
	));
	$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'lawyer_lite_back_to_top_bg_hover_color', array(
		'label'    => __('Back to Top Background Hover Color', 'lawyer-lite'),
		'section'  => 'lawyer_lite_footer_section',
	)));

	$wp_customize->add_setting('lawyer_lite_scroll_setting',array(
        'default' => 'Right',
  		'sanitize_callback' => 'lawyer_lite_sanitize_choices',
	));
	$wp_customize->add_control('lawyer_lite_scroll_setting',array(
        'type' => 'select',
        'label' => __('Scroll Back to Top Position','lawyer-lite'),
        'section' => 'lawyer_lite_footer_section',
        'choices' => array(
            'Left' => __('Left','lawyer-lite'),
            'Right' => __('Right','lawyer-lite'),
            'Center' => __('Center','lawyer-lite'),
        ),
	) );

	$wp_customize->add_setting('lawyer_lite_scroll_font_size_icon',array(
		'default'=> 20,
		'sanitize_callback'	=> 'lawyer_lite_sanitize_float',
	));
	$wp_customize->add_control('lawyer_lite_scroll_font_size_icon',array(
		'label'	=> __('Scroll Icon Font Size','lawyer-lite'),
		'section'=> 'lawyer_lite_footer_section',
		'input_attrs' => array(
            'step'             => 1,
			'min'              => 0,
			'max'              => 50,
        ),
        'type' => 'number',
	) );

	//Footer Social Icon
	$wp_customize->add_section( 'lawyer_lite_footer_social_icon' , array(
    	'title'      => __( 'Footer Social Icon Settings', 'lawyer-lite' ),
		'panel' => 'lawyer_lite_panel_id'
	) );

	$wp_customize->add_setting('lawyer_lite_show_hide_footer_social_icon',array(
		'default' => false,
		'sanitize_callback'	=> 'lawyer_lite_sanitize_checkbox'
	));
	$wp_customize->add_control('lawyer_lite_show_hide_footer_social_icon',array(
     	'type' => 'checkbox',
      	'label' => __('Show / Hide Footer Social Icon','lawyer-lite'),
      	'section' => 'lawyer_lite_footer_social_icon',
	));

	for ( $lawyer_lite_j = 1; $lawyer_lite_j <= 5; $lawyer_lite_j++ ) {
		$wp_customize->add_setting('lawyer_lite_social_icon_url' .$lawyer_lite_j,array(
			'default'	=> '',
			'sanitize_callback'	=> 'esc_url_raw'
		));	
		$wp_customize->add_control('lawyer_lite_social_icon_url' .$lawyer_lite_j,array(
			'label'	=> __('Add Social link','lawyer-lite'),
			'section'	=> 'lawyer_lite_footer_social_icon',
			'setting'	=> 'lawyer_lite_social_icon_url' .$lawyer_lite_j,
			'type'	=> 'url'
		));

		$wp_customize->add_setting('lawyer_lite_select_social_icon' .$lawyer_lite_j,array(
			'default'	=> '',
			'sanitize_callback'	=> 'sanitize_text_field'
		));
		$wp_customize->add_control(new Lawyer_Lite_Icon_Changer(
	        $wp_customize,'lawyer_lite_select_social_icon' .$lawyer_lite_j,array(
			'label'	=> __('Add Social Icon','lawyer-lite'),
			'transport' => 'refresh',
			'section'	=> 'lawyer_lite_footer_social_icon',
			'type'		=> 'icon'
		)));
	}

	$wp_customize->add_setting('lawyer_lite_align_footer_social_icon',array(
        'default' => 'center',
        'sanitize_callback' => 'lawyer_lite_sanitize_choices'
	));
	$wp_customize->add_control('lawyer_lite_align_footer_social_icon',array(
        'type' => 'select',
        'label' => __('Social Icon Alignment ','lawyer-lite'),
        'section' => 'lawyer_lite_footer_social_icon',
        'choices' => array(
            'left' => __('Left','lawyer-lite'),
            'right' => __('Right','lawyer-lite'),
            'center' => __('Center','lawyer-lite'),
        ),
	) );

	$wp_customize->add_setting('lawyer_lite_footer_icon_font_size',array(
		'default'=> '',
		'sanitize_callback'	=> 'lawyer_lite_sanitize_float'
	));
	$wp_customize->add_control('lawyer_lite_footer_icon_font_size',array(
		'label'	=> __('Footer Icon Font Size','lawyer-lite'),
		'input_attrs' => array(
            'step'             => 1,
			'min'              => 0,
			'max'              => 50,
        ),
		'section'=> 'lawyer_lite_footer_social_icon',
		'type'=> 'number'
	));

	$wp_customize->add_setting('lawyer_lite_footer_icon_color', array(
		'default'           => '#fff',
		'sanitize_callback' => 'sanitize_hex_color',
	));
	$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'lawyer_lite_footer_icon_color', array(
		'label'    => __('Icon Color', 'lawyer-lite'),
		'section'  => 'lawyer_lite_footer_social_icon',
	)));
}
add_action( 'customize_register', 'lawyer_lite_customize_register' );	

// logo resize
load_template( trailingslashit( get_template_directory() ) . '/inc/logo/logo-resizer.php' );
 
/**
 * Singleton class for handling the theme's customizer integration.
 *
 * @since  1.0.0
 * @access public
 */
final class Lawyer_Lite_Customize {

	/**
	 * Returns the instance.
	 *
	 * @since  1.0.0
	 * @access public
	 * @return object
	 */
	public static function get_instance() {

		static $instance = null;

		if ( is_null( $instance ) ) {
			$instance = new self;
			$instance->setup_actions();
		}

		return $instance;
	}

	/**
	 * Constructor method.
	 *
	 * @since  1.0.0
	 * @access private
	 * @return void
	 */
	private function __construct() {}

	/**
	 * Sets up initial actions.
	 *
	 * @since  1.0.0
	 * @access private
	 * @return void
	 */
	private function setup_actions() {

		// Register panels, sections, settings, controls, and partials.
		add_action( 'customize_register', array( $this, 'sections' ) );

		// Register scripts and styles for the controls.
		add_action( 'customize_controls_enqueue_scripts', array( $this, 'enqueue_control_scripts' ), 0 );
	}

	/**
	 * Sets up the customizer sections.
	 *
	 * @since  1.0.0
	 * @access public
	 * @param  object  $manager
	 * @return void
	 */
	public function sections( $manager ) {

		// Load custom sections.
		load_template( trailingslashit( get_template_directory() ) . '/inc/section-pro.php' );

		// Register custom section types.
		$manager->register_section_type( 'Lawyer_Lite_Customize_Section_Pro' );

		// Register sections.
		$manager->add_section(
			new Lawyer_Lite_Customize_Section_Pro(
				$manager,
				'lawyer_lite_example_1',
				array(
					'priority'   => 9,
					'title'    => esc_html__( 'Lawyer Pro Theme', 'lawyer-lite' ),
					'pro_text' => esc_html__( 'Get Pro','lawyer-lite' ),
					'pro_url'  => esc_url('https://www.themeshopy.com/themes/premium-lawyer-wordpress-theme/'),
				)
			)
		);

		$manager->add_section(
			new Lawyer_Lite_Customize_Section_Pro(
				$manager,
				'lawyer_lite_doc_link',
				array(
					'priority'   => 10,
					'title'    => esc_html__( 'Guide', 'lawyer-lite' ),
					'pro_text' => esc_html__( 'Documentation','lawyer-lite' ),
					'pro_url'  => esc_url('https://themeshopy.com/demo/docs/free-ts-lawyer/'),
				)
			)
		);

		$manager->add_section(
			new Lawyer_Lite_Customize_Section_Pro(
				$manager,
				'lawyer_lite_demo_link',
				array(
					'priority'   => 11,
					'title'    => esc_html__( 'Live Demo', 'lawyer-lite' ),
					'pro_text' => esc_html__( 'Preview','lawyer-lite' ),
					'pro_url'  => esc_url('https://themeshopy.com/ts-lawyer-pro/'),
				)
			)
		);
	}

	/**
	 * Loads theme customizer CSS.
	 *
	 * @since  1.0.0
	 * @access public
	 * @return void
	 */
	public function enqueue_control_scripts() {

		wp_enqueue_script( 'lawyer-lite-customize-controls', trailingslashit( esc_url(get_template_directory_uri()) ) . '/js/customize-controls.js', array( 'customize-controls' ) );

		wp_enqueue_style( 'lawyer-lite-customize-controls', trailingslashit( esc_url(get_template_directory_uri()) ) . '/css/customize-controls.css' );
	}
}

// Doing this customizer thang!
Lawyer_Lite_Customize::get_instance();