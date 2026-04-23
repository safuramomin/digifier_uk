<?php
/**
 * @author  Axilthemes
 * @since   1.0
 * @version 1.0
 * @package keystroke
 */

global $product;
$keystroke_options 	= Helper::axil_get_options();
do_action( 'woocommerce_product_meta_start' );
$cats_html = wc_get_product_category_list( $product->get_id(), ', ', '<div class="product-meta"><span>' . _n( 'Category:', 'Categories:', count( $product->get_category_ids() ), 'keystroke' ) . '</span> ', '</div>' );
$tags_html = wc_get_product_tag_list( $product->get_id(), ', ', '<div class="product-meta"><span>' . _n( 'Tag:', 'Tags:', count( $product->get_tag_ids() ), 'keystroke' ) . '</span> ', '</div>' );
if ( isset($keystroke_options['wc_cats']) && !empty($keystroke_options['wc_cats']) ) {
	echo wp_kses_post( $cats_html );
}
if ( isset($keystroke_options['wc_tags']) && !empty($keystroke_options['wc_tags']) ) {
	echo wp_kses_post( $tags_html );
}
do_action( 'woocommerce_product_meta_end' ); 