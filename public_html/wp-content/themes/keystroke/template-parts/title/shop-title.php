<?php
/**
 * Template part for displaying shop page banner
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package keystroke
 */

// Get Value
?>
<!-- Start Breadcrumb Area -->
<div class="axil-breadcrumb-area breadcrumb-style-default pt--170 pb--70 theme-gradient">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="inner">
                    <?php
                    if ( function_exists( 'is_woocommerce' ) && is_woocommerce() ) {
                        woocommerce_breadcrumb();
                        ?><h1 class="axil-page-title"><?php echo woocommerce_page_title( false ); ?></h1><?php
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
    <div class="shape-images">
        <div class="shape shape-1">
            <span class="icon icon-shape-06"></span>
        </div>
        <div class="shape shape-2">
            <span class="icon icon-bcm-02"></span>
        </div>
        <div class="shape shape-3">
            <span class="icon icon-bcm-03"></span>
        </div>
    </div>
</div>
<!-- End Breadcrumb Area -->