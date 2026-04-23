<?php
/**
 * @author  Axilthemes
 * @since   1.0
 * @version 1.0
 * @package keystroke
 */
$axil_options = Helper::axil_get_options();
$wc_single_product_sidebar =  isset($axil_options['wc_single_product_sidebar']) && !empty($axil_options['wc_single_product_sidebar']) ? $axil_options['wc_single_product_sidebar'] : "no";
$wc_general_sidebar =  isset($axil_options['wc_general_sidebar']) && !empty($axil_options['wc_general_sidebar']) ? $axil_options['wc_general_sidebar'] : "no";


if(is_single()){
    $keystroke_shop_wrapper_class = ($wc_single_product_sidebar === 'no') || !is_active_sidebar( 'sidebar-shop' ) ? 'col-12' : 'col-lg-8 col-md-12 col-12';

} else {
    $keystroke_shop_wrapper_class = ($wc_general_sidebar === 'no') || !is_active_sidebar( 'sidebar-shop' ) ? 'col-12' : 'col-lg-8 col-md-12 col-12';
}
$keystroke_product_sidebar = ($wc_single_product_sidebar === 'left') && is_active_sidebar( 'sidebar-shop' ) && is_single() ? 'keystroke-has-left-sidebar' : '';
$keystroke_shop_sidebar = ($wc_general_sidebar === 'left') && is_active_sidebar( 'sidebar-shop' )  && !is_single() ? 'keystroke-has-left-sidebar' : '';
?>
<div class="axil-container ax-section-gap <?php echo esc_attr($keystroke_product_sidebar); ?> <?php echo esc_attr($keystroke_shop_sidebar); ?>">
	<div class="container">
		<div class="row">
            <!-- Left Sidebar here-->

            <?php if(is_single()){
                if ( is_active_sidebar( 'sidebar-shop' ) && $wc_single_product_sidebar == 'left') { ?>
                    <div class="col-lg-4 col-md-12 col-12 mt_md--40 mt_sm--40">
                        <div class="keystroke-shop-sidebar keystroke-shop-sidebar-left">
                            <?php dynamic_sidebar('sidebar-shop'); ?>
                        </div>
                    </div>
                <?php }
            } else {
                if ( is_active_sidebar( 'sidebar-shop' ) && $wc_general_sidebar == 'left') { ?>
                    <div class="col-lg-4 col-md-12 col-12 mt_md--40 mt_sm--40">
                        <div class="keystroke-shop-sidebar keystroke-shop-sidebar-left">
                            <?php dynamic_sidebar('sidebar-shop'); ?>
                        </div>
                    </div>
                <?php }
            } ?>

			<div class="<?php echo esc_attr($keystroke_shop_wrapper_class); ?>">
				<div class="keystroke-container-content ">