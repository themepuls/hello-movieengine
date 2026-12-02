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

	/**
	 * Default sections for Single Movie Builder mode.
	 *
	 * @return array
	 */
	public static function get_default_single_movie_sections() {
		return array(
			array(
				'id'             => 'single_related',
				'type'           => 'single_related',
				'enabled'        => 1,
				'title'          => esc_html__( 'Related Movies', 'hello-movieengine' ),
				'count'          => 6,
				'columns'        => 6,
				'columns_laptop' => 5,
				'columns_tablet' => 4,
				'columns_mobile' => 3,
				'slider'         => 1,
			),
			array(
				'id'             => 'single_cast',
				'type'           => 'single_cast',
				'enabled'        => 1,
				'title'          => esc_html__( 'Top Cast', 'hello-movieengine' ),
				'count'          => 16,
				'columns'        => 8,
				'columns_laptop' => 6,
				'columns_tablet' => 6,
				'columns_mobile' => 4,
				'slider'         => 1,
			),
			array(
				'id'             => 'single_trending',
				'type'           => 'single_trending',
				'enabled'        => 1,
				'title'          => esc_html__( 'Trending Movies', 'hello-movieengine' ),
				'count'          => 12,
				'columns'        => 6,
				'columns_laptop' => 5,
				'columns_tablet' => 4,
				'columns_mobile' => 3,
				'slider'         => 1,
			),
			array(
				'id'             => 'single_new_releases',
				'type'           => 'single_new_releases',
				'enabled'        => 1,
				'title'          => esc_html__( 'New Releases', 'hello-movieengine' ),
				'count'          => 12,
				'columns'        => 6,
				'columns_laptop' => 5,
				'columns_tablet' => 4,
				'columns_mobile' => 3,
				'slider'         => 1,
			),
			array(
				'id'             => 'single_upcoming',
				'type'           => 'single_upcoming',
				'enabled'        => 1,
				'title'          => esc_html__( 'Upcoming Movies', 'hello-movieengine' ),
				'count'          => 12,
				'columns'        => 6,
				'columns_laptop' => 5,
				'columns_tablet' => 4,
				'columns_mobile' => 3,
				'slider'         => 1,
			),
			array(
				'id'      => 'single_reviews',
				'type'    => 'single_reviews',
				'enabled' => 1,
				'title'   => esc_html__( 'Reviews & Comments', 'hello-movieengine' ),
			),
		);
	}

	/**
	 * Default sections for Single TV Series Builder mode.
	 *
	 * @return array
	 */
	public static function get_default_single_series_sections() {
		return array(
			array(
				'id'                      => 'single_episodes',
				'type'                    => 'single_episodes',
				'enabled'                 => 1,
				'title'                   => esc_html__( 'Episodes & Seasons', 'hello-movieengine' ),
				'episodes_layout'         => 'list',
				'episodes_order'          => 'asc',
				'episodes_count'          => 20,
				'episodes_columns'        => 4,
				'episodes_columns_laptop' => 4,
				'episodes_columns_tablet' => 3,
				'episodes_columns_mobile' => 1,
			),
			array(
				'id'             => 'single_cast',
				'type'           => 'single_cast',
				'enabled'        => 1,
				'title'          => esc_html__( 'Top Cast', 'hello-movieengine' ),
				'count'          => 16,
				'columns'        => 8,
				'columns_laptop' => 6,
				'columns_tablet' => 6,
				'columns_mobile' => 4,
				'slider'         => 1,
			),
			array(
				'id'             => 'single_related',
				'type'           => 'single_related',
				'enabled'        => 1,
				'title'          => esc_html__( 'Related TV Series', 'hello-movieengine' ),
				'count'          => 6,
				'columns'        => 6,
				'columns_laptop' => 5,
				'columns_tablet' => 4,
				'columns_mobile' => 3,
				'slider'         => 1,
			),
			array(
				'id'             => 'single_trending',
				'type'           => 'single_trending',
				'enabled'        => 1,
				'title'          => esc_html__( 'Trending TV Series', 'hello-movieengine' ),
				'count'          => 12,
				'columns'        => 6,
				'columns_laptop' => 5,
				'columns_tablet' => 4,
				'columns_mobile' => 3,
				'slider'         => 1,
			),
			array(
				'id'             => 'single_new_releases',
				'type'           => 'single_new_releases',
				'enabled'        => 1,
				'title'          => esc_html__( 'New Releases', 'hello-movieengine' ),
				'count'          => 12,
				'columns'        => 6,
				'columns_laptop' => 5,
				'columns_tablet' => 4,
				'columns_mobile' => 3,
				'slider'         => 1,
			),
			array(
				'id'             => 'single_upcoming',
				'type'           => 'single_upcoming',
				'enabled'        => 1,
				'title'          => esc_html__( 'Upcoming Series', 'hello-movieengine' ),
				'count'          => 12,
				'columns'        => 6,
				'columns_laptop' => 5,
				'columns_tablet' => 4,
				'columns_mobile' => 3,
				'slider'         => 1,
			),
			array(
				'id'      => 'single_reviews',
				'type'    => 'single_reviews',
				'enabled' => 1,
				'title'   => esc_html__( 'Reviews & Comments', 'hello-movieengine' ),
			),
		);
	}

	/**
	 * Default sections for Single Episode Builder mode.
	 *
	 * @return array
	 */
	public static function get_default_single_episode_sections() {
		return array(
			array(
				'id'                      => 'single_episodes',
				'type'                    => 'single_episodes',
				'enabled'                 => 1,
				'title'                   => esc_html__( 'Episodes & Seasons', 'hello-movieengine' ),
				'episodes_layout'         => 'list',
				'episodes_order'          => 'asc',
				'episodes_count'          => 20,
				'episodes_columns'        => 4,
				'episodes_columns_laptop' => 4,
				'episodes_columns_tablet' => 3,
				'episodes_columns_mobile' => 1,
			),
			array(
				'id'             => 'single_trending',
				'type'           => 'single_trending',
				'enabled'        => 1,
				'title'          => esc_html__( 'Trending', 'hello-movieengine' ),
				'count'          => 12,
				'columns'        => 6,
				'columns_laptop' => 5,
				'columns_tablet' => 4,
				'columns_mobile' => 3,
				'slider'         => 1,
			),
			array(
				'id'             => 'single_related',
				'type'           => 'single_related',
				'enabled'        => 1,
				'title'          => esc_html__( 'Related', 'hello-movieengine' ),
				'count'          => 6,
				'columns'        => 6,
				'columns_laptop' => 5,
				'columns_tablet' => 4,
				'columns_mobile' => 3,
				'slider'         => 1,
			),
			array(
				'id'      => 'single_reviews',
				'type'    => 'single_reviews',
				'enabled' => 1,
				'title'   => esc_html__( 'Reviews & Comments', 'hello-movieengine' ),
			),
		);
	}

	/**
	 * Render a native single movie / series section with optional builder row overrides.
	 *
	 * @param array    $sec      Builder row data.
	 * @param string   $prefix   Design option prefix ('movie_' or 'series_').
	 * @param string   $key      Section key ('cast', 'related', 'trending', 'new_releases', 'upcoming', 'episodes').
	 * @param callable $callback TemplateHooks render callback.
	 */
	private static function render_native_single_section_with_overrides( array $sec, $prefix, $key, $callback ) {
		$filter = static function ( $settings ) use ( $sec, $prefix, $key ) {
			if ( ! is_array( $settings ) ) {
				$settings = array();
			}
			if ( 'episodes' === $key ) {
				$settings['series_show_seasons'] = 1;
				if ( ! empty( $sec['episodes_layout'] ) && in_array( $sec['episodes_layout'], array( 'list', 'grid' ), true ) ) {
					$settings['series_seasons_layout'] = $sec['episodes_layout'];
				}
				if ( ! empty( $sec['episodes_order'] ) && in_array( $sec['episodes_order'], array( 'asc', 'desc' ), true ) ) {
					$settings['series_episodes_order'] = $sec['episodes_order'];
				}
				if ( ! empty( $sec['episodes_count'] ) ) {
					$settings['series_episodes_count'] = absint( $sec['episodes_count'] );
				}
				if ( ! empty( $sec['episodes_columns'] ) ) {
					$settings['series_episodes_columns'] = absint( $sec['episodes_columns'] );
				}
				if ( isset( $sec['episodes_columns_laptop'] ) && (int) $sec['episodes_columns_laptop'] > 0 ) {
					$settings['series_episodes_columns_laptop'] = absint( $sec['episodes_columns_laptop'] );
				}
				if ( isset( $sec['episodes_columns_tablet'] ) && (int) $sec['episodes_columns_tablet'] > 0 ) {
					$settings['series_episodes_columns_tablet'] = absint( $sec['episodes_columns_tablet'] );
				}
				if ( isset( $sec['episodes_columns_mobile'] ) && (int) $sec['episodes_columns_mobile'] > 0 ) {
					$settings['series_episodes_columns_mobile'] = absint( $sec['episodes_columns_mobile'] );
				}
				return $settings;
			}
			$settings[ $prefix . 'show_' . $key ] = 1;
			if ( ! empty( $sec['title'] ) ) {
				$settings[ $prefix . $key . '_title' ] = sanitize_text_field( (string) $sec['title'] );
			}
			if ( ! empty( $sec['count'] ) ) {
				$settings[ $prefix . $key . '_count' ] = absint( $sec['count'] );
			}
			if ( ! empty( $sec['columns'] ) ) {
				$settings[ $prefix . $key . '_columns' ] = absint( $sec['columns'] );
			}
			if ( isset( $sec['columns_laptop'] ) && (int) $sec['columns_laptop'] > 0 ) {
				$settings[ $prefix . $key . '_columns_laptop' ] = absint( $sec['columns_laptop'] );
			}
			if ( isset( $sec['columns_tablet'] ) && (int) $sec['columns_tablet'] > 0 ) {
				$settings[ $prefix . $key . '_columns_tablet' ] = absint( $sec['columns_tablet'] );
			}
			if ( isset( $sec['columns_mobile'] ) && (int) $sec['columns_mobile'] > 0 ) {
				$settings[ $prefix . $key . '_columns_mobile' ] = absint( $sec['columns_mobile'] );
			}
			if ( isset( $sec['slider'] ) ) {
				$settings[ $prefix . $key . '_slider' ] = ! empty( $sec['slider'] ) ? 1 : 0;
			}
			return $settings;
		};

		add_filter( 'option_movie_engine_design_settings', $filter, 99 );
		call_user_func( $callback );
		remove_filter( 'option_movie_engine_design_settings', $filter, 99 );
	}

	/**
	 * Render builder sections for Single Movie, Single TV Series, or Single Episode.
	 *
	 * @param array  $sections Decoded section rows.
	 * @param string $context  'movie', 'series', or 'episode'.
	 */
	public static function render_single_builder_sections( array $sections, $context = 'movie' ) {
		$is_series  = ( 'series' === $context );
		$is_episode = ( 'episode' === $context );

		foreach ( $sections as $sec ) {
			if ( isset( $sec['enabled'] ) && ! $sec['enabled'] ) {
				continue;
			}

			$sec_type   = $sec['type'] ?? 'library';
			$sec_title  = trim( $sec['title'] ?? '' );
			$title_attr = ! empty( $sec_title ) ? sprintf( ' title="%s"', esc_attr( $sec_title ) ) : '';

			$prefix = $is_episode ? 'episode_' : ( $is_series ? 'series_' : 'movie_' );

			switch ( $sec_type ) {
				case 'single_episodes':
					if ( ( $is_series || $is_episode ) && class_exists( '\MovieEngine\Frontend\TemplateHooks' ) ) {
						self::render_native_single_section_with_overrides( $sec, $prefix, 'episodes', array( '\MovieEngine\Frontend\TemplateHooks', 'render_episodes_section' ) );
					}
					break;

				case 'single_cast':
					if ( class_exists( '\MovieEngine\Frontend\TemplateHooks' ) ) {
						$cb = ( $is_series || $is_episode ) ? array( '\MovieEngine\Frontend\TemplateHooks', 'render_series_cast_section' ) : array( '\MovieEngine\Frontend\TemplateHooks', 'render_cast_section' );
						self::render_native_single_section_with_overrides( $sec, $prefix, 'cast', $cb );
					}
					break;

				case 'single_related':
					if ( class_exists( '\MovieEngine\Frontend\TemplateHooks' ) ) {
						if ( $is_episode ) {
							$cb = array( '\MovieEngine\Frontend\TemplateHooks', 'render_episode_related_section' );
						} elseif ( $is_series ) {
							$cb = array( '\MovieEngine\Frontend\TemplateHooks', 'render_series_related_section' );
						} else {
							$cb = array( '\MovieEngine\Frontend\TemplateHooks', 'render_related_section' );
						}
						self::render_native_single_section_with_overrides( $sec, $prefix, 'related', $cb );
					}
					break;

				case 'single_trending':
					if ( class_exists( '\MovieEngine\Frontend\TemplateHooks' ) ) {
						if ( $is_episode ) {
							$cb = array( '\MovieEngine\Frontend\TemplateHooks', 'render_episode_trending_section' );
						} elseif ( $is_series ) {
							$cb = array( '\MovieEngine\Frontend\TemplateHooks', 'render_series_trending_section' );
						} else {
							$cb = array( '\MovieEngine\Frontend\TemplateHooks', 'render_trending_section' );
						}
						self::render_native_single_section_with_overrides( $sec, $prefix, 'trending', $cb );
					}
					break;

				case 'single_new_releases':
					if ( class_exists( '\MovieEngine\Frontend\TemplateHooks' ) ) {
						$cb = $is_series ? array( '\MovieEngine\Frontend\TemplateHooks', 'render_series_new_releases_section' ) : array( '\MovieEngine\Frontend\TemplateHooks', 'render_new_releases_section' );
						self::render_native_single_section_with_overrides( $sec, $prefix, 'new_releases', $cb );
					}
					break;

				case 'single_upcoming':
					if ( class_exists( '\MovieEngine\Frontend\TemplateHooks' ) ) {
						$cb = $is_series ? array( '\MovieEngine\Frontend\TemplateHooks', 'render_series_upcoming_section' ) : array( '\MovieEngine\Frontend\TemplateHooks', 'render_upcoming_section' );
						self::render_native_single_section_with_overrides( $sec, $prefix, 'upcoming', $cb );
					}
					break;

				case 'single_reviews':
					if ( class_exists( '\MovieEngine\Frontend\TemplateHooks' ) ) {
						\MovieEngine\Frontend\TemplateHooks::render_reviews_section();
					}
					break;

				case 'hero':
					$hero_style     = $sec['hero_style'] ?? 'style1';
					$hero_query     = self::hero_query_shortcode_parts( $sec );
					$hero_type      = $hero_query['type'];
					$hero_height    = $sec['hero_height'] ?? '70vh';
					$hero_content_width = 'box';
					if ( ! empty( $sec['hero_content_width'] ) && 'full' === $sec['hero_content_width'] ) {
						$hero_content_width = 'full';
					} elseif ( ! empty( $sec['hero_width'] ) && 'full' === $sec['hero_width'] ) {
						$hero_content_width = 'full';
					}
					$hero_content_max = absint( $sec['hero_content_max_width'] ?? 0 );
					if ( ! $hero_content_max && ! empty( $sec['hero_box_width'] ) ) {
						$hero_content_max = absint( $sec['hero_box_width'] );
					}
					$hero_fullwidth = ( 'full' === $hero_content_width ) ? 'true' : 'false';
					$hero_limit     = absint( $sec['hero_limit'] ?? 5 );
					$hero_post_type = $sec['hero_post_type'] ?? 'movie_engine_movie,movie_engine_series';
					$hero_ids       = trim( $sec['hero_ids'] ?? '' );
					$hero_genre     = trim( $sec['hero_genre'] ?? '' );
					$hero_year      = trim( $sec['hero_year'] ?? '' );
					$hero_speed     = absint( $sec['hero_speed'] ?? 5000 );
					$autoplay       = ! empty( $sec['autoplay'] ) ? 'true' : 'false';
					$hero_loop      = ! isset( $sec['hero_loop'] ) || ! empty( $sec['hero_loop'] ) ? 'true' : 'false';
					$hero_pause     = ! isset( $sec['hero_pause'] ) || ! empty( $sec['hero_pause'] ) ? 'true' : 'false';
					$hero_nav       = ! isset( $sec['hero_nav'] ) || ! empty( $sec['hero_nav'] ) ? 'true' : 'false';
					$hero_dots      = ! isset( $sec['hero_dots'] ) || ! empty( $sec['hero_dots'] ) ? 'true' : 'false';
					$show_trailer   = ! isset( $sec['show_trailer'] ) || ! empty( $sec['show_trailer'] ) ? 'true' : 'false';
					$show_watchlist = ! isset( $sec['show_watchlist'] ) || ! empty( $sec['show_watchlist'] ) ? 'true' : 'false';
					$show_imdb      = ! isset( $sec['show_imdb'] ) || ! empty( $sec['show_imdb'] ) ? 'true' : 'false';
					$show_desc      = ! isset( $sec['show_desc'] ) || ! empty( $sec['show_desc'] ) ? 'true' : 'false';

					$hero_extra = '';
					if ( ! empty( $hero_ids ) ) {
						$hero_extra .= sprintf( ' ids="%s"', esc_attr( $hero_ids ) );
					}
					if ( empty( $hero_query['extra'] ) ) {
						if ( ! empty( $hero_genre ) ) {
							$hero_extra .= sprintf( ' genre="%s"', esc_attr( $hero_genre ) );
						}
						if ( ! empty( $hero_year ) ) {
							$hero_extra .= sprintf( ' year="%s"', esc_attr( $hero_year ) );
						}
					}
					$hero_extra .= $hero_query['extra'];

					$scope_style = '';
					if ( 'box' === $hero_content_width && $hero_content_max > 0 ) {
						$scope_style = ' style="' . esc_attr( '--hello-me-hero-content-max:' . $hero_content_max . 'px' ) . '"';
					}
					echo '<div class="hello-me-hero-content-scope hello-me-hero-content-scope--' . esc_attr( $hero_content_width ) . '"' . $scope_style . '>';
					echo do_shortcode( sprintf(
						'[movie_engine_hero type="%s" style="%s" height="%s" limit="%d" post_type="%s" fullwidth="%s" autoplay="%s" autoplay_speed="%d" loop="%s" pause_on_hover="%s" show_nav="%s" show_dots="%s" show_imdb_badge="%s" show_description="%s" show_trailer="%s" show_watchlist="%s"%s]',
						esc_attr( $hero_type ),
						esc_attr( $hero_style ),
						esc_attr( $hero_height ),
						$hero_limit,
						esc_attr( $hero_post_type ),
						esc_attr( $hero_fullwidth ),
						esc_attr( $autoplay ),
						$hero_speed,
						esc_attr( $hero_loop ),
						esc_attr( $hero_pause ),
						esc_attr( $hero_nav ),
						esc_attr( $hero_dots ),
						esc_attr( $show_imdb ),
						esc_attr( $show_desc ),
						esc_attr( $show_trailer ),
						esc_attr( $show_watchlist ),
						$hero_extra
					) );
					echo '</div>';
					break;

				case 'studios':
					$studio_layout    = $sec['studio_layout'] ?? 'grid';
					$studio_columns   = absint( $sec['studio_columns'] ?? 6 );
					$studio_limit     = absint( $sec['studio_limit'] ?? 12 );
					$studio_only_logo = ! empty( $sec['studio_only_logo'] ) ? 'true' : 'false';
					$studio_extra     = self::builder_responsive_columns_shortcode_attrs( $sec )
						. self::builder_gap_shortcode_attr( $sec )
						. self::builder_view_all_shortcode_attrs( $sec, false )
						. self::builder_taxonomy_pick_shortcode_attrs( $sec )
						. self::builder_logo_ratio_shortcode_attrs( $sec );
					if ( 'slider' === $studio_layout ) {
						$studio_extra .= self::builder_slider_shortcode_attrs( $sec );
					}
					echo do_shortcode( sprintf(
						'[movie_engine_studios layout="%s" columns="%d" limit="%d" show_title="false" only_logo="%s"%s%s]',
						esc_attr( $studio_layout ),
						$studio_columns,
						$studio_limit,
						esc_attr( $studio_only_logo ),
						$studio_extra,
						$title_attr
					) );
					break;

				case 'top10':
					$count        = absint( $sec['count'] ?? 10 );
					$columns      = absint( $sec['columns'] ?? 6 );
					$slider       = ! empty( $sec['slider'] ) ? 'slider' : 'grid';
					$post_type    = $sec['post_type'] ?? 'movie_engine_movie';
					$autoplay     = ! empty( $sec['slider_autoplay'] ) ? 'true' : 'false';
					$slider_speed = absint( $sec['slider_speed'] ?? 3000 );
					$slider_loop  = ! empty( $sec['slider_loop'] ) ? 'true' : 'false';
					$slider_pause = ! isset( $sec['slider_pause'] ) || ! empty( $sec['slider_pause'] ) ? 'true' : 'false';
					$slider_dots  = ! empty( $sec['slider_dots'] ) ? 'true' : 'false';
					$top10_query  = self::library_query_shortcode_parts( $sec );
					$top10_extra  = '';
					if ( ! empty( $sec['ids'] ) ) {
						$top10_extra .= sprintf( ' ids="%s"', esc_attr( trim( $sec['ids'] ) ) );
					}
					$top10_extra .= self::builder_responsive_columns_shortcode_attrs( $sec )
						. self::builder_gap_shortcode_attr( $sec )
						. self::builder_view_all_shortcode_attrs( $sec );
					echo do_shortcode( sprintf(
						'[movie_engine_top10 type="%s" limit="%d" columns="%d" layout="%s" post_type="%s" autoplay="%s" autoplay_speed="%d" loop="%s" pause_on_hover="%s" show_dots="%s"%s%s%s]',
						esc_attr( $top10_query['type'] ),
						$count,
						$columns,
						esc_attr( $slider ),
						esc_attr( $post_type ),
						esc_attr( $autoplay ),
						$slider_speed,
						esc_attr( $slider_loop ),
						esc_attr( $slider_pause ),
						esc_attr( $slider_dots ),
						$top10_extra,
						$top10_query['tmdb_attr'],
						$title_attr
					) );
					break;

				case 'library':
					$lib_query    = self::library_query_shortcode_parts( $sec );
					$query_type   = $lib_query['type'];
					$post_type    = $sec['post_type'] ?? 'movie_engine_movie';
					$count        = absint( $sec['count'] ?? 12 );
					$columns      = absint( $sec['columns'] ?? 6 );
					$slider       = ! empty( $sec['slider'] ) ? 'slider' : 'grid';
					$orderby      = $sec['orderby'] ?? 'date';
					$order        = $sec['order'] ?? 'DESC';
					$ids          = trim( $sec['ids'] ?? '' );
					$genre        = trim( $sec['genre'] ?? '' );
					$year         = trim( $sec['year'] ?? '' );
					$language     = trim( $sec['language'] ?? '' );
					$country      = trim( $sec['country'] ?? '' );
					$me_access    = trim( $sec['me_access'] ?? 'both' );
					$lib_shared   = self::builder_responsive_columns_shortcode_attrs( $sec )
						. self::builder_gap_shortcode_attr( $sec )
						. self::builder_view_all_shortcode_attrs( $sec );
					$autoplay     = ! empty( $sec['slider_autoplay'] ) ? 'true' : 'false';
					$slider_speed = absint( $sec['slider_speed'] ?? 3000 );
					$slider_loop  = ! empty( $sec['slider_loop'] ) ? 'true' : 'false';
					$slider_pause = ! isset( $sec['slider_pause'] ) || ! empty( $sec['slider_pause'] ) ? 'true' : 'false';
					$slider_dots  = ! empty( $sec['slider_dots'] ) ? 'true' : 'false';
					$show_rating  = ! isset( $sec['show_rating'] ) || ! empty( $sec['show_rating'] ) ? 'true' : 'false';
					$show_year    = ! isset( $sec['show_year'] ) || ! empty( $sec['show_year'] ) ? 'true' : 'false';
					$show_quality = ! isset( $sec['show_quality'] ) || ! empty( $sec['show_quality'] ) ? 'true' : 'false';

					$lib_extra = '';
					if ( ! empty( $ids ) ) {
						$lib_extra .= sprintf( ' ids="%s"', esc_attr( $ids ) );
					}
					if ( ! empty( $genre ) ) {
						$lib_extra .= sprintf( ' genre="%s"', esc_attr( $genre ) );
					}
					if ( ! empty( $year ) ) {
						$lib_extra .= sprintf( ' year="%s"', esc_attr( $year ) );
					}
					if ( ! empty( $language ) ) {
						$lib_extra .= sprintf( ' language="%s"', esc_attr( $language ) );
					}
					if ( ! empty( $country ) ) {
						$lib_extra .= sprintf( ' country="%s"', esc_attr( $country ) );
					}
					if ( in_array( $me_access, array( 'free', 'paid' ), true ) ) {
						$lib_extra .= sprintf( ' me_access="%s"', esc_attr( $me_access ) );
					}

					echo do_shortcode( sprintf(
						'[movie_engine_library type="%s" post_type="%s" limit="%d" columns="%d" layout="%s" orderby="%s" order="%s" autoplay="%s" autoplay_speed="%d" loop="%s" pause_on_hover="%s" show_dots="%s" show_rating="%s" show_year="%s" show_quality="%s" pagination="false"%s%s%s%s]',
						esc_attr( $query_type ),
						esc_attr( $post_type ),
						$count,
						$columns,
						esc_attr( $slider ),
						esc_attr( $orderby ),
						esc_attr( $order ),
						esc_attr( $autoplay ),
						$slider_speed,
						esc_attr( $slider_loop ),
						esc_attr( $slider_pause ),
						esc_attr( $slider_dots ),
						esc_attr( $show_rating ),
						esc_attr( $show_year ),
						esc_attr( $show_quality ),
						$lib_shared,
						$lib_extra,
						$lib_query['tmdb_attr'],
						$title_attr
					) );
					break;

				case 'person_list':
					$count             = absint( $sec['count'] ?? 12 );
					$columns           = absint( $sec['columns'] ?? 6 );
					$slider            = ! empty( $sec['slider'] ) ? 'slider' : 'grid';
					$orderby           = $sec['person_orderby'] ?? ( $sec['orderby'] ?? 'title' );
					$department        = trim( $sec['department'] ?? '' );
					$person_autoplay   = ! empty( $sec['person_autoplay'] ) ? 'true' : 'false';
					$person_speed      = absint( $sec['person_speed'] ?? 3000 );
					$person_loop       = ! empty( $sec['person_loop'] ) ? 'true' : 'false';
					$person_pause      = ! isset( $sec['person_pause'] ) || ! empty( $sec['person_pause'] ) ? 'true' : 'false';
					$person_dots       = ! empty( $sec['person_dots'] ) ? 'true' : 'false';
					$person_extra      = self::builder_responsive_columns_shortcode_attrs( $sec ) . self::builder_gap_shortcode_attr( $sec );
					$person_style      = isset( $sec['person_style'] ) && in_array( $sec['person_style'], array( 'overlay', 'stacked' ), true ) ? $sec['person_style'] : 'overlay';
					$person_card_style = ( 'stacked' === $person_style ) ? 'classic' : 'overlay';
					$person_wrap_class = sprintf( 'hello-me-home-person-wrap hello-me-person-style-%s', $person_style );
					$dept_attr         = ! empty( $department ) ? sprintf( ' department="%s"', esc_attr( $department ) ) : '';
					echo do_shortcode( sprintf(
						'[movie_engine_person_list limit="%d" columns="%d" layout="%s" orderby="%s" style="%s" ratio="portrait" autoplay="%s" autoplay_speed="%d" loop="%s" pause_on_hover="%s" show_dots="%s" custom_class="%s"%s%s%s]',
						$count,
						$columns,
						esc_attr( $slider ),
						esc_attr( $orderby ),
						esc_attr( $person_card_style ),
						esc_attr( $person_autoplay ),
						$person_speed,
						esc_attr( $person_loop ),
						esc_attr( $person_pause ),
						esc_attr( $person_dots ),
						esc_attr( $person_wrap_class ),
						$dept_attr,
						$person_extra,
						$title_attr
					) );
					break;

				case 'genres':
					$genre_layout  = $sec['genre_layout'] ?? 'pills';
					$genre_limit   = absint( $sec['genre_limit'] ?? 12 );
					$genre_columns = absint( $sec['genre_columns'] ?? 6 );
					$genre_count   = ! isset( $sec['genre_count'] ) || ! empty( $sec['genre_count'] ) ? 'true' : 'false';
					$genre_extra   = self::builder_responsive_columns_shortcode_attrs( $sec )
						. self::builder_gap_shortcode_attr( $sec )
						. self::builder_view_all_shortcode_attrs( $sec, false )
						. self::builder_taxonomy_pick_shortcode_attrs( $sec );
					if ( 'slider' === $genre_layout ) {
						$genre_extra .= self::builder_slider_shortcode_attrs( $sec );
					}
					echo do_shortcode( sprintf(
						'[movie_engine_genres layout="%s" limit="%d" columns="%d" show_count="%s"%s%s]',
						esc_attr( $genre_layout ),
						$genre_limit,
						$genre_columns,
						esc_attr( $genre_count ),
						$genre_extra,
						$title_attr
					) );
					break;

				case 'history':
					$hist_count   = absint( $sec['history_count'] ?? 6 );
					$hist_columns = absint( $sec['history_columns'] ?? 4 );
					$hist_layout  = ! empty( $sec['slider'] ) ? 'slider' : 'grid';
					$hist_extra   = self::builder_responsive_columns_shortcode_attrs( $sec )
						. self::builder_gap_shortcode_attr( $sec )
						. self::builder_view_all_shortcode_attrs( $sec, true );
					if ( 'slider' === $hist_layout ) {
						$hist_extra .= self::builder_slider_shortcode_attrs( $sec );
					}
					if ( ! empty( $sec['history_view_all'] ) ) {
						$hist_extra .= sprintf( ' view_all_link="%s"', esc_url( $sec['history_view_all'] ) );
					}
					echo '<div class="movie-engine-library-container hello-me-home-history-feed-row"><div class="movie-engine-library-content">';
					echo do_shortcode( sprintf(
						'[movie_engine_history limit="%d" columns="%d" layout="%s"%s%s]',
						$hist_count,
						$hist_columns,
						esc_attr( $hist_layout ),
						$hist_extra,
						$title_attr
					) );
					echo '</div></div>';
					break;

				case 'years':
					$year_layout  = $sec['year_layout'] ?? 'pills';
					$year_limit   = absint( $sec['year_limit'] ?? 10 );
					$year_columns = absint( $sec['year_columns'] ?? 6 );
					$year_extra   = self::builder_responsive_columns_shortcode_attrs( $sec )
						. self::builder_gap_shortcode_attr( $sec )
						. self::builder_view_all_shortcode_attrs( $sec, false )
						. self::builder_taxonomy_pick_shortcode_attrs( $sec );
					if ( 'slider' === $year_layout ) {
						$year_extra .= self::builder_slider_shortcode_attrs( $sec );
					}
					echo do_shortcode( sprintf(
						'[movie_engine_years layout="%s" limit="%d" columns="%d"%s%s]',
						esc_attr( $year_layout ),
						$year_limit,
						$year_columns,
						$year_extra,
						$title_attr
					) );
					break;

				case 'shortcode':
					$shortcode = $sec['shortcode'] ?? '';
					if ( ! empty( $shortcode ) ) {
						if ( ! empty( $sec_title ) && ! preg_match( '/\btitle\s*=/i', $shortcode ) ) {
							$shortcode = preg_replace( '/^\[(\s*movie_engine_[\w]+)/', '[${1} title="' . esc_attr( $sec_title ) . '"', $shortcode, 1 );
						}
						echo do_shortcode( $shortcode );
					}
					break;
			}
		}
	}
}
