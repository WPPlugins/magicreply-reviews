<?php
/**
 * The MagicReply Reviews sidebar widget.
 *
 * @package MagicReplyReviews
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sidebar widget.
 */
class MagicReply_Reviews_Widget extends WP_Widget {

	/**
	 * Set up the widget.
	 */
	public function __construct() {
		parent::__construct(
			'magicreply_reviews_widget',
			__( 'MagicReply Reviews', 'magicreply-reviews' ),
			array( 'description' => __( 'Your Google reviews from MagicReply.', 'magicreply-reviews' ) )
		);
	}

	/**
	 * Print the widget.
	 *
	 * @param array $args     Sidebar arguments.
	 * @param array $instance Saved values.
	 */
	public function widget( $args, $instance ) {
		$html = magicreply_render_embed(
			isset( $instance['widget_id'] ) ? $instance['widget_id'] : '',
			! empty( $instance['height'] ) ? $instance['height'] : get_option( 'magicreply_default_height', 'auto' ),
			! empty( $instance['theme'] ) ? $instance['theme'] : get_option( 'magicreply_default_theme', '' )
		);
		if ( '' === $html ) {
			return;
		}

		echo wp_kses_post( $args['before_widget'] );
		if ( ! empty( $instance['title'] ) ) {
			echo wp_kses_post( $args['before_title'] . apply_filters( 'widget_title', $instance['title'] ) . $args['after_title'] );
		}
		echo wp_kses( $html, magicreply_embed_allowed_html() );
		echo wp_kses_post( $args['after_widget'] );
	}

	/**
	 * The widget form in the admin.
	 *
	 * @param array $instance Saved values.
	 * @return string
	 */
	public function form( $instance ) {
		$values = array(
			'title'     => isset( $instance['title'] ) ? $instance['title'] : '',
			'widget_id' => isset( $instance['widget_id'] ) ? $instance['widget_id'] : '',
			'height'    => isset( $instance['height'] ) ? $instance['height'] : '',
		);
		$labels = array(
			'title'     => __( 'Title:', 'magicreply-reviews' ),
			'widget_id' => __( 'Widget ID (blank uses the one in Settings):', 'magicreply-reviews' ),
			'height'    => __( 'Height (blank uses the one in Settings):', 'magicreply-reviews' ),
		);
		foreach ( $values as $key => $value ) {
			printf(
				'<p><label for="%1$s">%2$s</label><input class="widefat" id="%1$s" name="%3$s" type="text" value="%4$s"></p>',
				esc_attr( $this->get_field_id( $key ) ),
				esc_html( $labels[ $key ] ),
				esc_attr( $this->get_field_name( $key ) ),
				esc_attr( $value )
			);
		}

		$theme   = isset( $instance['theme'] ) ? magicreply_sanitize_theme( $instance['theme'] ) : '';
		$choices = array(
			''      => __( 'As in Settings', 'magicreply-reviews' ),
			'light' => __( 'Light', 'magicreply-reviews' ),
			'dark'  => __( 'Dark', 'magicreply-reviews' ),
			'auto'  => __( 'Auto', 'magicreply-reviews' ),
		);
		printf(
			'<p><label for="%1$s">%2$s</label><select class="widefat" id="%1$s" name="%3$s">',
			esc_attr( $this->get_field_id( 'theme' ) ),
			esc_html__( 'Theme:', 'magicreply-reviews' ),
			esc_attr( $this->get_field_name( 'theme' ) )
		);
		foreach ( $choices as $value => $label ) {
			printf( '<option value="%s"%s>%s</option>', esc_attr( $value ), selected( $theme, $value, false ), esc_html( $label ) );
		}
		echo '</select></p>';
		return '';
	}

	/**
	 * Sanitize the widget form.
	 *
	 * @param array $new_instance Submitted values.
	 * @param array $old_instance Previous values.
	 * @return array
	 */
	public function update( $new_instance, $old_instance ) {
		return array(
			'title'     => isset( $new_instance['title'] ) ? sanitize_text_field( $new_instance['title'] ) : '',
			'widget_id' => isset( $new_instance['widget_id'] ) ? magicreply_sanitize_widget_id( $new_instance['widget_id'] ) : '',
			'height'    => ! empty( $new_instance['height'] ) ? magicreply_sanitize_height( $new_instance['height'] ) : '',
			'theme'     => isset( $new_instance['theme'] ) ? magicreply_sanitize_theme( $new_instance['theme'] ) : '',
		);
	}
}
