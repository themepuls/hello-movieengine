<?php
/**
 * Single Episode Customizer Section.
 *
 * Manages Single Episode layout, player meta toggles, and Below-Player Section Builder.
 *
 * @package Hello_Movie Engine
 * @since 1.2.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Hello_Movie_Engine_Episode_Section {

	/**
	 * Active callback: plugin must be active.
	 *
	 * @return bool
	 */
	public static function is_active() {
		return function_exists( 'hello_movieengine_is_movie_engine_active' ) && hello_movieengine_is_movie_engine_active();
	}

	/**
	 * Register the section, settings, and controls.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer instance.
	 */
	public static function register( $wp_customize ) {
		$section_id = 'hello_movieengine_episode_section';

		$wp_customize->add_section( $section_id, array(
			'title'           => esc_html__( 'Single Episode', 'hello-movieengine' ),
			'description'     => esc_html__( 'Configure single episode layout, player metadata, and below-player sections.', 'hello-movieengine' ),
			'priority'        => 26,
			'active_callback' => array( __CLASS__, 'is_active' ),
		) );

		/* Section Tabs: [ GENERAL ] [ DESIGN ] */
		$wp_customize->add_setting( 'hello_movieengine_episode_tabs', array(
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( new Hello_Movie_Engine_Customize_Section_Tabs_Control( $wp_customize, 'hello_movieengine_episode_tabs', array(
			'section'  => $section_id,
			'priority' => 1,
		) ) );

		// Single Episode Layout
		$wp_customize->add_setting( 'movie_engine_design_settings[episode_single_layout]', array(
			'type'              => 'option',
			'default'           => 'sidebar',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'refresh',
		) );
		$wp_customize->add_control( new Hello_Movie_Engine_Customize_Button_Group_Control( $wp_customize, 'movie_engine_design_settings[episode_single_layout]', array(
			'label'    => esc_html__( 'Single Episode Page Layout', 'hello-movieengine' ),
			'section'  => $section_id,
			'priority' => 10,
			'choices'  => array(
				'sidebar'   => esc_html__( 'Player with Sidebar', 'hello-movieengine' ),
				'fullwidth' => esc_html__( 'Fullwidth Cinema', 'hello-movieengine' ),
			),
		) ) );

		// Sections Content Mode (Default vs Drag & Drop Builder)
		$wp_customize->add_setting( 'hello_movieengine_episode_content_mode', array(
			'default'           => 'default',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'refresh',
		) );
		$wp_customize->add_control( new Hello_Movie_Engine_Customize_Button_Group_Control( $wp_customize, 'hello_movieengine_episode_content_mode', array(
			'label'       => esc_html__( 'Below-Player Sections Mode', 'hello-movieengine' ),
			'description' => esc_html__( 'Default preserves plugin sections. Section Builder lets you drag, reorder, and add any carousel/shortcode.', 'hello-movieengine' ),
			'section'     => $section_id,
			'priority'    => 12,
			'choices'     => array(
				'default' => esc_html__( 'Default', 'hello-movieengine' ),
				'builder' => esc_html__( 'Section Builder', 'hello-movieengine' ),
			),
		) ) );

		$wp_customize->add_setting( 'hello_movieengine_episode_sections', array(
			'default'           => wp_json_encode( Hello_Movie_Engine_Section_Builder_Helpers::get_default_single_episode_sections() ),
			'sanitize_callback' => 'hello_movieengine_sanitize_sections_json',
			'transport'         => 'refresh',
		) );
		$wp_customize->add_control( new Hello_Movie_Engine_Customize_Section_Builder_Control( $wp_customize, 'hello_movieengine_episode_sections', array(
			'label'           => esc_html__( 'Single Episode Section Manager', 'hello-movieengine' ),
			'description'     => esc_html__( 'Used when Sections Mode is set to Section Builder.', 'hello-movieengine' ),
			'section'         => $section_id,
			'priority'        => 14,
			'builder_context' => 'single_episode',
		) ) );

		$wp_customize->add_setting( 'movie_engine_design_settings[episode_show_views]', array(
			'type'              => 'option',
			'default'           => 1,
			'sanitize_callback' => 'absint',
			'transport'         => 'refresh',
		) );
		$wp_customize->add_control( new Hello_Movie_Engine_Customize_Toggle_Control( $wp_customize, 'movie_engine_design_settings[episode_show_views]', array(
			'label'    => esc_html__( 'Show Episode Views Count', 'hello-movieengine' ),
			'section'  => $section_id,
			'priority' => 20,
		) ) );

		$wp_customize->add_setting( 'movie_engine_design_settings[episode_show_comments]', array(
			'type'              => 'option',
			'default'           => 1,
			'sanitize_callback' => 'absint',
			'transport'         => 'refresh',
		) );
		$wp_customize->add_control( new Hello_Movie_Engine_Customize_Toggle_Control( $wp_customize, 'movie_engine_design_settings[episode_show_comments]', array(
			'label'    => esc_html__( 'Show Episode Comments', 'hello-movieengine' ),
			'section'  => $section_id,
			'priority' => 22,
		) ) );
	}
}
