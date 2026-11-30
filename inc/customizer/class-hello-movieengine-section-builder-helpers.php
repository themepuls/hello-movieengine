<?php
/**
 * Shared Homepage Section Builder Helpers.
 *
 * Provides front-end-safe default section definitions and shortcode attribute
 * builders without requiring WP_Customize_Control.
 *
 * @package Hello_Movie Engine
 * @since 1.2.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Hello_Movie_Engine_Section_Builder_Helpers {

	/**
	 * Allowed TMDb list keys for library / hero builder rows.
	 *
	 * @return string[]
	 */
	public static function get_tmdb_type_options() {
		return array( 'day', 'week', 'now_playing', 'popular', 'top_rated', 'upcoming' );
	}

	/**
	 * Map saved section row to movie_engine_library type + tmdb_type shortcode fragment.
	 *
	 * @param array $section Saved JSON section.
	 * @return array{type: string, tmdb_attr: string}
	 */
	public static function library_query_shortcode_parts( $section ) {
		$section    = is_array( $section ) ? $section : array();
		$ids        = trim( $section['ids'] ?? '' );
		$query_type = $section['query_type'] ?? 'trending';
		if ( 'all' === $query_type ) {
			$query_type = '';
		}

		if ( '' !== $ids ) {
			return array(
				'type'      => $query_type,
				'tmdb_attr' => '',
			);
		}

		$source = isset( $section['query_source'] ) ? (string) $section['query_source'] : 'site';
		if ( 'tmdb' !== $source ) {
			return array(
				'type'      => $query_type,
				'tmdb_attr' => '',
			);
		}

		$tmdb_type = isset( $section['tmdb_type'] ) ? sanitize_key( $section['tmdb_type'] ) : '';
		if ( 'all' === $tmdb_type ) {
			return array(
				'type'      => '',
				'tmdb_attr' => '',
			);
		}
		if ( ! in_array( $tmdb_type, self::get_tmdb_type_options(), true ) ) {
			$tmdb_type = 'day';
		}

		return array(
			'type'      => '',
			'tmdb_attr' => sprintf( ' tmdb_type="%s"', esc_attr( $tmdb_type ) ),
		);
	}

	/**
	 * Hero row query: site preset type or TMDb list.
	 *
	 * @param array $section Saved JSON section.
	 * @return array{type: string, extra: string}
	 */
	public static function hero_query_shortcode_parts( $section ) {
		$section   = is_array( $section ) ? $section : array();
		$ids       = trim( $section['hero_ids'] ?? '' );
		$hero_type = $section['hero_type'] ?? 'trending';
		if ( 'all' === $hero_type ) {
			$hero_type = '';
		}

		if ( '' !== $ids ) {
			return array(
				'type'  => $hero_type,
				'extra' => '',
			);
		}

		$source = isset( $section['hero_query_source'] ) ? (string) $section['hero_query_source'] : 'site';
		if ( 'tmdb' !== $source ) {
			return array(
				'type'  => $hero_type,
				'extra' => '',
			);
		}

		$tmdb_type = isset( $section['hero_tmdb_type'] ) ? sanitize_key( $section['hero_tmdb_type'] ) : '';
		if ( 'all' === $tmdb_type ) {
			return array(
				'type'  => '',
				'extra' => '',
			);
		}
		if ( ! in_array( $tmdb_type, self::get_tmdb_type_options(), true ) ) {
			$tmdb_type = 'day';
		}

		return array(
			'type'  => '',
			'extra' => sprintf( ' tmdb_type="%s"', esc_attr( $tmdb_type ) ),
		);
	}

	/**
	 * Default OTT Homepage Sections.
	 *
	 * @return array
	 */
	public static function get_default_sections() {
		return array(
			array(
				'id'             => 'hero_billboard',
				'type'           => 'hero',
				'enabled'        => 1,
				'title'          => esc_html__( 'Featured Spotlight', 'hello-movieengine' ),
				'hero_style'     => 'style1',
				'hero_type'      => 'trending',
				'hero_height'    => '70vh',
				'hero_limit'     => 5,
				'autoplay'       => 1,
				'hero_speed'     => 5000,
				'hero_loop'      => 1,
				'hero_nav'       => 1,
				'hero_dots'      => 1,
				'show_imdb'      => 1,
				'show_desc'      => 1,
				'show_trailer'   => 1,
				'show_watchlist' => 1,
			),
			array(
				'id'             => 'studio_chips',
				'type'           => 'studios',
				'enabled'        => 1,
				'title'          => esc_html__( 'Popular Studios', 'hello-movieengine' ),
				'studio_layout'  => 'grid',
				'studio_columns' => 6,
				'studio_limit'   => 12,
			),
			array(
				'id'            => 'trending_movies',
				'type'          => 'library',
				'enabled'       => 1,
				'title'         => esc_html__( 'Trending Movies', 'hello-movieengine' ),
				'query_type'    => 'trending',
				'post_type'     => 'movie_engine_movie',
				'count'         => 12,
				'columns'       => 6,
				'slider'        => 1,
				'show_view_all' => 1,
			),
			array(
				'id'           => 'top10_movies',
				'type'         => 'top10',
				'enabled'      => 1,
				'title'        => esc_html__( 'Top 10 in Movies Today', 'hello-movieengine' ),
				'post_type'    => 'movie_engine_movie',
				'query_source' => 'tmdb',
				'tmdb_type'    => 'day',
				'count'        => 10,
				'slider'       => 1,
			),
			array(
				'id'            => 'popular_series',
				'type'          => 'library',
				'enabled'       => 1,
				'title'         => esc_html__( 'Trending TV Shows', 'hello-movieengine' ),
				'query_type'    => 'trending',
				'post_type'     => 'movie_engine_series',
				'count'         => 12,
				'columns'       => 6,
				'slider'        => 1,
				'show_view_all' => 1,
			),
			array(
				'id'           => 'top10_series',
				'type'         => 'top10',
				'enabled'      => 1,
				'title'        => esc_html__( 'Top 10 in TV Today', 'hello-movieengine' ),
				'post_type'    => 'movie_engine_series',
				'query_source' => 'tmdb',
				'tmdb_type'    => 'day',
				'count'        => 10,
				'slider'       => 1,
			),
			array(
				'id'            => 'new_releases',
				'type'          => 'library',
				'enabled'       => 1,
				'title'         => esc_html__( 'New Releases', 'hello-movieengine' ),
				'query_type'    => 'new_releases',
				'post_type'     => 'movie_engine_movie',
				'count'         => 12,
				'columns'       => 6,
				'slider'        => 1,
				'show_view_all' => 1,
			),
			array(
				'id'            => 'upcoming_movies',
				'type'          => 'library',
				'enabled'       => 1,
				'title'         => esc_html__( 'Coming Soon to Theaters', 'hello-movieengine' ),
				'query_type'    => 'upcoming',
				'post_type'     => 'movie_engine_movie',
				'count'         => 12,
				'columns'       => 6,
				'slider'        => 1,
				'show_view_all' => 1,
			),
		);
	}

	/**
	 * Optional responsive column attrs for Movie Engine shortcodes.
	 *
	 * @param array $sec Section row JSON.
	 * @return string
	 */
	public static function builder_responsive_columns_shortcode_attrs( array $sec ) {
		$out = '';
		foreach ( array( 'columns_laptop', 'columns_tablet', 'columns_mobile' ) as $key ) {
			if ( ! isset( $sec[ $key ] ) || ! is_numeric( $sec[ $key ] ) ) {
				continue;
			}
			$val = absint( $sec[ $key ] );
			if ( $val < 1 ) {
				continue;
			}
			$out .= sprintf( ' %s="%d"', esc_attr( $key ), $val );
		}
		return $out;
	}

	/**
	 * @param array $sec Section row JSON.
	 * @return string
	 */
	public static function builder_gap_shortcode_attr( array $sec ) {
		if ( empty( $sec['gap'] ) ) {
			return '';
		}
		return sprintf( ' gap="%d"', absint( $sec['gap'] ) );
	}

	/**
	 * @param array $sec          Section row JSON.
	 * @param bool  $default_show Default when show_view_all key is absent.
	 * @return string
	 */
	public static function builder_view_all_shortcode_attrs( array $sec, $default_show = true ) {
		$show = ! isset( $sec['show_view_all'] ) ? $default_show : ! empty( $sec['show_view_all'] );
		$out  = sprintf( ' show_view_all="%s"', $show ? 'true' : 'false' );
		if ( ! empty( $sec['view_all_url'] ) ) {
			$out .= sprintf( ' view_all_url="%s"', esc_url( $sec['view_all_url'] ) );
		}
		if ( ! empty( $sec['view_all_text'] ) ) {
			$out .= sprintf( ' view_all_text="%s"', esc_attr( $sec['view_all_text'] ) );
		}
		return $out;
	}

	/**
	 * @param array $sec Section row JSON.
	 * @return string
	 */
	public static function builder_slider_shortcode_attrs( array $sec ) {
		$autoplay = ! empty( $sec['slider_autoplay'] ) ? 'true' : 'false';
		$loop     = ! empty( $sec['slider_loop'] ) ? 'true' : 'false';
		$pause    = ! isset( $sec['slider_pause'] ) || ! empty( $sec['slider_pause'] ) ? 'true' : 'false';
		$dots     = ! empty( $sec['slider_dots'] ) ? 'true' : 'false';
		$speed    = absint( $sec['slider_speed'] ?? 3000 );
		return sprintf(
			' autoplay="%s" autoplay_speed="%d" loop="%s" pause_on_hover="%s" show_dots="%s"',
			esc_attr( $autoplay ),
			$speed,
			esc_attr( $loop ),
			esc_attr( $pause ),
			esc_attr( $dots )
		);
	}

	/**
	 * Taxonomy include/exclude and order.
	 *
	 * @param array $sec Section row JSON.
	 * @return string
	 */
	public static function builder_taxonomy_pick_shortcode_attrs( array $sec ) {
		$out = '';
		if ( ! empty( $sec['term_include'] ) ) {
			$out .= sprintf( ' include="%s"', esc_attr( $sec['term_include'] ) );
		}
		if ( ! empty( $sec['term_exclude'] ) ) {
			$out .= sprintf( ' exclude="%s"', esc_attr( $sec['term_exclude'] ) );
		}
		if ( ! empty( $sec['tax_orderby'] ) ) {
			$out .= sprintf( ' orderby="%s"', esc_attr( sanitize_key( $sec['tax_orderby'] ) ) );
		}
		if ( ! empty( $sec['tax_order'] ) ) {
			$out .= sprintf( ' order="%s"', esc_attr( strtoupper( $sec['tax_order'] ) === 'ASC' ? 'ASC' : 'DESC' ) );
		}
		return $out;
	}

	/**
	 * Studio / taxonomy card logo ratio.
	 *
	 * @param array $sec Section row JSON.
	 * @return string
	 */
	public static function builder_logo_ratio_shortcode_attrs( array $sec ) {
		$ratio = ! empty( $sec['logo_ratio'] ) ? sanitize_key( $sec['logo_ratio'] ) : 'custom';
		$out   = sprintf( ' ratio="%s"', esc_attr( $ratio ) );
		if ( 'custom' === $ratio && ! empty( $sec['logo_custom_ratio'] ) ) {
			$out .= sprintf( ' custom_ratio="%s"', esc_attr( $sec['logo_custom_ratio'] ) );
		}
		return $out;
	}
}
