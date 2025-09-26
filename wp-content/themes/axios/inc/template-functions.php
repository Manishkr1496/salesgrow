<?php
/**
 * @author  rs-theme
 */
function axios_body_classes( $classes ) {
  // Adds a class of hfeed to non-singular pages.
  if ( ! is_singular() ) {
    $classes[] = 'hfeed';
  }

  return $classes;
}
add_filter( 'body_class', 'axios_body_classes' );


function rs__reading_times_grids() {
    $post = get_post();
    $words = count(preg_split('/\s+/', strip_tags( $post->post_content )));
    $minutes = floor( $words / 800 );
    $seconds = floor( $words % 800 / ( 800 / 60 ) );
    if ( 1 <= $minutes ) {
        $rs__time = ($minutes == 1 ? '': $minutes . '' ) . ' '. ($seconds == 1 ? '' :  $seconds . '' );
    } else {
        $rs__time = $seconds . '';
    }
    return $rs__time;
}



/**
 * Add a pingback url auto-discovery header for singularly identifiable articles.
 */
function axios_pingback_header() {
  if ( is_singular() && pings_open() ) {
    echo '<link rel="pingback" href="', esc_url( get_bloginfo( 'pingback_url' ) ), '">';
  }
}

add_action( 'wp_head', 'axios_pingback_header' );

/**  kses_allowed_html */

function axios_prefix_kses_allowed_html($tags, $context) {
  switch($context) {
    case 'axios': 
      $tags = array( 
        'a' => array('href' => array()),
        'b' => array()
      );
      return $tags;
    default: 
      return $tags;
  }
}

add_filter( 'wp_kses_allowed_html', 'axios_prefix_kses_allowed_html', 10, 2);

function axios_get_postTitleArray($postType = 'post' ) {
    $post_type_query  = new WP_Query(
        array (
            'post_type'      => $postType,
            'posts_per_page' => -1
        )
    );
    // we need the array of posts
    $posts_array      = $post_type_query->posts;
    // the key equals the ID, the value is the post_title
    if ( is_array($posts_array) ) {
        $post_title_array = wp_list_pluck($posts_array, 'post_title', 'ID' );
    }else {
      $post_title_array['default'] = esc_html__( 'Default', 'axios' );
    }
    return $post_title_array;
}

function axios_studio_fonts_url() {
    $font_url = '';    
    $axios_body_font = get_theme_mod('axios_body_font', 'Arial, sans-serif');
    $axios_header_font = get_theme_mod('axios_header_font', 'Arial, sans-serif');
    $axios_heading_font = get_theme_mod('axios_heading_font', 'Arial, sans-serif');
    $axios_h1_font = get_theme_mod('axios_h1_font', 'Arial, sans-serif');
    $axios_h2_font = get_theme_mod('axios_h2_font', 'Arial, sans-serif');
    $axios_h3_font = get_theme_mod('axios_h3_font', 'Arial, sans-serif');
    $axios_h4_font = get_theme_mod('axios_h4_font', 'Arial, sans-serif');
    $axios_h5_font = get_theme_mod('axios_h5_font', 'Arial, sans-serif');
    $axios_h6_font = get_theme_mod('axios_h6_font', 'Arial, sans-serif');

    $font_families = array();

    if ( $axios_body_font !== 'Arial, sans-serif' ) {
        $font_families[] = $axios_body_font;
    }

    if ( $axios_header_font !== 'Arial, sans-serif' ) {
        $font_families[] = $axios_header_font;
    }

    if ( $axios_heading_font !== 'Arial, sans-serif' ) {
        $font_families[] = $axios_heading_font;
    }

    if ( $axios_h1_font !== 'Arial, sans-serif' ) {
        $font_families[] = $axios_h1_font;
    }

    if ( $axios_h2_font !== 'Arial, sans-serif' ) {
        $font_families[] = $axios_h2_font;
    }

    if ( $axios_h3_font !== 'Arial, sans-serif' ) {
        $font_families[] = $axios_h3_font;
    }

    if ( $axios_h4_font !== 'Arial, sans-serif' ) {
        $font_families[] = $axios_h4_font;
    }

    if ( $axios_h5_font !== 'Arial, sans-serif' ) {
        $font_families[] = $axios_h5_font;
    }

    if ( $axios_h6_font !== 'Arial, sans-serif' ) {
        $font_families[] = $axios_h6_font;
    }

    if ( ! empty( $font_families ) ) {
        $font_url = add_query_arg( 'family', urlencode( implode( '|', $font_families ) . ':400,500,600,700&display=swap' ), "//fonts.googleapis.com/css" );
    } else {
        $font_url = add_query_arg( 'family', urlencode( 'Space Grotesk:400,500,600,700&display=swap' ), "//fonts.googleapis.com/css" );
    }
    return $font_url;
}

/*
Enqueue scripts and styles.
*/

function axios_studio_scripts() {
    wp_enqueue_style( 'studio-fonts', axios_studio_fonts_url(), array(), '1.0.0' );
}
add_action( 'wp_enqueue_scripts', 'axios_studio_scripts' );

//Favicon Icon
function axios_site_icon() {
    if ( ! ( function_exists( 'has_site_icon' ) && has_site_icon() ) ) {          
    if(!empty(get_theme_mod('axios_favicon')))
    {?>
    <link rel="shortcut icon" type="image/x-icon" href="<?php echo esc_url(get_theme_mod('axios_favicon')); ?>"> 
  <?php 
    }
  }
}
add_filter('wp_head', 'axios_site_icon');

//excerpt for specific section
function axios_wpex_get_excerpt( $args = array() ) {
  // Defaults
  $defaults = array(
    'post'            => '',
    'length'          => 48,
    'readmore'        => false,
    'readmore_text'   => esc_html__( 'read more', 'axios' ),
    'readmore_after'  => '',
    'custom_excerpts' => true,
    'disable_more'    => false,
  );
  // Apply filters
  $defaults = apply_filters( 'axios_wpex_get_excerpt_defaults', $defaults );
  // Parse args
  $args = wp_parse_args( $args, $defaults );
  // Apply filters to args
  $args = apply_filters( 'axios_wpex_get_excerpt_args', $defaults );
  // Extract
  extract( $args );
  // Get global post data
  if ( ! $post ) {
    global $post;
  }

  // Get post ID
  $post_id = $post->ID;

  // Check for custom excerpt
  if ( $custom_excerpts && has_excerpt( $post_id ) ) {
    $output = $post->post_excerpt;
  }
  // No custom excerpt...so lets generate one
  else {
    // Readmore link
    $readmore_link = '<a href="' . get_permalink( $post_id ) . '" class="readmore">' . $readmore_text . $readmore_after . '</a>';
    // Check for more tag and return content if it exists
    if ( ! $disable_more && strpos( $post->post_content, '<!--more-->' ) ) {
      $output = apply_filters( 'the_content', get_the_content( $readmore_text . $readmore_after ) );
    }
    // No more tag defined so generate excerpt using wp_trim_words
    else {
      // Generate excerpt
      $output = wp_trim_words( strip_shortcodes( $post->post_content ), $length );
      // Add readmore to excerpt if enabled
      if ( $readmore ) {
        $output .= apply_filters( 'axios_wpex_readmore_link', $readmore_link );
      }

    }

  }
  // Apply filters and echo
  return apply_filters( 'axios_wpex_get_excerpt', $output );
}


//Demo content file include here

function axios_import_files() {
  return array(
    array(
      'import_file_name'           => 'Main Demo',
      'categories'                 => array( 'Main Demo' ),
      'import_file_url'            => 'https://rstheme.com/products/demo-data/axios/main/axios-content.xml',
      'import_widget_file_url'     => 'https://rstheme.com/products/demo-data/axios/main/axios-widgets.wie',      
      'import_customizer_file_url' => 'https://rstheme.com/products/demo-data/axios/main/axios-customizer.dat',       
      'import_notice'              => esc_html__( 'Caution: For importing demo data please click on "Import Demo Data" button. During demo data installation please do not refresh the page.', 'axios' ),
      'preview_url'                => 'https://demo.rstheme.com/wordpress/axios/', 
      
    ),

    array(
      'import_file_name'           => 'Dark Demo',
      'categories'                 => array( 'Dark Demo' ),
      'import_file_url'            => 'https://rstheme.com/products/demo-data/axios/dark/axios-content.xml',
      'import_widget_file_url'     => 'https://rstheme.com/products/demo-data/axios/dark/axios-widgets.wie',      
      'import_customizer_file_url' => 'https://rstheme.com/products/demo-data/axios/dark/axios-customizer.dat',       
      'import_notice'              => esc_html__( 'Caution: For importing demo data please click on "Import Demo Data" button. During demo data installation please do not refresh the page.', 'axios' ),
      'preview_url'                => 'https://demo.rstheme.com/wordpress/axios-dark/', 
      
    ),

    array(
      'import_file_name'           => 'RTL Demo',
      'categories'                 => array( 'RTL Demo' ),
      'import_file_url'            => 'https://rstheme.com/products/demo-data/axios/rtl/axios-content.xml',
      'import_widget_file_url'     => 'https://rstheme.com/products/demo-data/axios/rtl/axios-widgets.wie',      
      'import_customizer_file_url' => 'https://rstheme.com/products/demo-data/axios/rtl/axios-customizer.dat',       
      'import_notice'              => esc_html__( 'Caution: For importing demo data please click on "Import Demo Data" button. During demo data installation please do not refresh the page.', 'axios' ),
      'preview_url'                => 'https://demo.rstheme.com/wordpress/axios-rtl/', 
      
    ),
    
  );
}

add_filter( 'pt-ocdi/import_files', 'axios_import_files' );

function axios_set_import_id(){
    if(isset( $_GET['import'] )) {
        $import_demo_id =(int) $_GET['import'];
        unset($_COOKIE['import_id']);
        if(!isset($_COOKIE['import_id'])) {
            setcookie('import_id', $import_demo_id, time()+3600); 
        }  
    }
}  

add_action( 'init', 'axios_set_import_id');

function axios_after_import_setup() {
  // Assign menus to their locations.
  $main_menu   = get_term_by( 'name', 'Main Menu', 'nav_menu' ); 
  set_theme_mod( 'nav_menu_locations', array(
      'menu-1' => $main_menu->term_id,              
    )
  );

  // Assign front page and posts page (blog page).
  $front_page_id = get_page_by_title( 'Home' );
  $blog_page_id  = get_page_by_title( 'Blog' );

  update_option( 'show_on_front', 'page' );
  update_option( 'page_on_front', $front_page_id->ID );
  update_option( 'page_for_posts', $blog_page_id->ID ); 

    if(class_exists('RevSlider'))
    {
        if($selected==0 || $selected==1 ) {
            $slider = new RevSlider();
            ob_start();
            $slider->importSliderFromPost(true, true, get_template_directory()."/ocdi/sliders/slider-1.zip");
            ob_get_clean();
        }

        if($selected==2){
            $slider = new RevSlider();
            ob_start();
            $slider->importSliderFromPost(true, true, get_template_directory()."/ocdi/sliders/rtl/slider-1.zip");
            ob_get_clean();
        }

  
    }

    if(isset($_COOKIE['import_id'])) {
        $selected= (int)$_COOKIE['import_id'];
        if($selected==0){
            $import_kit_zip = get_parent_theme_file_path() . '/ocdi/kits/main/elementor-kit.zip';
            $import_export_module        = \Elementor\Plugin::$instance->app->get_component( 'import-export' );
            $import_settings['referrer'] = 'remote';
            $import_export_module->import_kit( $import_kit_zip, $import_settings );    
        }

        if($selected==1) {      
            $import_kit_zip = get_parent_theme_file_path() . '/ocdi/kits/dark/elementor-kit.zip';
            $import_export_module        = \Elementor\Plugin::$instance->app->get_component( 'import-export' );
            $import_settings['referrer'] = 'remote';
            $import_export_module->import_kit( $import_kit_zip, $import_settings );    
        }
        if($selected==2){    
            $import_kit_zip = get_parent_theme_file_path() . '/ocdi/kits/rtl/elementor-kit.zip';
            $import_export_module        = \Elementor\Plugin::$instance->app->get_component( 'import-export' );
            $import_settings['referrer'] = 'remote';
            $import_export_module->import_kit( $import_kit_zip, $import_settings );
        }
    }

     unset($_COOKIE['import_id']);

}
add_action( 'pt-ocdi/after_import', 'axios_after_import_setup' );

// Disables the block editor from managing widgets in the Gutenberg plugin.
add_filter( 'gutenberg_use_widgets_block_editor', '__return_false' );
// Disables the block editor from managing widgets.
add_filter( 'use_widgets_block_editor', '__return_false' );

/**
 * Mega Menu
 */
add_action('wp_nav_menu_item_custom_fields', function($item_id, $item) {
  $show_rs_mega_class = get_post_meta($item_id, '_show-axios-as-mega', true);
  ?>
    <p class="axios-show-as-button description description-wide">
        <label for="axios-menu-item-btns-<?php echo esc_attr ($item_id); ?>" >
          <input type="checkbox" 
            id="axios-menu-item-btns-<?php echo esc_attr ($item_id); ?>" 
            name="axios-menu-item-btns[<?php echo esc_attr ($item_id); ?>]" 
            <?php checked($show_rs_mega_class, true); ?> 
          /><?php echo esc_html__('Check Mega Menu', 'axios'); ?>
        </label>
    </p>
  <?php
}, 10, 2);

add_action('wp_update_nav_menu_item', function($menu_id, $axios_menu_item_db_id) {
  $axios_button_value = (isset($_POST['axios-menu-item-btns'][$axios_menu_item_db_id]) && $_POST['axios-menu-item-btns'][$axios_menu_item_db_id] === 'on') ? true : false;
  update_post_meta($axios_menu_item_db_id, '_show-axios-as-mega', $axios_button_value);
}, 10, 2);

add_filter('nav_menu_css_class', function($classes, $menu_item) {
    $show_rs_mega_class = get_post_meta($menu_item->ID, '_show-axios-as-mega', true);
    if ($show_rs_mega_class) {
        $classes[] = 'rs-mega-menu';
    }
    return $classes;
}, 10, 2);


//disable elementor default styles
update_option('elementor_disable_color_schemes', 'yes');
update_option('elementor_disable_typography_schemes', 'yes');

function axios_custom_post_type_elementor_support() {
    // Custom post types you want to enable Elementor for
    $post_types = ['post', 'page', 'teams', 'services', 'portfolios', 'elementor-rshf']; // Replace with your CPT slugs
    $existing_support = get_option('elementor_cpt_support', []);
    $merged = array_unique(array_merge($existing_support, $post_types));
    sort($merged);
    if ($merged !== $existing_support) {
        update_option('elementor_cpt_support', $merged);
    }
}
add_action( 'init', 'axios_custom_post_type_elementor_support' );

$licenseKey  = get_option("AxiosWordPressTheme_lic_Key","");
if(empty($licenseKey)) :
    add_action( 'admin_notices', 'axios_admin_notice__success');
    function axios_admin_notice__success() {?>
        <div class="axios-notice notice notice-theme is-dismissible">
            <div class="axios-notice-intro">The Axios Theme must need to activate the purchase code. Without activation you will miss more features of the theme.  <a href="<?php echo esc_url(get_admin_url())?>/admin.php?page=axios">Active Now!</a></div>
        </div>
        <?php 
    } 
endif;