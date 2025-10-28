<?php
/**
 * Elite Business School Theme Functions
 * 
 * @package Elite_Business_School
 * @version 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Theme Setup
 */
function ebs_theme_setup() {
    // Add default posts and comments RSS feed links to head
    add_theme_support('automatic-feed-links');
    
    // Let WordPress manage the document title
    add_theme_support('title-tag');
    
    // Enable support for Post Thumbnails
    add_theme_support('post-thumbnails');
    set_post_thumbnail_size(1200, 675, true);
    
    // Add additional image sizes
    add_image_size('program-card', 400, 300, true);
    add_image_size('hero-image', 1920, 800, true);
    
    // Register navigation menus
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'elite-business-school'),
        'footer' => __('Footer Menu', 'elite-business-school'),
    ));
    
    // Switch default core markup to output valid HTML5
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));
    
    // Add support for custom logo
    add_theme_support('custom-logo', array(
        'height'      => 80,
        'width'       => 300,
        'flex-height' => true,
        'flex-width'  => true,
    ));
    
    // Add support for custom background
    add_theme_support('custom-background');
    
    // Add support for editor styles
    add_editor_style('editor-style.css');
}
add_action('after_setup_theme', 'ebs_theme_setup');

/**
 * Enqueue scripts and styles
 */
function ebs_enqueue_assets() {
    // Enqueue main stylesheet
    wp_enqueue_style('ebs-style', get_stylesheet_uri(), array(), '1.0.0');
    
    // Enqueue main JavaScript
    wp_enqueue_script('ebs-main', get_template_directory_uri() . '/assets/js/main.js', array('jquery'), '1.0.0', true);
    
    // Localize script for AJAX
    wp_localize_script('ebs-main', 'ebsAjax', array(
        'ajaxurl' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('ebs_nonce'),
    ));
    
    // Load comment reply script if needed
    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
}
add_action('wp_enqueue_scripts', 'ebs_enqueue_assets');

/**
 * Register Custom Post Type: Programs
 */
function ebs_register_program_post_type() {
    $labels = array(
        'name'                  => _x('Programs', 'Post Type General Name', 'elite-business-school'),
        'singular_name'         => _x('Program', 'Post Type Singular Name', 'elite-business-school'),
        'menu_name'             => __('Programs', 'elite-business-school'),
        'name_admin_bar'        => __('Program', 'elite-business-school'),
        'archives'              => __('Program Archives', 'elite-business-school'),
        'attributes'            => __('Program Attributes', 'elite-business-school'),
        'parent_item_colon'     => __('Parent Program:', 'elite-business-school'),
        'all_items'             => __('All Programs', 'elite-business-school'),
        'add_new_item'          => __('Add New Program', 'elite-business-school'),
        'add_new'               => __('Add New', 'elite-business-school'),
        'new_item'              => __('New Program', 'elite-business-school'),
        'edit_item'             => __('Edit Program', 'elite-business-school'),
        'update_item'           => __('Update Program', 'elite-business-school'),
        'view_item'             => __('View Program', 'elite-business-school'),
        'view_items'            => __('View Programs', 'elite-business-school'),
        'search_items'          => __('Search Program', 'elite-business-school'),
    );
    
    $args = array(
        'label'                 => __('Program', 'elite-business-school'),
        'description'           => __('Executive Education Programs', 'elite-business-school'),
        'labels'                => $labels,
        'supports'              => array('title', 'editor', 'excerpt', 'thumbnail', 'revisions'),
        'taxonomies'            => array('program_track', 'program_line'),
        'hierarchical'          => false,
        'public'                => true,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'menu_position'         => 5,
        'menu_icon'             => 'dashicons-welcome-learn-more',
        'show_in_admin_bar'     => true,
        'show_in_nav_menus'     => true,
        'can_export'            => true,
        'has_archive'           => true,
        'exclude_from_search'   => false,
        'publicly_queryable'    => true,
        'capability_type'       => 'post',
        'show_in_rest'          => true,
    );
    
    register_post_type('program', $args);
}
add_action('init', 'ebs_register_program_post_type', 0);

/**
 * Register Custom Taxonomy: Program Track
 */
function ebs_register_program_track_taxonomy() {
    $labels = array(
        'name'                       => _x('Program Tracks', 'Taxonomy General Name', 'elite-business-school'),
        'singular_name'              => _x('Program Track', 'Taxonomy Singular Name', 'elite-business-school'),
        'menu_name'                  => __('Program Tracks', 'elite-business-school'),
        'all_items'                  => __('All Tracks', 'elite-business-school'),
        'parent_item'                => __('Parent Track', 'elite-business-school'),
        'parent_item_colon'          => __('Parent Track:', 'elite-business-school'),
        'new_item_name'              => __('New Track Name', 'elite-business-school'),
        'add_new_item'               => __('Add New Track', 'elite-business-school'),
        'edit_item'                  => __('Edit Track', 'elite-business-school'),
        'update_item'                => __('Update Track', 'elite-business-school'),
        'view_item'                  => __('View Track', 'elite-business-school'),
        'separate_items_with_commas' => __('Separate tracks with commas', 'elite-business-school'),
        'add_or_remove_items'        => __('Add or remove tracks', 'elite-business-school'),
        'choose_from_most_used'      => __('Choose from the most used', 'elite-business-school'),
        'popular_items'              => __('Popular Tracks', 'elite-business-school'),
        'search_items'               => __('Search Tracks', 'elite-business-school'),
        'not_found'                  => __('Not Found', 'elite-business-school'),
    );
    
    $args = array(
        'labels'                     => $labels,
        'hierarchical'               => true,
        'public'                     => true,
        'show_ui'                    => true,
        'show_admin_column'          => true,
        'show_in_nav_menus'          => true,
        'show_tagcloud'              => false,
        'show_in_rest'               => true,
    );
    
    register_taxonomy('program_track', array('program'), $args);
}
add_action('init', 'ebs_register_program_track_taxonomy', 0);

/**
 * Register Custom Taxonomy: Program Line
 */
function ebs_register_program_line_taxonomy() {
    $labels = array(
        'name'                       => _x('Program Lines', 'Taxonomy General Name', 'elite-business-school'),
        'singular_name'              => _x('Program Line', 'Taxonomy Singular Name', 'elite-business-school'),
        'menu_name'                  => __('Program Lines', 'elite-business-school'),
        'all_items'                  => __('All Lines', 'elite-business-school'),
        'parent_item'                => __('Parent Line', 'elite-business-school'),
        'parent_item_colon'          => __('Parent Line:', 'elite-business-school'),
        'new_item_name'              => __('New Line Name', 'elite-business-school'),
        'add_new_item'               => __('Add New Line', 'elite-business-school'),
        'edit_item'                  => __('Edit Line', 'elite-business-school'),
        'update_item'                => __('Update Line', 'elite-business-school'),
    );
    
    $args = array(
        'labels'                     => $labels,
        'hierarchical'               => true,
        'public'                     => true,
        'show_ui'                    => true,
        'show_admin_column'          => true,
        'show_in_nav_menus'          => true,
        'show_tagcloud'              => false,
        'show_in_rest'               => true,
    );
    
    register_taxonomy('program_line', array('program'), $args);
}
add_action('init', 'ebs_register_program_line_taxonomy', 0);

/**
 * Add Custom Meta Boxes for Programs
 */
function ebs_add_program_meta_boxes() {
    add_meta_box(
        'program_details',
        __('Program Details', 'elite-business-school'),
        'ebs_program_details_callback',
        'program',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'ebs_add_program_meta_boxes');

/**
 * Program Details Meta Box Callback
 */
function ebs_program_details_callback($post) {
    wp_nonce_field('ebs_save_program_details', 'ebs_program_details_nonce');
    
    $duration = get_post_meta($post->ID, '_program_duration', true);
    $format = get_post_meta($post->ID, '_program_format', true);
    $outcomes = get_post_meta($post->ID, '_program_outcomes', true);
    $brochure_url = get_post_meta($post->ID, '_program_brochure_url', true);
    $price = get_post_meta($post->ID, '_program_price', true);
    $start_date = get_post_meta($post->ID, '_program_start_date', true);
    ?>
    
    <table class="form-table">
        <tr>
            <th><label for="program_duration"><?php _e('Duration', 'elite-business-school'); ?></label></th>
            <td>
                <input type="text" id="program_duration" name="program_duration" value="<?php echo esc_attr($duration); ?>" class="regular-text" placeholder="e.g., 6 months, 12 weeks">
                <p class="description"><?php _e('Program duration (e.g., "6 months", "12 weeks")', 'elite-business-school'); ?></p>
            </td>
        </tr>
        
        <tr>
            <th><label for="program_format"><?php _e('Format', 'elite-business-school'); ?></label></th>
            <td>
                <select id="program_format" name="program_format">
                    <option value=""><?php _e('Select Format', 'elite-business-school'); ?></option>
                    <option value="online" <?php selected($format, 'online'); ?>><?php _e('Online', 'elite-business-school'); ?></option>
                    <option value="in-person" <?php selected($format, 'in-person'); ?>><?php _e('In-Person', 'elite-business-school'); ?></option>
                    <option value="hybrid" <?php selected($format, 'hybrid'); ?>><?php _e('Hybrid', 'elite-business-school'); ?></option>
                </select>
            </td>
        </tr>
        
        <tr>
            <th><label for="program_price"><?php _e('Price', 'elite-business-school'); ?></label></th>
            <td>
                <input type="text" id="program_price" name="program_price" value="<?php echo esc_attr($price); ?>" class="regular-text" placeholder="e.g., $12,500">
                <p class="description"><?php _e('Program price (leave empty if not applicable)', 'elite-business-school'); ?></p>
            </td>
        </tr>
        
        <tr>
            <th><label for="program_start_date"><?php _e('Start Date', 'elite-business-school'); ?></label></th>
            <td>
                <input type="date" id="program_start_date" name="program_start_date" value="<?php echo esc_attr($start_date); ?>" class="regular-text">
            </td>
        </tr>
        
        <tr>
            <th><label for="program_outcomes"><?php _e('Key Outcomes', 'elite-business-school'); ?></label></th>
            <td>
                <textarea id="program_outcomes" name="program_outcomes" rows="5" class="large-text"><?php echo esc_textarea($outcomes); ?></textarea>
                <p class="description"><?php _e('List the key outcomes or learning objectives (one per line)', 'elite-business-school'); ?></p>
            </td>
        </tr>
        
        <tr>
            <th><label for="program_brochure_url"><?php _e('Brochure PDF URL', 'elite-business-school'); ?></label></th>
            <td>
                <input type="url" id="program_brochure_url" name="program_brochure_url" value="<?php echo esc_url($brochure_url); ?>" class="large-text" placeholder="https://example.com/brochures/program-name.pdf">
                <p class="description"><?php _e('Upload PDF to Media Library and paste URL here, or enter external URL', 'elite-business-school'); ?></p>
            </td>
        </tr>
    </table>
    <?php
}

/**
 * Save Program Meta Data
 */
function ebs_save_program_details($post_id) {
    // Check if nonce is set
    if (!isset($_POST['ebs_program_details_nonce'])) {
        return;
    }
    
    // Verify nonce
    if (!wp_verify_nonce($_POST['ebs_program_details_nonce'], 'ebs_save_program_details')) {
        return;
    }
    
    // Check autosave
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    
    // Check permissions
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    
    // Save or update meta data
    $fields = array('program_duration', 'program_format', 'program_outcomes', 'program_brochure_url', 'program_price', 'program_start_date');
    
    foreach ($fields as $field) {
        if (isset($_POST[$field])) {
            update_post_meta($post_id, '_' . $field, sanitize_text_field($_POST[$field]));
        }
    }
}
add_action('save_post_program', 'ebs_save_program_details');

/**
 * Handle Brochure Download Form Submission
 */
function ebs_handle_brochure_request() {
    // Verify nonce
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'ebs_nonce')) {
        wp_send_json_error(array('message' => 'Security check failed'));
        return;
    }
    
    // Sanitize and validate input
    $name = sanitize_text_field($_POST['name']);
    $email = sanitize_email($_POST['email']);
    $role = sanitize_text_field($_POST['role']);
    $company = sanitize_text_field($_POST['company']);
    $program_id = intval($_POST['program_id']);
    
    if (empty($name) || empty($email) || !is_email($email)) {
        wp_send_json_error(array('message' => 'Please provide valid information'));
        return;
    }
    
    // Get brochure URL
    $brochure_url = get_post_meta($program_id, '_program_brochure_url', true);
    
    if (empty($brochure_url)) {
        wp_send_json_error(array('message' => 'Brochure not available'));
        return;
    }
    
    // Log submission (save to database)
    global $wpdb;
    $table_name = $wpdb->prefix . 'brochure_requests';
    
    $wpdb->insert(
        $table_name,
        array(
            'name' => $name,
            'email' => $email,
            'role' => $role,
            'company' => $company,
            'program_id' => $program_id,
            'request_date' => current_time('mysql'),
        )
    );
    
    // Send notification email to admin
    $admin_email = get_option('admin_email');
    $subject = 'New Brochure Download Request';
    $message = "New brochure request:\n\n";
    $message .= "Name: $name\n";
    $message .= "Email: $email\n";
    $message .= "Role: $role\n";
    $message .= "Company: $company\n";
    $message .= "Program: " . get_the_title($program_id) . "\n";
    
    wp_mail($admin_email, $subject, $message);
    
    // Return success with download URL
    wp_send_json_success(array(
        'message' => 'Thank you! Your download will start shortly.',
        'download_url' => $brochure_url
    ));
}
add_action('wp_ajax_ebs_brochure_request', 'ebs_handle_brochure_request');
add_action('wp_ajax_nopriv_ebs_brochure_request', 'ebs_handle_brochure_request');

/**
 * Create database table for brochure requests
 */
function ebs_create_brochure_requests_table() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'brochure_requests';
    $charset_collate = $wpdb->get_charset_collate();
    
    $sql = "CREATE TABLE IF NOT EXISTS $table_name (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        name varchar(255) NOT NULL,
        email varchar(255) NOT NULL,
        role varchar(255),
        company varchar(255),
        program_id bigint(20),
        request_date datetime DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id)
    ) $charset_collate;";
    
    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
}
register_activation_hook(__FILE__, 'ebs_create_brochure_requests_table');

/**
 * Add admin menu for viewing brochure requests
 */
function ebs_add_admin_menu() {
    add_submenu_page(
        'edit.php?post_type=program',
        'Brochure Requests',
        'Brochure Requests',
        'manage_options',
        'brochure-requests',
        'ebs_brochure_requests_page'
    );
}
add_action('admin_menu', 'ebs_add_admin_menu');

/**
 * Display brochure requests page
 */
function ebs_brochure_requests_page() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'brochure_requests';
    $requests = $wpdb->get_results("SELECT * FROM $table_name ORDER BY request_date DESC LIMIT 100");
    ?>
    <div class="wrap">
        <h1><?php _e('Brochure Download Requests', 'elite-business-school'); ?></h1>
        
        <table class="wp-list-table widefat fixed striped">
            <thead>
                <tr>
                    <th><?php _e('Date', 'elite-business-school'); ?></th>
                    <th><?php _e('Name', 'elite-business-school'); ?></th>
                    <th><?php _e('Email', 'elite-business-school'); ?></th>
                    <th><?php _e('Role', 'elite-business-school'); ?></th>
                    <th><?php _e('Company', 'elite-business-school'); ?></th>
                    <th><?php _e('Program', 'elite-business-school'); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php if ($requests): ?>
                    <?php foreach ($requests as $request): ?>
                        <tr>
                            <td><?php echo esc_html($request->request_date); ?></td>
                            <td><?php echo esc_html($request->name); ?></td>
                            <td><?php echo esc_html($request->email); ?></td>
                            <td><?php echo esc_html($request->role); ?></td>
                            <td><?php echo esc_html($request->company); ?></td>
                            <td><?php echo esc_html(get_the_title($request->program_id)); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6"><?php _e('No requests yet', 'elite-business-school'); ?></td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php
}

/**
 * Widget Areas
 */
function ebs_register_sidebars() {
    register_sidebar(array(
        'name'          => __('Sidebar', 'elite-business-school'),
        'id'            => 'sidebar-1',
        'description'   => __('Add widgets here to appear in your sidebar.', 'elite-business-school'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
    
    register_sidebar(array(
        'name'          => __('Footer 1', 'elite-business-school'),
        'id'            => 'footer-1',
        'description'   => __('First footer widget area', 'elite-business-school'),
        'before_widget' => '<div class="footer-widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3>',
        'after_title'   => '</h3>',
    ));
    
    register_sidebar(array(
        'name'          => __('Footer 2', 'elite-business-school'),
        'id'            => 'footer-2',
        'description'   => __('Second footer widget area', 'elite-business-school'),
        'before_widget' => '<div class="footer-widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3>',
        'after_title'   => '</h3>',
    ));
    
    register_sidebar(array(
        'name'          => __('Footer 3', 'elite-business-school'),
        'id'            => 'footer-3',
        'description'   => __('Third footer widget area', 'elite-business-school'),
        'before_widget' => '<div class="footer-widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3>',
        'after_title'   => '</h3>',
    ));
}
add_action('widgets_init', 'ebs_register_sidebars');

/**
 * Custom excerpt length
 */
function ebs_excerpt_length($length) {
    return 30;
}
add_filter('excerpt_length', 'ebs_excerpt_length');

/**
 * Custom excerpt more
 */
function ebs_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'ebs_excerpt_more');

/**
 * Add custom body classes
 */
function ebs_body_classes($classes) {
    if (is_singular('program')) {
        $classes[] = 'single-program';
    }
    
    if (is_post_type_archive('program')) {
        $classes[] = 'program-archive';
    }
    
    return $classes;
}
add_filter('body_class', 'ebs_body_classes');

/**
 * Security: Remove WordPress version from head
 */
remove_action('wp_head', 'wp_generator');

/**
 * Performance: Disable emoji scripts
 */
function ebs_disable_emojis() {
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('wp_print_styles', 'print_emoji_styles');
    remove_action('admin_print_scripts', 'print_emoji_detection_script');
    remove_action('admin_print_styles', 'print_emoji_styles');
}
add_action('init', 'ebs_disable_emojis');

/**
 * Add Google Analytics and Tag Manager support
 */
function ebs_add_google_analytics() {
    $ga_id = get_theme_mod('google_analytics_id');
    $gtm_id = get_theme_mod('google_tag_manager_id');
    
    if ($ga_id) {
        ?>
        <!-- Google Analytics -->
        <script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo esc_attr($ga_id); ?>"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', '<?php echo esc_js($ga_id); ?>');
        </script>
        <?php
    }
    
    if ($gtm_id) {
        ?>
        <!-- Google Tag Manager -->
        <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
        new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
        j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
        'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
        })(window,document,'script','dataLayer','<?php echo esc_js($gtm_id); ?>');</script>
        <?php
    }
}
add_action('wp_head', 'ebs_add_google_analytics');

/**
 * Customizer Settings
 */
function ebs_customize_register($wp_customize) {
    // Analytics Section
    $wp_customize->add_section('ebs_analytics', array(
        'title'    => __('Analytics & Tracking', 'elite-business-school'),
        'priority' => 130,
    ));
    
    $wp_customize->add_setting('google_analytics_id', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('google_analytics_id', array(
        'label'    => __('Google Analytics ID', 'elite-business-school'),
        'section'  => 'ebs_analytics',
        'type'     => 'text',
        'description' => __('Enter your Google Analytics ID (e.g., G-XXXXXXXXXX)', 'elite-business-school'),
    ));
    
    $wp_customize->add_setting('google_tag_manager_id', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('google_tag_manager_id', array(
        'label'    => __('Google Tag Manager ID', 'elite-business-school'),
        'section'  => 'ebs_analytics',
        'type'     => 'text',
        'description' => __('Enter your Google Tag Manager ID (e.g., GTM-XXXXXXX)', 'elite-business-school'),
    ));
    
    // Contact Information
    $wp_customize->add_section('ebs_contact', array(
        'title'    => __('Contact Information', 'elite-business-school'),
        'priority' => 131,
    ));
    
    $wp_customize->add_setting('contact_phone', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('contact_phone', array(
        'label'    => __('Phone Number', 'elite-business-school'),
        'section'  => 'ebs_contact',
        'type'     => 'text',
    ));
    
    $wp_customize->add_setting('contact_email', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_email',
    ));
    
    $wp_customize->add_control('contact_email', array(
        'label'    => __('Email Address', 'elite-business-school'),
        'section'  => 'ebs_contact',
        'type'     => 'email',
    ));
    
    $wp_customize->add_setting('contact_address', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    
    $wp_customize->add_control('contact_address', array(
        'label'    => __('Address', 'elite-business-school'),
        'section'  => 'ebs_contact',
        'type'     => 'textarea',
    ));
}
add_action('customize_register', 'ebs_customize_register');

?>
