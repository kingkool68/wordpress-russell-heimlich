<?php
/**
 * Handle everything for Posts
 */
class RH_Posts {

	/**
	 * The post type
	 *
	 * @var string
	 */
	public static $post_type = 'post';

	/**
	 * Get an instance of this class
	 */
	public static function get_instance() {
		static $instance = null;
		if ( null === $instance ) {
			$instance = new static();
			$instance->setup_actions();
			$instance->setup_filters();
		}
		return $instance;
	}

	/**
	 * Hook into WordPress via actions
	 */
	public function setup_actions() {
		add_action( 'rh/the_loop_' . static::$post_type, array( $this, 'action_rh_the_loop' ), 10, 2 );
	}

	/**
	 * Hook into WordPress via filters
	 */
	public function setup_filters() {
		add_filter( 'the_content', array( $this, 'filter_the_content_heading_anchors' ), 20 );
	}

	/**
	 * Ensure headings (h2-h6) in post content have an id and a clickable anchor link
	 *
	 * @param  string $content The post content HTML.
	 * @return string          Modified post content HTML.
	 */
	public function filter_the_content_heading_anchors( $content = '' ) {
		if ( is_admin() || empty( $content ) || ! is_singular() ) {
			return $content;
		}

		$used_ids = array();

		return preg_replace_callback(
			'/<h([2-6])([^>]*)>(.*?)<\/h\1>/is',
			function ( $matches ) use ( &$used_ids ) {
				$level      = $matches[1];
				$attrs      = $matches[2];
				$inner_html = $matches[3];

				if ( str_contains( $inner_html, 'heading-anchor' ) ) {
					return $matches[0];
				}

				$plain_text = trim( wp_strip_all_tags( $inner_html ) );
				if ( '' === $plain_text ) {
					return $matches[0];
				}

				if ( preg_match( '/\bid=(["\'])([^"\']+)\1/i', $attrs, $id_match ) ) {
					$slug = $id_match[2];
				} else {
					$base_slug = sanitize_title( $plain_text );
					if ( '' === $base_slug ) {
						$base_slug = 'section';
					}
					$slug  = $base_slug;
					$count = 2;
					while ( in_array( $slug, $used_ids, true ) ) {
						$slug = $base_slug . '-' . $count;
						++$count;
					}
					$attrs .= ' id="' . esc_attr( $slug ) . '"';
				}

				$used_ids[] = $slug;

				$anchor = sprintf(
					' <a class="heading-anchor" href="#%1$s" aria-label="%2$s">#</a>',
					esc_attr( $slug ),
					esc_attr( sprintf( 'Link to %s', $plain_text ) )
				);

				return sprintf( '<h%1$s%2$s>%3$s%4$s</h%1$s>', $level, $attrs, $inner_html, $anchor );
			},
			$content
		);
	}

	/**
	 * Render post archive items while in a loop
	 *
	 * @param  WP_Post|integer $post  WP Post object or post ID to get data for
	 * @param  integer $index         Current loop iteration
	 */
	public function action_rh_the_loop( $post, $index ) {
		echo static::render_archive_item_from_post( $post );
	}

	/**
	 * Render an individual archive item
	 *
	 * @param  array  $args Values to pass to the template to render
	 * @return string       HTML of rendered archive item
	 */
	public static function render_archive_item( $args = array() ) {
		$defaults         = array(
			'url'           => '',
			'title'         => '',
			'date'          => '',
			'display_date'  => '',
			'machine_date'  => '',
			'comment_count' => '',
			'comment_label' => '',
		);
		$context          = wp_parse_args( $args, $defaults );
		$context['title'] = apply_filters( 'the_title', $context['title'] );

		if ( ! empty( $context['date'] ) ) {
			$dates = RH_Helpers::get_date_values( $context['date'] );
			if ( empty( $context['machine_date'] ) ) {
				$context['machine_date'] = $dates->machine_date;
			}
			if ( empty( $context['display_date'] ) ) {
				$context['display_date'] = $dates->display_date;
			}
		}

		if ( empty( $context['comment_label'] ) && ! empty( $context['comment_count'] ) ) {
			$comment_count            = RH_Comments::get_comment_count( null, $context['comment_count'] );
			$context['comment_label'] = $comment_count->label;
		}

		return Sprig::render( 'post-archive-item.twig', $context );
	}

	/**
	 * Render an archive item from post data
	 *
	 * @param  WP_Post|integer $post WP Post object or post ID to get data from
	 * @param  array           $args Values to override what gets rendered
	 * @return string          HTML of rendered archive item
	 */
	public static function render_archive_item_from_post( $post, $args = array() ) {
		$post = get_post( $post );
		$args = array(
			'url'           => get_permalink( $post ),
			'title'         => get_the_title( $post ),
			'date'          => $post->post_date,
			'comment_count' => get_comments_number( $post ),
		);
		return static::render_archive_item( $args );
	}

	/**
	 * Render archive items from a WP_Query object
	 *
	 * @param  object $the_query A WP_Query object
	 * @return string            HTML of all archive items
	 * @throws Exception         If $the_query isn't a WP_Query object then bail
	 */
	public static function render_archive_items_from_wp_query( $the_query = false ) {
		global $wp_query;
		if ( ! $the_query ) {
			$the_query = $wp_query;
		}
		if ( ! $the_query instanceof WP_Query ) {
			throw new Exception( '$the_query is not a WP_Query object!' );
		}

		$output = [];
		while ( $the_query->have_posts() ) :
			$the_query->the_post();
			$output[] = static::render_archive_item_from_post( $post );
		endwhile;
		wp_reset_postdata();
		return $output;
	}
}

RH_Posts::get_instance();
