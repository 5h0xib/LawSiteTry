<div class="demo-content">
	<?php 
    // Check if the demo import has been completed
    $lawyer_lite_demo_import_completed = get_option('lawyer_lite_demo_import_completed', false);

    // If the demo import is completed, display the "View Site" button
    if ($lawyer_lite_demo_import_completed) {
      echo '<p class="notice-text">' . esc_html__('Your demo import has been completed successfully.', 'lawyer-lite') . '</p>';
      echo '<a href="' . esc_url(home_url()) . '" class="view-btn" target="_blank">' . esc_html__('VIEW SITE', 'lawyer-lite') . '</a>';
    }

    if (isset($_POST['submit'])) {

    // --- Menu ---
    $lawyer_lite_primary_menu_name = 'Main Menu';
    $lawyer_lite_primary_menu_location = 'primary';
    $lawyer_lite_primary_menu_exists = wp_get_nav_menu_object($lawyer_lite_primary_menu_name);

    if (!$lawyer_lite_primary_menu_exists) {
        // Create the left menu
        $lawyer_lite_primary_menu_id = wp_create_nav_menu($lawyer_lite_primary_menu_name);

        // Create and assign the Home page
        $lawyer_lite_home_page_id = wp_insert_post(array(
            'post_type'     => 'page',
            'post_title'    => 'Home',
            'post_content'  => '',
            'post_status'   => 'publish',
            'post_author'   => 1,
            'post_name'     => 'home'
        ));
        // Assign template and set as front page
        add_post_meta($lawyer_lite_home_page_id, '_wp_page_template', 'page-template/custom-front-page.php');
        update_option('page_on_front', $lawyer_lite_home_page_id);
        update_option('show_on_front', 'page');

        // Add Home page to the left menu
        wp_update_nav_menu_item($lawyer_lite_primary_menu_id, 0, array(
            'menu-item-title'     => __('Home', 'lawyer-lite'),
            'menu-item-classes'   => 'home',
            'menu-item-url'       => home_url('/'),
            'menu-item-status'    => 'publish',
            'menu-item-object-id' => $lawyer_lite_home_page_id,
            'menu-item-object'    => 'page',
            'menu-item-type'      => 'post_type',
        ));

        // Create and assign the About Us page
        $lawyer_lite_about_us_page_id = wp_insert_post(array(
            'post_type'     => 'page',
            'post_title'    => 'About Us',
            'post_content'  => 'There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which dont look even slightly believable. If you are going to use a passage of Lorem Ipsum, you need to be sure there isnt anything embarrassing hidden in the middle of text. All the Lorem Ipsum generators on the Internet tend to repeat predefined chunks as necessary, making this the first true generator on the Internet. It uses a dictionary of over 200 Latin words, combined with a handful of model sentence structures, to generate Lorem Ipsum which looks reasonable. The generated Lorem Ipsum is therefore always free from repetition, injected humour, or non-characteristic words etc.',
            'post_status'   => 'publish',
            'post_author'   => 1,
            'post_name'     => 'about-us'
        ));

        // Add About Us page to the left menu
        wp_update_nav_menu_item($lawyer_lite_primary_menu_id, 0, array(
            'menu-item-title'     => __('About Us', 'lawyer-lite'),
            'menu-item-classes'   => 'about-us',
            'menu-item-url'       => home_url('/about-us/'),
            'menu-item-status'    => 'publish',
            'menu-item-object-id' => $lawyer_lite_about_us_page_id,
            'menu-item-object'    => 'page',
            'menu-item-type'      => 'post_type',
        ));

        // Assign left menu to its location
        $lawyer_lite_locations = get_theme_mod('nav_menu_locations', array());
        $lawyer_lite_locations[$lawyer_lite_primary_menu_location] = $lawyer_lite_primary_menu_id;
        set_theme_mod('nav_menu_locations', $lawyer_lite_locations);
    }  

    // Set the demo import completion flag
    update_option('lawyer_lite_demo_import_completed', true);

    // Display success message and "View Site" button
    echo '<p class="notice-text">' . esc_html__('Your demo import has been completed successfully.', 'lawyer-lite') . '</p>';
    echo '<span><a href="' . esc_url(home_url()) . '" class="view-btn" target="_blank">' . esc_html__('VIEW SITE', 'lawyer-lite') . '</a></span>';

    //end

    // Topbar Section
    set_theme_mod( 'lawyer_lite_mail', 'Email' );
    set_theme_mod( 'lawyer_lite_email', 'xyz11@example.com' );
    set_theme_mod( 'lawyer_lite_call', 'CALL NOW' );
    set_theme_mod( 'lawyer_lite_call1', '(888) 123 4567' );
    set_theme_mod( 'lawyer_lite_location', 'LOCATION' );
    set_theme_mod( 'lawyer_lite_location1', 'Area Name, City Name' );
    set_theme_mod( 'lawyer_lite_time', 'TIMINGS' );
    set_theme_mod( 'lawyer_lite_time1', 'Sunday to Friday to 6' );

    // Social Icon
    set_theme_mod( 'lawyer_lite_facebook_url', '#' );
    set_theme_mod( 'lawyer_lite_twitter_url', '#' );
    set_theme_mod( 'lawyer_lite_linkdin_url', '#' );
    set_theme_mod( 'lawyer_lite_youtube_url', '#' );

    // Slider
    for($lawyer_lite_i=1;$lawyer_lite_i<=3;$lawyer_lite_i++){
       $lawyer_lite_slider_title = 'Lorem Ipsum is simply dummy text.';
       $lawyer_lite_slider_content = 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Quis ipsum suspendisse ultrices gravida.';
          // Create post object
       $lawyer_lite_my_post = array(
       'post_title'    => wp_strip_all_tags( $lawyer_lite_slider_title ),
       'post_content'  => $lawyer_lite_slider_content,
       'post_status'   => 'publish',
       'post_type'     => 'page',
       );

       // Insert the post into the database
       $lawyer_lite_post_id = wp_insert_post( $lawyer_lite_my_post );

       if ($lawyer_lite_post_id) {
         // Set the theme mod for the slider page
         set_theme_mod('lawyer_lite_slider_page' . $lawyer_lite_i, $lawyer_lite_post_id);

          $lawyer_lite_image_url = get_template_directory_uri().'/images/slider'.$lawyer_lite_i.'.png';

        $lawyer_lite_image_id = media_sideload_image($lawyer_lite_image_url, $lawyer_lite_post_id, null, 'id');

            if (!is_wp_error($lawyer_lite_image_id)) {
                // Set the downloaded image as the post's featured image
                set_post_thumbnail($lawyer_lite_post_id, $lawyer_lite_image_id);
            }
        }
    }

    // About Section
    $lawyer_lite_post_title = 'ABOUT COMPANY';
    $lawyer_lite_post_content = 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nos- trud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.';

    // Create post object
    $lawyer_lite_my_post = array(
    'post_title'    => wp_strip_all_tags($lawyer_lite_post_title),
    'post_content'  => $lawyer_lite_post_content,
    'post_status'   => 'publish',
    'post_type'     => 'post',
    );

    // Insert the post into the database
    $lawyer_lite_post_id = wp_insert_post($lawyer_lite_my_post);

    // Check if the post was successfully created
    if (!is_wp_error($lawyer_lite_post_id)) {
    // Set the theme mod for the post ID
    set_theme_mod('lawyer_lite_post', $lawyer_lite_post_id);

    // Fetch the image URL
    $lawyer_lite_image_url = get_template_directory_uri() . '/images/image.png';

    // Media sideload the image
    $lawyer_lite_image_id = media_sideload_image($lawyer_lite_image_url, $lawyer_lite_post_id, null, 'id');

    // Check if the image was successfully uploaded
    if (!is_wp_error($lawyer_lite_image_id)) {
        // Set the downloaded image as the post's featured image
        set_post_thumbnail($lawyer_lite_post_id, $lawyer_lite_image_id);
    } else {
        // Handle the error if the image upload failed
        error_log('Image upload failed: ' . $lawyer_lite_image_id->get_error_message());
    }
    } else {
        // Handle the error if the post creation failed
        error_log('Post creation failed: ' . $lawyer_lite_post_id->get_error_message());
    }   
           
    }
    ?>

	<p><strong><?php esc_html_e('Reminder : ', 'lawyer-lite'); ?></strong><?php esc_html_e('Backup your site before importing. This process will overwrite existing Lawyer Lite settings.', 'lawyer-lite'); ?></p>

    <form action="<?php echo esc_url(home_url()); ?>/wp-admin/themes.php?page=lawyer_lite_guide" method="POST" onsubmit="return validate(this);">
    <?php if (!get_option('lawyer_lite_demo_import_completed')) : ?>
        <form method="post">
            <div class="importer-box">
            <input class="run-import" type="submit" name="submit" value="Run Importer">
            <div class="loader-overlay" id="loaderOverlay">
            <img src="<?php echo esc_url(get_template_directory_uri()); ?>/inc/admin/images/lg.gif" alt="Loading...">
            </div>
        </div>
        </form>
    <?php endif; ?>
    </form>
	<script type="text/javascript">
		function validate(valid) {
			 if(confirm("Do you really want to import the theme demo content?")){
			    document.forms[0].submit();
			}
		    else {
			    return false;
		    }
		}

        document.addEventListener('DOMContentLoaded', function() {
        const importerBtn = document.querySelector('.run-import');
        const loader = document.getElementById('loaderOverlay');

        if (importerBtn && loader) {
            importerBtn.addEventListener('click', function() {
                loader.style.display = 'flex';
            });
        }
    });
	</script>
     
</div>
