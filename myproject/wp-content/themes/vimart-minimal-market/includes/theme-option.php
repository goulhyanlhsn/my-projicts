<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
if ( ! class_exists( 'Vimart_Minimal_Market_Theme_Option' ) ) {
	class Vimart_Minimal_Market_Theme_Option {

		protected static $initialized = false;
		protected static $font_family;
		protected static $sidebar;

		public static function initialize() {
			if ( self::$initialized ) {
				return;
			}
			add_action( 'init', array( __CLASS__, 'vimart_minimal_market_set_params' ) );
			add_action( 'customize_register', array( __CLASS__, 'vimart_minimal_market_customize_register' ) );
			self::$initialized = true;
		}

		public static function vimart_minimal_market_set_params() {
			self::$font_family = array(
				''           => 'Font Family',
				'Roboto'     => 'Roboto',
				'Open Sans'  => 'Open Sans',
				'Montserrat' => 'Montserrat',
				'Poppins'    => 'Poppins',
			);
			self::$sidebar     = array(
				'left'  => esc_html__( 'Left Sidebar', 'vimart-minimal-market' ),
				'right' => esc_html__( 'Right Sidebar', 'vimart-minimal-market' ),
				'full'  => esc_html__( 'No Sidebar', 'vimart-minimal-market' ),
			);
		}

		public static function vimart_minimal_market_sanitize_choices( $input, $setting ) {
			$control = $setting->manager->get_control( $setting->id );
			$choices = ( isset( $control->choices ) && is_array( $control->choices ) ) ? $control->choices : array();

			return array_key_exists( $input, $choices ) ? $input : $setting->default;
		}

		public static function vimart_minimal_market_sanitize_number_range( $number, $setting ) {
			$number = floatval( $number );
			$attrs  = ! empty( $setting->manager->get_control( $setting->id )->input_attrs ) ? $setting->manager->get_control( $setting->id )->input_attrs : array();
			$min    = ! empty( $attrs['min'] ) ? $attrs['min'] : $number;
			$max    = ! empty( $attrs['max'] ) ? $attrs['max'] : $number;
			$step   = ! empty( $attrs['step'] ) ? $attrs['step'] : 1;
			if ( $number < $min || $number > $max ) {
				return $setting->default;
			}
			$number = $step ? round( $number / $step ) * $step : $number;

			return round( $number, 4 );
		}

		public static function vimart_minimal_market_validate_positive_integer( $validity, $value ) {
			$value_check = floatval( $value );
			if ( trim( $value ) != '' && ( $value_check < 0 ) ) {
				$validity->add( 'out_of_range', esc_html__( 'Value must be greater than 0.', 'vimart-minimal-market' ) );
			}

			return $validity;
		}

		public static function vimart_minimal_market_validate_logo_width( $validity, $value ) {
			$value_check = floatval( $value );
			if ( trim( $value ) != '' && ( $value_check < 50 || $value_check > 300 ) ) {
				$validity->add( 'out_of_range', esc_html__( 'Value must be between 50 and 300.', 'vimart-minimal-market' ) );
			}

			return $validity;
		}

		public static function vimart_minimal_market_validate_font_size( $validity, $value ) {
			$value_check = floatval( $value );
			if ( trim( $value ) != '' && ( $value_check < 10 || $value_check > 40 ) ) {
				$validity->add( 'out_of_range', esc_html__( 'Value must be between 10 and 40.', 'vimart-minimal-market' ) );
			}

			return $validity;
		}

		public static function vimart_minimal_market_validate_line_height( $validity, $value ) {
			$value_check = floatval( $value );
			if ( trim( $value ) != '' && ( $value_check < 1 || $value_check > 3 ) ) {
				$validity->add( 'out_of_range', esc_html__( 'Value must be between 1 and 3.', 'vimart-minimal-market' ) );
			}

			return $validity;
		}

		public static function vimart_minimal_market_customize_register( $wp_customize ) {
			/**
			 * Section: Logo width
			 */
			$wp_customize->add_setting( 'vimart_minimal_market_header_logo_width', array(
				'default'           => 150,
				'sanitize_callback' => array( __CLASS__, 'vimart_minimal_market_sanitize_number_range' ),
				'validate_callback' => array( __CLASS__, 'vimart_minimal_market_validate_logo_width' ),
			) );
			$wp_customize->add_control( 'vimart_minimal_market_header_logo_width', array(
				'label'       => esc_html__( 'Header Logo Width (Unit px)', 'vimart-minimal-market' ),
				'section'     => 'title_tagline',
				'priority'    => 8,
				'type'        => 'number',
				'input_attrs' => array(
					'min'  => 50,
					'max'  => 300,
					'step' => 1,
				),
			) );
			$wp_customize->add_setting( 'vimart_minimal_market_header_logo_mobile_width', array(
				'default'           => 100,
				'sanitize_callback' => array( __CLASS__, 'vimart_minimal_market_sanitize_number_range' ),
				'validate_callback' => array( __CLASS__, 'vimart_minimal_market_validate_logo_width' ),
			) );
			$wp_customize->add_control( 'vimart_minimal_market_header_logo_mobile_width', array(
				'label'       => esc_html__( 'Header Logo Mobile Width (Unit px)', 'vimart-minimal-market' ),
				'section'     => 'title_tagline',
				'priority'    => 8,
				'type'        => 'number',
				'input_attrs' => array(
					'min'  => 50,
					'max'  => 300,
					'step' => 1,
				),
			) );
			/**
			 * Section: Typography
			 */
			$wp_customize->add_section( 'vimart_minimal_market_typography_section', array(
				'title'    => esc_html__( 'Typography', 'vimart-minimal-market' ),
				'priority' => 39,
			) );
			$wp_customize->add_setting( 'vimart_minimal_market_body_font_family', array(
				'default'           => '',
				'sanitize_callback' => array( __CLASS__, 'vimart_minimal_market_sanitize_choices' ),
			) );
			$wp_customize->add_control( 'vimart_minimal_market_body_font_family', array(
				'label'   => esc_html__( 'Body Font Family', 'vimart-minimal-market' ),
				'section' => 'vimart_minimal_market_typography_section',
				'type'    => 'select',
				'choices' => self::$font_family,
			) );
			$wp_customize->add_setting( 'vimart_minimal_market_body_font_size', array(
				'default'           => '',
				'sanitize_callback' => array( __CLASS__, 'vimart_minimal_market_sanitize_number_range' ),
				'validate_callback' => array( __CLASS__, 'vimart_minimal_market_validate_font_size' ),
			) );
			$wp_customize->add_control( 'vimart_minimal_market_body_font_size', array(
				'label'       => esc_html__( 'Body Font Size (Unit px)', 'vimart-minimal-market' ),
				'section'     => 'vimart_minimal_market_typography_section',
				'type'        => 'number',
				'input_attrs' => array(
					'min'  => 10,
					'max'  => 40,
					'step' => 1,
				),
			) );
			$wp_customize->add_setting( 'vimart_minimal_market_body_line_height', array(
				'default'           => '',
				'sanitize_callback' => array( __CLASS__, 'vimart_minimal_market_sanitize_number_range' ),
				'validate_callback' => array( __CLASS__, 'vimart_minimal_market_validate_line_height' ),
			) );
			$wp_customize->add_control( 'vimart_minimal_market_body_line_height', array(
				'label'       => esc_html__( 'Body Line Height', 'vimart-minimal-market' ),
				'section'     => 'vimart_minimal_market_typography_section',
				'type'        => 'number',
				'input_attrs' => array(
					'min'  => 1,
					'max'  => 3,
					'step' => 0.1,
				),
			) );
			$wp_customize->add_setting( 'vimart_minimal_market_body_color', array(
				'default'           => '',
				'sanitize_callback' => 'sanitize_hex_color'
			) );
			$wp_customize->add_control( new WP_Customize_Color_Control(
				$wp_customize,
				'vimart_minimal_market_body_color',
				array(
					'label'   => esc_html__( 'Body Color', 'vimart-minimal-market' ),
					'section' => 'vimart_minimal_market_typography_section',
				)
			) );
			//h1
			$wp_customize->add_setting( 'vimart_minimal_market_h1_font_family', array(
				'default'           => '',
				'sanitize_callback' => array( __CLASS__, 'vimart_minimal_market_sanitize_choices' ),
			) );
			$wp_customize->add_control( 'vimart_minimal_market_h1_font_family', array(
				'label'   => esc_html__( 'H1 Font Family', 'vimart-minimal-market' ),
				'section' => 'vimart_minimal_market_typography_section',
				'type'    => 'select',
				'choices' => self::$font_family,
			) );
			$wp_customize->add_setting( 'vimart_minimal_market_h1_font_size', array(
				'default'           => '',
				'sanitize_callback' => array( __CLASS__, 'vimart_minimal_market_sanitize_number_range' ),
				'validate_callback' => array( __CLASS__, 'vimart_minimal_market_validate_font_size' ),
			) );
			$wp_customize->add_control( 'vimart_minimal_market_h1_font_size', array(
				'label'       => esc_html__( 'H1 Font Size (Unit px)', 'vimart-minimal-market' ),
				'section'     => 'vimart_minimal_market_typography_section',
				'type'        => 'number',
				'input_attrs' => array(
					'min'  => 10,
					'max'  => 40,
					'step' => 1,
				),
			) );
			$wp_customize->add_setting( 'vimart_minimal_market_h1_line_height', array(
				'default'           => '',
				'sanitize_callback' => array( __CLASS__, 'vimart_minimal_market_sanitize_number_range' ),
				'validate_callback' => array( __CLASS__, 'vimart_minimal_market_validate_line_height' ),
			) );
			$wp_customize->add_control( 'vimart_minimal_market_h1_line_height', array(
				'label'       => esc_html__( 'H1 Line Height', 'vimart-minimal-market' ),
				'section'     => 'vimart_minimal_market_typography_section',
				'type'        => 'number',
				'input_attrs' => array(
					'min'  => 1,
					'max'  => 3,
					'step' => 0.1,
				),
			) );
			$wp_customize->add_setting( 'vimart_minimal_market_h1_color', array(
				'default'           => '',
				'sanitize_callback' => 'sanitize_hex_color'
			) );
			$wp_customize->add_control( new WP_Customize_Color_Control(
				$wp_customize,
				'vimart_minimal_market_h1_color',
				array(
					'label'   => esc_html__( 'H1 Color', 'vimart-minimal-market' ),
					'section' => 'vimart_minimal_market_typography_section',
				)
			) );
			//h2
			$wp_customize->add_setting( 'vimart_minimal_market_h2_font_family', array(
				'default'           => '',
				'sanitize_callback' => array( __CLASS__, 'vimart_minimal_market_sanitize_choices' ),
			) );
			$wp_customize->add_control( 'vimart_minimal_market_h2_font_family', array(
				'label'   => esc_html__( 'H2 Font Family', 'vimart-minimal-market' ),
				'section' => 'vimart_minimal_market_typography_section',
				'type'    => 'select',
				'choices' => self::$font_family,
			) );
			$wp_customize->add_setting( 'vimart_minimal_market_h2_font_size', array(
				'default'           => '',
				'sanitize_callback' => array( __CLASS__, 'vimart_minimal_market_sanitize_number_range' ),
				'validate_callback' => array( __CLASS__, 'vimart_minimal_market_validate_font_size' ),
			) );
			$wp_customize->add_control( 'vimart_minimal_market_h2_font_size', array(
				'label'       => esc_html__( 'H2 Font Size (Unit px)', 'vimart-minimal-market' ),
				'section'     => 'vimart_minimal_market_typography_section',
				'type'        => 'number',
				'input_attrs' => array(
					'min'  => 10,
					'max'  => 40,
					'step' => 1,
				),
			) );
			$wp_customize->add_setting( 'vimart_minimal_market_h2_line_height', array(
				'default'           => '',
				'sanitize_callback' => array( __CLASS__, 'vimart_minimal_market_sanitize_number_range' ),
				'validate_callback' => array( __CLASS__, 'vimart_minimal_market_validate_line_height' ),
			) );
			$wp_customize->add_control( 'vimart_minimal_market_h2_line_height', array(
				'label'       => esc_html__( 'H2 Line Height', 'vimart-minimal-market' ),
				'section'     => 'vimart_minimal_market_typography_section',
				'type'        => 'number',
				'input_attrs' => array(
					'min'  => 1,
					'max'  => 3,
					'step' => 0.1,
				),
			) );
			$wp_customize->add_setting( 'vimart_minimal_market_h2_color', array(
				'default'           => '',
				'sanitize_callback' => 'sanitize_hex_color'
			) );
			$wp_customize->add_control( new WP_Customize_Color_Control(
				$wp_customize,
				'vimart_minimal_market_h2_color',
				array(
					'label'   => esc_html__( 'H2 Color', 'vimart-minimal-market' ),
					'section' => 'vimart_minimal_market_typography_section',
				)
			) );
			//h3
			$wp_customize->add_setting( 'vimart_minimal_market_h3_font_family', array(
				'default'           => '',
				'sanitize_callback' => array( __CLASS__, 'vimart_minimal_market_sanitize_choices' ),
			) );
			$wp_customize->add_control( 'vimart_minimal_market_h3_font_family', array(
				'label'   => esc_html__( 'H3 Font Family', 'vimart-minimal-market' ),
				'section' => 'vimart_minimal_market_typography_section',
				'type'    => 'select',
				'choices' => self::$font_family,
			) );
			$wp_customize->add_setting( 'vimart_minimal_market_h3_font_size', array(
				'default'           => '',
				'sanitize_callback' => array( __CLASS__, 'vimart_minimal_market_sanitize_number_range' ),
				'validate_callback' => array( __CLASS__, 'vimart_minimal_market_validate_font_size' ),
			) );
			$wp_customize->add_control( 'vimart_minimal_market_h3_font_size', array(
				'label'       => esc_html__( 'H3 Font Size (Unit px)', 'vimart-minimal-market' ),
				'section'     => 'vimart_minimal_market_typography_section',
				'type'        => 'number',
				'input_attrs' => array(
					'min'  => 10,
					'max'  => 40,
					'step' => 1,
				),
			) );
			$wp_customize->add_setting( 'vimart_minimal_market_h3_line_height', array(
				'default'           => '',
				'sanitize_callback' => array( __CLASS__, 'vimart_minimal_market_sanitize_number_range' ),
				'validate_callback' => array( __CLASS__, 'vimart_minimal_market_validate_line_height' ),
			) );
			$wp_customize->add_control( 'vimart_minimal_market_h3_line_height', array(
				'label'       => esc_html__( 'H3 Line Height', 'vimart-minimal-market' ),
				'section'     => 'vimart_minimal_market_typography_section',
				'type'        => 'number',
				'input_attrs' => array(
					'min'  => 1,
					'max'  => 3,
					'step' => 0.1,
				),
			) );
			$wp_customize->add_setting( 'vimart_minimal_market_h3_color', array(
				'default'           => '',
				'sanitize_callback' => 'sanitize_hex_color'
			) );
			$wp_customize->add_control( new WP_Customize_Color_Control(
				$wp_customize,
				'vimart_minimal_market_h3_color',
				array(
					'label'   => esc_html__( 'H3 Color', 'vimart-minimal-market' ),
					'section' => 'vimart_minimal_market_typography_section',
				)
			) );
			//h4
			$wp_customize->add_setting( 'vimart_minimal_market_h4_font_family', array(
				'default'           => '',
				'sanitize_callback' => array( __CLASS__, 'vimart_minimal_market_sanitize_choices' ),
			) );
			$wp_customize->add_control( 'vimart_minimal_market_h4_font_family', array(
				'label'   => esc_html__( 'H4 Font Family', 'vimart-minimal-market' ),
				'section' => 'vimart_minimal_market_typography_section',
				'type'    => 'select',
				'choices' => self::$font_family,
			) );
			$wp_customize->add_setting( 'vimart_minimal_market_h4_font_size', array(
				'default'           => '',
				'sanitize_callback' => array( __CLASS__, 'vimart_minimal_market_sanitize_number_range' ),
				'validate_callback' => array( __CLASS__, 'vimart_minimal_market_validate_font_size' ),
			) );
			$wp_customize->add_control( 'vimart_minimal_market_h4_font_size', array(
				'label'       => esc_html__( 'H4 Font Size (Unit px)', 'vimart-minimal-market' ),
				'section'     => 'vimart_minimal_market_typography_section',
				'type'        => 'number',
				'input_attrs' => array(
					'min'  => 10,
					'max'  => 40,
					'step' => 1,
				),
			) );
			$wp_customize->add_setting( 'vimart_minimal_market_h4_line_height', array(
				'default'           => '',
				'sanitize_callback' => array( __CLASS__, 'vimart_minimal_market_sanitize_number_range' ),
				'validate_callback' => array( __CLASS__, 'vimart_minimal_market_validate_line_height' ),
			) );
			$wp_customize->add_control( 'vimart_minimal_market_h4_line_height', array(
				'label'       => esc_html__( 'H4 Line Height', 'vimart-minimal-market' ),
				'section'     => 'vimart_minimal_market_typography_section',
				'type'        => 'number',
				'input_attrs' => array(
					'min'  => 1,
					'max'  => 3,
					'step' => 0.1,
				),
			) );
			$wp_customize->add_setting( 'vimart_minimal_market_h4_color', array(
				'default'           => '',
				'sanitize_callback' => 'sanitize_hex_color'
			) );
			$wp_customize->add_control( new WP_Customize_Color_Control(
				$wp_customize,
				'vimart_minimal_market_h4_color',
				array(
					'label'   => esc_html__( 'H4 Color', 'vimart-minimal-market' ),
					'section' => 'vimart_minimal_market_typography_section',
				)
			) );
			//h5
			$wp_customize->add_setting( 'vimart_minimal_market_h5_font_family', array(
				'default'           => '',
				'sanitize_callback' => array( __CLASS__, 'vimart_minimal_market_sanitize_choices' ),
			) );
			$wp_customize->add_control( 'vimart_minimal_market_h5_font_family', array(
				'label'   => esc_html__( 'H5 Font Family', 'vimart-minimal-market' ),
				'section' => 'vimart_minimal_market_typography_section',
				'type'    => 'select',
				'choices' => self::$font_family,
			) );
			$wp_customize->add_setting( 'vimart_minimal_market_h5_font_size', array(
				'default'           => '',
				'sanitize_callback' => array( __CLASS__, 'vimart_minimal_market_sanitize_number_range' ),
				'validate_callback' => array( __CLASS__, 'vimart_minimal_market_validate_font_size' ),
			) );
			$wp_customize->add_control( 'vimart_minimal_market_h5_font_size', array(
				'label'       => esc_html__( 'H5 Font Size (Unit px)', 'vimart-minimal-market' ),
				'section'     => 'vimart_minimal_market_typography_section',
				'type'        => 'number',
				'input_attrs' => array(
					'min'  => 10,
					'max'  => 40,
					'step' => 1,
				),
			) );
			$wp_customize->add_setting( 'vimart_minimal_market_h5_line_height', array(
				'default'           => '',
				'sanitize_callback' => array( __CLASS__, 'vimart_minimal_market_sanitize_number_range' ),
				'validate_callback' => array( __CLASS__, 'vimart_minimal_market_validate_line_height' ),
			) );
			$wp_customize->add_control( 'vimart_minimal_market_h5_line_height', array(
				'label'       => esc_html__( 'H5 Line Height', 'vimart-minimal-market' ),
				'section'     => 'vimart_minimal_market_typography_section',
				'type'        => 'number',
				'input_attrs' => array(
					'min'  => 1,
					'max'  => 3,
					'step' => 0.1,
				),
			) );
			$wp_customize->add_setting( 'vimart_minimal_market_h5_color', array(
				'default'           => '',
				'sanitize_callback' => 'sanitize_hex_color'
			) );
			$wp_customize->add_control( new WP_Customize_Color_Control(
				$wp_customize,
				'vimart_minimal_market_h5_color',
				array(
					'label'   => esc_html__( 'H5 Color', 'vimart-minimal-market' ),
					'section' => 'vimart_minimal_market_typography_section',
				)
			) );
			//h6
			$wp_customize->add_setting( 'vimart_minimal_market_h6_font_family', array(
				'default'           => '',
				'sanitize_callback' => array( __CLASS__, 'vimart_minimal_market_sanitize_choices' ),
			) );
			$wp_customize->add_control( 'vimart_minimal_market_h6_font_family', array(
				'label'   => esc_html__( 'H6 Font Family', 'vimart-minimal-market' ),
				'section' => 'vimart_minimal_market_typography_section',
				'type'    => 'select',
				'choices' => self::$font_family,
			) );
			$wp_customize->add_setting( 'vimart_minimal_market_h6_font_size', array(
				'default'           => '',
				'sanitize_callback' => array( __CLASS__, 'vimart_minimal_market_sanitize_number_range' ),
				'validate_callback' => array( __CLASS__, 'vimart_minimal_market_validate_font_size' ),
			) );
			$wp_customize->add_control( 'vimart_minimal_market_h6_font_size', array(
				'label'       => esc_html__( 'H6 Font Size (Unit px)', 'vimart-minimal-market' ),
				'section'     => 'vimart_minimal_market_typography_section',
				'type'        => 'number',
				'input_attrs' => array(
					'min'  => 10,
					'max'  => 40,
					'step' => 1,
				),
			) );
			$wp_customize->add_setting( 'vimart_minimal_market_h6_line_height', array(
				'default'           => '',
				'sanitize_callback' => array( __CLASS__, 'vimart_minimal_market_sanitize_number_range' ),
				'validate_callback' => array( __CLASS__, 'vimart_minimal_market_validate_line_height' ),
			) );
			$wp_customize->add_control( 'vimart_minimal_market_h6_line_height', array(
				'label'       => esc_html__( 'H6 Line Height', 'vimart-minimal-market' ),
				'section'     => 'vimart_minimal_market_typography_section',
				'type'        => 'number',
				'input_attrs' => array(
					'min'  => 1,
					'max'  => 3,
					'step' => 0.1,
				),
			) );
			$wp_customize->add_setting( 'vimart_minimal_market_h6_color', array(
				'default'           => '',
				'sanitize_callback' => 'sanitize_hex_color'
			) );
			$wp_customize->add_control( new WP_Customize_Color_Control(
				$wp_customize,
				'vimart_minimal_market_h6_color',
				array(
					'label'   => esc_html__( 'H6 Color', 'vimart-minimal-market' ),
					'section' => 'vimart_minimal_market_typography_section',
				)
			) );
			/**
			 * Section: Colors
			 */
			$wp_customize->add_setting(
				'vimart_minimal_market_main_color',
				array(
					'default'           => '',
					'sanitize_callback' => 'sanitize_hex_color',
				)
			);
			$wp_customize->add_control(
				new WP_Customize_Color_Control(
					$wp_customize,
					'vimart_minimal_market_main_color',
					array(
						'label'    => esc_html__( 'Main Color', 'vimart-minimal-market' ),
						'section'  => 'colors',
						'settings' => 'vimart_minimal_market_main_color',
					)
				)
			);
			/**
			 * Section: Social
			 */
			$wp_customize->add_section( 'vimart_minimal_market_social_section', array(
				'title'    => esc_html__( 'Social', 'vimart-minimal-market' ),
				'priority' => 41,
			) );
			$socials = array(
				'vimart_minimal_market_facebook'  => array(
					'label'   => esc_html__( 'Facebook URL', 'vimart-minimal-market' ),
					'default' => '',
				),
				'vimart_minimal_market_instagram' => array(
					'label'   => esc_html__( 'Instagram URL', 'vimart-minimal-market' ),
					'default' => '',
				),
				'vimart_minimal_market_pinterest' => array(
					'label'   => esc_html__( 'Pinterest URL', 'vimart-minimal-market' ),
					'default' => '',
				),
				'vimart_minimal_market_youtube'   => array(
					'label'   => esc_html__( 'YouTube URL', 'vimart-minimal-market' ),
					'default' => '',
				),
				'vimart_minimal_market_linkedin'  => array(
					'label'   => esc_html__( 'LinkedIn URL', 'vimart-minimal-market' ),
					'default' => '',
				),
			);
			foreach ( $socials as $network => $args ) {
				$wp_customize->add_setting( "{$network}_link", array(
					'default'           => $args['default'],
					'sanitize_callback' => 'esc_url_raw',
				) );
				$wp_customize->add_control( "{$network}_link", array(
					'label'   => esc_html( $args['label'] ),
					'section' => 'vimart_minimal_market_social_section',
					'type'    => 'url',
				) );
			}
			/**
			 * Section: Header
			 */
			$wp_customize->add_section( 'vimart_minimal_market_header_section', array(
				'title'    => esc_html__( 'Header', 'vimart-minimal-market' ),
				'priority' => 41,
			) );
			$wp_customize->add_setting( 'vimart_minimal_market_header_promote', array(
				'default'           => '',
				'sanitize_callback' => 'sanitize_text_field',
			) );
			$wp_customize->add_control( 'vimart_minimal_market_header_promote', array(
				'label'   => esc_html__( 'Promote Text', 'vimart-minimal-market' ),
				'section' => 'vimart_minimal_market_header_section',
				'type'    => 'textarea',
			) );
			$wp_customize->add_setting( 'vimart_minimal_market_enable_header_social', array(
				'default'           => false,
				'sanitize_callback' => 'wp_validate_boolean',
			) );
			$wp_customize->add_control( 'vimart_minimal_market_enable_header_social', array(
				'label'       => esc_html__( 'Enable Header Social', 'vimart-minimal-market' ),
				'description' => wp_kses_post(
					sprintf(
						__( 'You can edit social links <a href="%s">here</a>.', 'vimart-minimal-market' ),
						admin_url( 'customize.php?autofocus[section]=vimart_minimal_market_social_section' )
					)
				),
				'section'     => 'vimart_minimal_market_header_section',
				'type'        => 'checkbox',
			) );
			$wp_customize->add_setting( 'vimart_minimal_market_header_contact_title', array(
				'default'           => '',
				'sanitize_callback' => 'sanitize_text_field',
			) );
			$wp_customize->add_control( 'vimart_minimal_market_header_contact_title', array(
				'label'   => esc_html__( 'Contact Title', 'vimart-minimal-market' ),
				'section' => 'vimart_minimal_market_header_section',
				'type'    => 'text',
			) );
			$wp_customize->add_setting( 'vimart_minimal_market_header_contact_phone', array(
				'default'           => '',
				'sanitize_callback' => 'sanitize_text_field',
			) );
			$wp_customize->add_control( 'vimart_minimal_market_header_contact_phone', array(
				'label'   => esc_html__( 'Contact Phone Number', 'vimart-minimal-market' ),
				'section' => 'vimart_minimal_market_header_section',
				'type'    => 'text',
			) );
			$wp_customize->add_setting( 'vimart_minimal_market_header_shipping_title', array(
				'default'           => '',
				'sanitize_callback' => 'sanitize_text_field',
			) );
			$wp_customize->add_control( 'vimart_minimal_market_header_shipping_title', array(
				'label'   => esc_html__( 'Shipping Title', 'vimart-minimal-market' ),
				'section' => 'vimart_minimal_market_header_section',
				'type'    => 'text',
			) );
			$wp_customize->add_setting( 'vimart_minimal_market_header_shipping_text', array(
				'default'           => '',
				'sanitize_callback' => 'sanitize_text_field',
			) );
			$wp_customize->add_control( 'vimart_minimal_market_header_shipping_text', array(
				'label'   => esc_html__( 'Shipping Text', 'vimart-minimal-market' ),
				'section' => 'vimart_minimal_market_header_section',
				'type'    => 'text',
			) );
			/**
			 * Section: Footer
			 */
			$wp_customize->add_section( 'vimart_minimal_market_footer_section', array(
				'title'    => esc_html__( 'Footer', 'vimart-minimal-market' ),
				'priority' => 41,
			) );
			$wp_customize->add_setting( 'vimart_minimal_market_footer_logo', array(
				'default'           => '',
				'sanitize_callback' => 'esc_url_raw',
			) );
			$wp_customize->add_control(
				new WP_Customize_Image_Control(
					$wp_customize,
					'vimart_minimal_market_footer_logo',
					array(
						'label'    => esc_html__( 'Logo', 'vimart-minimal-market' ),
						'section'  => 'vimart_minimal_market_footer_section',
						'settings' => 'vimart_minimal_market_footer_logo',
					)
				)
			);
			$wp_customize->add_setting( 'vimart_minimal_market_footer_logo_width', array(
				'default'           => 150,
				'sanitize_callback' => array( __CLASS__, 'vimart_minimal_market_sanitize_number_range' ),
				'validate_callback' => array( __CLASS__, 'vimart_minimal_market_validate_logo_width' ),
			) );
			$wp_customize->add_control( 'vimart_minimal_market_footer_logo_width', array(
				'label'       => esc_html__( 'Logo Width (Unit px)', 'vimart-minimal-market' ),
				'section'     => 'vimart_minimal_market_footer_section',
				'type'        => 'number',
				'input_attrs' => array(
					'min'  => 50,
					'max'  => 300,
					'step' => 1,
				),
			) );
			$wp_customize->add_setting( 'vimart_minimal_market_footer_logo_mobile_width', array(
				'default'           => 100,
				'sanitize_callback' => array( __CLASS__, 'vimart_minimal_market_sanitize_number_range' ),
				'validate_callback' => array( __CLASS__, 'vimart_minimal_market_validate_logo_width' ),
			) );
			$wp_customize->add_control( 'vimart_minimal_market_footer_logo_mobile_width', array(
				'label'       => esc_html__( 'Logo Mobile Width (Unit px)', 'vimart-minimal-market' ),
				'section'     => 'vimart_minimal_market_footer_section',
				'type'        => 'number',
				'input_attrs' => array(
					'min'  => 50,
					'max'  => 300,
					'step' => 1,
				),
			) );
			$wp_customize->add_setting( 'vimart_minimal_market_footer_slogan', array(
				'default'           => '',
				'sanitize_callback' => 'sanitize_text_field',
			) );
			$wp_customize->add_control( 'vimart_minimal_market_footer_slogan', array(
				'label'   => esc_html__( 'Slogan', 'vimart-minimal-market' ),
				'section' => 'vimart_minimal_market_footer_section',
				'type'    => 'text',
			) );
			$wp_customize->add_setting( 'vimart_minimal_market_enable_footer_social', array(
				'default'           => false,
				'sanitize_callback' => 'wp_validate_boolean',
			) );
			$wp_customize->add_control( 'vimart_minimal_market_enable_footer_social', array(
				'label'       => esc_html__( 'Enable Footer Social', 'vimart-minimal-market' ),
				'description' => wp_kses_post(
					sprintf(
						__( 'You can edit social links <a href="%s">here</a>.', 'vimart-minimal-market' ),
						admin_url( 'customize.php?autofocus[section]=vimart_minimal_market_social_section' )
					)
				),
				'section'     => 'vimart_minimal_market_footer_section',
				'type'        => 'checkbox',
			) );
			$wp_customize->add_setting( 'vimart_minimal_market_footer_copyright', array(
				'default'           => '',
				'sanitize_callback' => 'sanitize_text_field',
			) );
			$wp_customize->add_control( 'vimart_minimal_market_footer_copyright', array(
				'label'       => esc_html__( 'Copyright', 'vimart-minimal-market' ),
				'description' => wp_kses_post(
					sprintf(
						__( '{current_year}: Current Year (%1$s) <br> {site_title}: Site Title (%2$s)', 'vimart-minimal-market' ),
						date( 'Y' ),
						get_bloginfo( 'name' )
					)
				),
				'section'     => 'vimart_minimal_market_footer_section',
				'type'        => 'textarea',
			) );
			$wp_customize->add_setting( 'vimart_minimal_market_footer_payment', array(
				'default'           => '',
				'sanitize_callback' => 'esc_url_raw',
			) );
			$wp_customize->add_control(
				new WP_Customize_Image_Control(
					$wp_customize,
					'vimart_minimal_market_footer_payment',
					array(
						'label'    => esc_html__( 'Payment', 'vimart-minimal-market' ),
						'section'  => 'vimart_minimal_market_footer_section',
						'settings' => 'vimart_minimal_market_footer_payment',
					)
				)
			);
			/**
			 * Panel: Blog
			 */
			$wp_customize->add_panel( 'vimart_minimal_market_blog_panel', array(
				'title'    => esc_html__( 'Blog/Post', 'vimart-minimal-market' ),
				'priority' => 42,
			) );
			/**
			 * Section: Blog
			 */
			$wp_customize->add_section( 'vimart_minimal_market_blog_section', array(
				'title'    => esc_html__( 'Blog', 'vimart-minimal-market' ),
				'panel'    => 'vimart_minimal_market_blog_panel',
				'priority' => 42,
			) );
			$wp_customize->add_setting( 'vimart_minimal_market_blog_sidebar_layout', array(
				'default'           => 'left',
				'sanitize_callback' => array( __CLASS__, 'vimart_minimal_market_sanitize_choices' ),
			) );
			$wp_customize->add_control( 'vimart_minimal_market_blog_sidebar_layout', array(
				'label'   => esc_html__( 'Blog Sidebar Layout', 'vimart-minimal-market' ),
				'section' => 'vimart_minimal_market_blog_section',
				'type'    => 'radio',
				'choices' => self::$sidebar,
			) );
			/**
			 * Section: Post
			 */
			$wp_customize->add_section( 'vimart_minimal_market_post_section', array(
				'title'    => esc_html__( 'Post', 'vimart-minimal-market' ),
				'panel'    => 'vimart_minimal_market_blog_panel',
				'priority' => 42,
			) );
			$wp_customize->add_setting( 'vimart_minimal_market_enable_post_shares', array(
				'default'           => false,
				'sanitize_callback' => 'wp_validate_boolean',
			) );
			$wp_customize->add_control( 'vimart_minimal_market_enable_post_shares', array(
				'label'   => esc_html__( 'Enable Post Shares', 'vimart-minimal-market' ),
				'section' => 'vimart_minimal_market_post_section',
				'type'    => 'checkbox',
			) );
			$wp_customize->add_setting( 'vimart_minimal_market_post_sidebar_layout', array(
				'default'           => 'left',
				'sanitize_callback' => array( __CLASS__, 'vimart_minimal_market_sanitize_choices' ),
			) );
			$wp_customize->add_control( 'vimart_minimal_market_post_sidebar_layout', array(
				'label'   => esc_html__( 'Post Sidebar Layout', 'vimart-minimal-market' ),
				'section' => 'vimart_minimal_market_post_section',
				'type'    => 'radio',
				'choices' => self::$sidebar,
			) );
			/**
			 * Panel: Shop
			 */
			$wp_customize->add_panel( 'vimart_minimal_market_shop_panel', array(
				'title'    => esc_html__( 'Shop/Product', 'vimart-minimal-market' ),
				'priority' => 42,
			) );
			/**
			 * Section: Shop
			 */
			$wp_customize->add_section( 'vimart_minimal_market_shop_section', array(
				'title'    => esc_html__( 'Shop', 'vimart-minimal-market' ),
				'panel'    => 'vimart_minimal_market_shop_panel',
				'priority' => 42,
			) );
			$wp_customize->add_setting( 'vimart_minimal_market_product_newness', array(
				'default'           => 10,
				'sanitize_callback' => function ( $value ) {
					return absint( $value );
				},
				'validate_callback' => array( __CLASS__, 'vimart_minimal_market_validate_positive_integer' ),
			) );
			$wp_customize->add_control( 'vimart_minimal_market_product_newness', array(
				'label'   => esc_html__( 'Products Newness (Days)', 'vimart-minimal-market' ),
				'section' => 'vimart_minimal_market_shop_section',
				'type'    => 'number',
			) );
			$wp_customize->add_setting( 'vimart_minimal_market_product_per_page', array(
				'default'           => 12,
				'sanitize_callback' => function ( $value ) {
					return absint( $value );
				},
				'validate_callback' => array( __CLASS__, 'vimart_minimal_market_validate_positive_integer' ),
			) );
			$wp_customize->add_control( 'vimart_minimal_market_product_per_page', array(
				'label'   => esc_html__( 'Number Of Products On Shop Page ', 'vimart-minimal-market' ),
				'section' => 'vimart_minimal_market_shop_section',
				'type'    => 'number',
			) );
			$wp_customize->add_setting( 'vimart_minimal_market_enable_shop_fullwidth', array(
				'default'           => false,
				'sanitize_callback' => 'wp_validate_boolean',
			) );
			$wp_customize->add_control( 'vimart_minimal_market_enable_shop_fullwidth', array(
				'label'   => esc_html__( 'Enable Shop Fullwidth', 'vimart-minimal-market' ),
				'section' => 'vimart_minimal_market_shop_section',
				'type'    => 'checkbox',
			) );
			/**
			 * Section: Product
			 */
			$wp_customize->add_section( 'vimart_minimal_market_product_section', array(
				'title'    => esc_html__( 'Product', 'vimart-minimal-market' ),
				'panel'    => 'vimart_minimal_market_shop_panel',
				'priority' => 42,
			) );
			$wp_customize->add_setting( 'vimart_minimal_market_enable_product_shares', array(
				'default'           => false,
				'sanitize_callback' => 'wp_validate_boolean',
			) );
			$wp_customize->add_control( 'vimart_minimal_market_enable_product_shares', array(
				'label'   => esc_html__( 'Enable Product Shares', 'vimart-minimal-market' ),
				'section' => 'vimart_minimal_market_product_section',
				'type'    => 'checkbox',
			) );
			$wp_customize->add_setting( 'vimart_minimal_market_enable_product_fullwidth', array(
				'default'           => false,
				'sanitize_callback' => 'wp_validate_boolean',
			) );
			$wp_customize->add_control( 'vimart_minimal_market_enable_product_fullwidth', array(
				'label'   => esc_html__( 'Enable Product Fullwidth', 'vimart-minimal-market' ),
				'section' => 'vimart_minimal_market_product_section',
				'type'    => 'checkbox',
			) );
			if ( isset( $wp_customize->selective_refresh ) ) {
				$wp_customize->selective_refresh->add_partial( 'custom_logo', array(
					'selector' => 'header .header-logo',
				) );
				$wp_customize->selective_refresh->add_partial( 'vimart_minimal_market_header_promote', array(
					'selector' => 'header .header-promote',
				) );
				$wp_customize->selective_refresh->add_partial( 'vimart_minimal_market_enable_header_social', array(
					'selector' => 'header .social-link',
				) );
				$wp_customize->selective_refresh->add_partial( 'vimart_minimal_market_header_contact_title', array(
					'selector' => 'header .header-about-inner:first-child .header-about-title',
				) );
				$wp_customize->selective_refresh->add_partial( 'vimart_minimal_market_footer_logo', array(
					'selector' => 'footer .footer-logo',
				) );
				$wp_customize->selective_refresh->add_partial( 'vimart_minimal_market_footer_slogan', array(
					'selector' => 'footer .footer-slogan',
				) );
				$wp_customize->selective_refresh->add_partial( 'vimart_minimal_market_enable_footer_social', array(
					'selector' => 'footer .social-link',
				) );
				$wp_customize->selective_refresh->add_partial( 'vimart_minimal_market_footer_copyright', array(
					'selector' => 'footer .footer-copyright',
				) );
				$wp_customize->selective_refresh->add_partial( 'vimart_minimal_market_footer_payment', array(
					'selector' => 'footer .footer-payment',
				) );
				$wp_customize->selective_refresh->add_partial( 'vimart_minimal_market_enable_product_shares', array(
					'selector' => '.product-share-button',
				) );
				$wp_customize->selective_refresh->add_partial( 'vimart_minimal_market_enable_post_shares', array(
					'selector' => '.post-footer .vimart-minimal-market-share-button',
				) );
			}
		}
	}
}
