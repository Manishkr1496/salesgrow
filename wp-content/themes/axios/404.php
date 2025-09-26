<?php
get_header('404');
$error_bg = !empty( get_theme_mod( 'axios_404_page_bg' ) ) ? 'style="background:url('.get_theme_mod( 'axios_404_page_bg' ).')"': '';
$axios_404_title = get_theme_mod( 'axios_404_title' );
$axios_404_text = get_theme_mod( 'axios_404_text' );
$axios_404_home_button_label = get_theme_mod( 'axios_404_home_button_label' );
?>

<div class="page-error" <?php echo wp_kses_post( $error_bg ); ?>>
    <div class="container">
        <div id="content">
            <div id="primary" class="content-area">
                <main id="main" class="site-main">    
                    <section class="error-404 not-found">    
                        <div class="page-content">
                            <h2>
                                <span>
                                    
                                    <?php
                                        if(!empty($axios_404_title)){
                                            echo esc_html($axios_404_title);
                                        }
                                        else{
                                            echo esc_html__( '404', 'axios' ); 
                                        }
                                    ?>
                                </span>                      
                                <?php

                                 if(!empty($axios_404_text)){
                                      echo esc_html($axios_404_text);
                                 }
                                 else{
                                  echo esc_html__( 'Opps! the page you requested was not found.', 'axios' ); }
                                 ?>
                            </h2>
                            <a class="readon" href="<?php echo esc_url( home_url('/') ); ?>">
                                <?php
                                 if(!empty($axios_404_home_button_label)){
                                     echo esc_html($axios_404_home_button_label);
                                 }
                                 else{
                                     esc_html_e('Back To Homepage', 'axios'); 
                                  }
                                ?>
                            </a>
                        </div><!-- .page-content -->
                    </section><!-- .error-404 -->    
                </main><!-- #main -->
            </div><!-- #primary -->
        </div>
    </div>   
</div> <!-- .page-error -->
<?php
get_footer('404');