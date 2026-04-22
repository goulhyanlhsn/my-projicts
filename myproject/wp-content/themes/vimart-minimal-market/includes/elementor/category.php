<?php
if ( ! class_exists( 'Vimart_Minimal_Market_Elementor_Category' ) ) {
	class Vimart_Minimal_Market_Elementor_Category extends \Elementor\Widget_Base {
		public function get_name() {
			return 'category';
		}

		public function get_title() {
			return esc_html__( 'Vimart Minimal Market: Category', 'vimart-minimal-market' );
		}

		public function get_icon() {
			return 'eicon-product-categories';
		}

		public function get_categories() {
			return [ 'vimart-minimal-market' ];
		}

		protected function register_controls() {

			$this->start_controls_section(
				'general_section',
				[
					'label' => esc_html__( 'General', 'vimart-minimal-market' ),
				]
			);
			$product_category_options = array();
			$args                     = array();
			$product_categories       = get_terms( 'product_cat', $args );
			if ( ! empty( $product_categories ) ) {
				foreach ( $product_categories as $key => $value ) {
					$product_category_options[ $value->slug ] = $value->name;
				}
			}
			$this->add_control(
				'category_slug',
				[
					'label'       => esc_html__( 'Category', 'vimart-minimal-market' ),
					'type'        => \Elementor\Controls_Manager::SELECT2,
					'multiple'    => false,
					'options'     => $product_category_options,
					'default'     => '',
					'label_block' => true
				]
			);

			$this->end_controls_section();

		}

		protected function render() {
			$atts     = $this->get_settings_for_display();
			$cat_slug = $atts['category_slug'];
			$term     = get_term_by( 'slug', $cat_slug, 'product_cat' );
			if ( $term && ! is_wp_error( $term ) ) { ?>
                <div class="vimart-minimal-market-category">
                    <a class="category-overlay" href="<?php echo esc_url( get_term_link( $term ) ); ?>"></a>
                    <div class="category-thumb-wrap">
						<?php
						$thumbnail_id = get_term_meta( $term->term_id, 'thumbnail_id', true );
						if ( ! empty( wp_get_attachment_image( $thumbnail_id, 'full' ) ) ) {
							echo wp_get_attachment_image( $thumbnail_id, 'full' );
						} else { ?>
                            <img src="<?php echo esc_url( wc_placeholder_img_src( 'woocommerce_single' ) ); ?>"
                                 alt="<?php echo esc_attr__( 'placeholder', 'vimart-minimal-market' ); ?>">
						<?php } ?>
                    </div>
                    <h3 class="category-title"><?php echo esc_html( $term->name ); ?></h3>
                </div>
			<?php }
		}
	}
}