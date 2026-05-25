<?php
/**
 * The 404 template file
 *
 * @package jayden
 */

get_header();

global $jayden_options;

/* Redux values with fallbacks */
$page_title  = ! empty( $jayden_options['404_page_title'] ) ? $jayden_options['404_page_title'] : esc_html__( '404 Page', 'jayden' );
$heading     = ! empty( $jayden_options['404_heading'] ) ? $jayden_options['404_heading'] : esc_html__( 'Oops! Page Not Found', 'jayden' );
$description = ! empty( $jayden_options['404_description'] ) ? $jayden_options['404_description'] : esc_html__( 'The page you are looking for no longer exists. Let us take you back', 'jayden' );
$button_text = ! empty( $jayden_options['404_button_text'] ) ? $jayden_options['404_button_text'] : esc_html__( 'Back to Home', 'jayden' );
$button_url  = ! empty( $jayden_options['404_button_url'] ) ? $jayden_options['404_button_url'] : home_url('/');
?>

<!-- page-title -->
<div class="page-title">
    <div class="tf-container">
        <div class="text-center">
            <h1 class="page-title-heading">
                <?php echo esc_html( $page_title ); ?>
            </h1>
            <div class="breadcrumbs">
                <a href="<?php echo esc_url( home_url('/') ); ?>" class="link">
                    <?php esc_html_e( 'Home', 'jayden' ); ?>
                </a>
                <div>/</div>
                <div><?php echo esc_html( $page_title ); ?></div>
            </div>
        </div>
    </div>
</div>
<!-- /page-title -->

<!-- main-content -->
<div class="main-content">
    <div class="tf-container">
        <div class="row justify-content-center">
            <div class="col-lg-7 col-md-8 col-12">
                <div class="error-page">

                    <h1 class="text-display-2 fw-medium split-text effect-right">
                        <?php echo esc_html( $heading ); ?>
                    </h1>

                    <div class="text-body-2 text error-des">
                        <?php echo esc_html( $description ); ?>
                    </div>

                    <div class="bot-btn send-wrap">
                        <a href="<?php echo esc_url( $button_url ); ?>" class="text-body-2 fw-medium error-bt">
                            <span class="font-poppins flex-grow-1 text-start">
                                <?php echo esc_html( $button_text ); ?>
                            </span>
                            <i class="icon icon-arrow-top-right"></i>
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
<!-- /main-content -->

<?php get_footer(); ?>
