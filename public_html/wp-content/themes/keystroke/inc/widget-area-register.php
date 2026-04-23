<?php
/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */

if(!function_exists('axil_widgets_init')){
    function axil_widgets_init() {

        register_sidebar(array(
            'name' => esc_html__('Sidebar', 'keystroke'),
            'id' => 'sidebar-1',
            'description' => esc_html__('Add widgets here.', 'keystroke'),
            'before_widget' => '<div id="%1$s" class="axil-single-widget %2$s mt--65 mt_sm--30 mt_md--30">',
            'after_widget' => '</div>',
            'before_title' => '<h4 class="title mb--15">',
            'after_title' => '</h4>',
        ));

        if ( class_exists( 'WooCommerce' ) ) {
            register_sidebar(array(
                'name' => esc_html__('Shop Sidebar', 'keystroke'),
                'id' => 'sidebar-shop',
                'description' => esc_html__('Add widgets here.', 'keystroke'),
                'before_widget' => '<div id="%1$s" class="axil-single-widget %2$s mt--65 mt_sm--30 mt_md--30">',
                'after_widget' => '</div>',
                'before_title' => '<h4 class="title mb--15">',
                'after_title' => '</h4>',
            ));
        }

        $number_of_widget 	= 4;
        $axil_widget_titles = array(
            '1' => esc_html__( 'Footer 1', 'keystroke' ),
            '2' => esc_html__( 'Footer 2', 'keystroke' ),
            '3' => esc_html__( 'Footer 3', 'keystroke' ),
            '4' => esc_html__( 'Footer 4', 'keystroke' ),
            '5' => esc_html__( 'Footer 5', 'keystroke' ),
            '6' => esc_html__( 'Footer 6', 'keystroke' ),
        );
        for ( $i = 1; $i <= $number_of_widget; $i++ ) {
            register_sidebar( array(
                'name'          => $axil_widget_titles[$i],
                'id'            => 'footer-'. $i,
                'before_widget' => '<div id="%1$s" class="footer-widget-item widget %2$s">',
                'after_widget'  => '</div>',
                'before_title'  => '<h6 class="title">',
                'after_title'   => '</h6>',
            ) );
        }
    }
}
add_action( 'widgets_init', 'axil_widgets_init' );
