<?php
if ( ! defined( 'ABSPATH' ) ) exit;

if ( ! class_exists('\Elementor\Widget_Base') ) {
    return; // prevent fatal error if class isn't available
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Border;


class MEPG_Product_Grid_Widget extends Widget_Base {

    public function get_name(): string {
        return 'mepg_product_grid';
    }


    public function get_title(): string {
        return 'Product Grid';
    }

    public function get_style_depends(): array {
		return [ 'mepg-grid-style' ];
	}

    public function get_icon(): string {
        return 'eicon-products';
    }

    public function get_categories(): array {
        return [ 'woocommerce-elements' ];
    }



    

    protected function register_controls(): void {


            // Content Section

        $this->start_controls_section(
            'content_section',
            [ 'label' => 'Content' ]
        );

        
    // Add your content controls here
    // Example:

        $this->add_control( 'num_items', [
            'label'   => 'Number of products',
            'type'    => Controls_Manager::NUMBER,
            'default' => 6,
        ]);

        $this->add_control( 'columns', [
            'label'   => 'Columns',
            'type'    => Controls_Manager::NUMBER,
            'default' => 3,
        ]);



		$this->add_control(
			'title',
			[
				'type' => \Elementor\Controls_Manager::TEXT,
				'label' => esc_html__( 'Title', 'textdomain' ),
				'placeholder' => esc_html__( 'This is place holder', 'textdomain' ),
			]
		);


$this->add_control(
			'size',
			[
				'type' => \Elementor\Controls_Manager::NUMBER,
				'label' => esc_html__( 'Size', 'textdomain' ),
				'placeholder' => '0',
				'min' => 0,
				'max' => 100,
				'step' => 1,
				'default' => 50,
			]
		);


        $this->add_control(
			'open_lightbox',
			[
				'type' => \Elementor\Controls_Manager::SELECT,
				'label' => esc_html__( 'Lightbox', 'textdomain' ),
				'options' => [
					'default' => esc_html__( 'Default', 'textdomain' ),
					'yes' => esc_html__( 'Yes', 'textdomain' ),
					'no' => esc_html__( 'No', 'textdomain' ),
				],
				'default' => 'no',
			]
		);

        $this->add_control( 'orderby', args: [
            'label'   => 'Order By',
            'type'    => Controls_Manager::SELECT,
            'options' => [
                'date'  => 'Newest',
                'price' => 'Price',
                'title' => 'Title',
            ],
            'default' => 'date',
        ]);

$this->add_control(
            'attribute_slug',
            [
                'label' => __( 'Color Attribute Slug', 'plugin-name' ),
                'type' => Controls_Manager::TEXT,
                'default' => 'pa_color',
            ]
        );
      
    $this->end_controls_section();  // <--- END content_section


    //color attribute widget

    

         // Content Section 2

        $this->start_controls_section(
            'content_section_2',
            [ 'label' => 'Hello' ]
        );
    $this->end_controls_section();  // <--- END content_section


$this->start_controls_section(
    'section_title_style',
    [
       'label' => 'Product ',
        'tab'   => Controls_Manager::TAB_STYLE,
    ]
);

$this->add_group_control(
    Group_Control_Typography::get_type(),
    [
        'name'     => 'title_typography',
        'label'    => 'Typography',
        'selector' => '{{WRAPPER}} .mepg-item h3',
    ]
);



$this->add_control(
    'title_color',
    [
        'label'     => 'Title Color',
        'type'      => Controls_Manager::COLOR,
        'default'   => '#333333',
        'selectors' => [
            '{{WRAPPER}} .mepg-item h3' => 'color: {{VALUE}};',
        ],
    ]
);

        $this->add_control(
           'button_color',
            [
                'label'     => 'Add to Cart Button Color',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#0073aa',
                'selectors' => [
                '{{WRAPPER}} .mepg-item .add_to_cart_button' => 'background-color: {{VALUE}}; border-color: {{VALUE}};',
                ],
            ]
);


        $this->add_control(
  'price_color',
  [
    'label'     => 'Price Color',
    'type'      => \Elementor\Controls_Manager::COLOR,
    'default'   => '#000',
    'selectors' => [
      '{{WRAPPER}} .mepg-item .price' => 'color: {{VALUE}};',
    ],
  ]
);




        $this->end_controls_section();




        //image contorl
$this->start_controls_section('section_image_style', [
  'label' => 'Image Settings',
  'tab' => Controls_Manager::TAB_STYLE,
]);

$this->add_group_control(Group_Control_Border::get_type(), [
  'name'      => 'image_border',
  'label'     => 'Image Border',
  'selector'  => '{{WRAPPER}} .mepg-item img',
]);

$this->add_control('image_padding', [
  'label'      => 'Image Padding',
  'type'       => Controls_Manager::DIMENSIONS,
  'size_units' => ['px', '%', 'em'],
  'selectors' => [
    '{{WRAPPER}} .mepg-item img' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
  ],
]);

$this->add_control('image_margin', [
  'label'      => 'Image Margin',
  'type'       => Controls_Manager::DIMENSIONS,
  'size_units' => ['px', '%', 'em'],
  'selectors' => [
    '{{WRAPPER}} .mepg-item img' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
  ],
]);


$this->end_controls_section();
        
    }



    protected function render(): void {
        $settings = $this->get_settings_for_display();
    
        $args = [
            'post_type'      => 'product',
            'posts_per_page' => (int) $settings['num_items'],
            'orderby'        => sanitize_text_field( $settings['orderby'] ),
            'order'          => 'DESC',

        ];

        $query = new WP_Query( $args );
        if ( $query->have_posts() ) {

            echo '<div class="mepg-grid columns-' . esc_attr($settings['columns']) . '">';
            while ( $query->have_posts() ) {
                $query->the_post();
                global $product;

                ?>
                <div class="mepg-item">
                  <a href="<?php the_permalink(); ?>">
                    <?php the_post_thumbnail('medium'); ?>
                    <h3><?php the_title(); ?></h3>
                  </a>
                  <div class="price"><?php echo $product->get_price_html(); ?></div>


                  <?php

               // WooCommerce color attribute

     if ( $product && $product->is_type('variable') ) {
    $available_variations = $product->get_available_variations();
    $used_colors = [];

    if ( ! empty( $available_variations ) ) {
        echo '<div class="product-color-swatches"><strong>Available Colors:</strong><br>';

        foreach ( $available_variations as $variation ) {
            if ( isset( $variation['attributes']['attribute_pa_color'] ) ) {
                $color_slug = $variation['attributes']['attribute_pa_color'];

                // Skip duplicates
                if ( in_array( $color_slug, $used_colors ) ) {
                    continue;
                }

                $used_colors[] = $color_slug;

                // Get term object
                $term = get_term_by( 'slug', $color_slug, 'pa_color' );

                if ( $term && ! is_wp_error( $term ) ) {
                    $color_name = $term->name;
                    $color_hex  = get_term_meta( $term->term_id, 'term_color', true );

                    if ( ! $color_hex ) {
                        $color_hex = '#ccc'; // fallback
                    }

                    echo '<span class="color-dot" title="' . esc_attr( $color_name ) . '" style="display:inline-block;width:16px;height:16px;border-radius:50%;margin-right:6px;background-color:' . esc_attr( $color_hex ) . ';"></span>';
                }
            }
        }

        echo '</div>';
    }
}


if ( $product->is_type( 'variable' ) ) {
    $available_variations = $product->get_available_variations();

    foreach ( $available_variations as $variation ) {
        $variation_id = $variation['variation_id'];
        $attributes = $variation['attributes']; // e.g., ['attribute_pa_color' => 'red']
        $price_html = $variation['price_html'];
        $image_src = $variation['image']['src'];
        

        // Example: get color slug
        $color_slug = $attributes['attribute_pa_color'] ?? '';

        echo 'Variation ID: ' . esc_html( $variation_id ) . '<br>';
        echo 'Color: ' . esc_html( $color_slug ) . '<br>';
        echo 'Price: ' . $price_html . '<br>';
        echo '<img src="' . esc_url( $image_src ) . '" width="50">';
    }
}




//   $colors = wc_get_product_terms( $product->get_id(), 'pa_color', array( 'fields' => 'all' ) );

          
                // WooCommerce add to cart button markup
                  if ( $product->is_in_stock() ) {
                      echo sprintf(
                          '<a href="%s" data-quantity="1" class="button add_to_cart_button ajax_add_to_cart" data-product_id="%d" rel="nofollow">%s</a>',
                          esc_url( $product->add_to_cart_url() ),
                          esc_attr( $product->get_id() ),
                          esc_html( $product->add_to_cart_text() )
                      );
                  } else {
                      echo '<span class="out-of-stock">Out of stock</span>';
                  }
                  ?>

                  
                </div>
                <?php
            }
            echo '</div>';
            wp_reset_postdata();
        } else {
            echo '<p>No products found.</p>';
        }
    }

    



    
}


