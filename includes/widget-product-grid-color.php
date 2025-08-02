<?php
use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) exit;

class Elementor_Product_Grid_Color extends Widget_Base {

    public function get_name() {
        return 'product_grid_color';
    }

    public function get_title() {
        return 'Product Grid with Color';
    }

    public function get_icon() {
        return 'eicon-products';
    }

    public function get_categories() {
        return [ 'general' ];
    }

    protected function render() {
        $args = [
            'post_type' => 'product',
            'posts_per_page' => 8,
            'post_status' => 'publish',
        ];

        $loop = new WP_Query($args);

        if ( $loop->have_posts() ) {
            echo '<div class="custom-product-grid">';
            while ( $loop->have_posts() ) : $loop->the_post();
                global $product;

                if ( ! $product->is_type('variable') ) continue;

                $product_id = $product->get_id();
                $variations = $product->get_available_variations();
                $main_img = wp_get_attachment_image_src( get_post_thumbnail_id(), 'medium' );

                echo '<div class="product-item" data-product-id="' . esc_attr( $product_id ) . '">';
                echo '<img class="product-main-img" src="' . esc_url( $main_img[0] ) . '" alt="">';

                echo '<div class="color-swatches">';
                foreach ( $variations as $variation ) {
                    $color_name = $variation['attributes']['attribute_pa_color'] ?? '';
                    $img = $variation['image']['src'] ?? '';
                    $term = get_term_by('slug', $color_name, 'pa_color');
                    $hex = get_term_meta($term->term_id, 'term_color', true);

                    if ( $hex && $img ) {
                        echo '<span class="color-swatch" 
                                data-img="' . esc_url( $img ) . '" 
                                title="' . esc_attr( $color_name ) . '" 
                                style="background-color:' . esc_attr( $hex ) . ';">
                              </span>';
                    }
                }
                echo '</div>'; // swatches
                echo '</div>'; // product item
            endwhile;
            echo '</div>';
            wp_reset_postdata();
        }
    }
}
