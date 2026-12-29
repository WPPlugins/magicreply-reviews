<?php
/**
 * Plugin Name:       MagicReply Reviews Widget for Google
 * Plugin URI:        https://magicreply.ai/website-reviews
 * Description:       Show your Google reviews on your site with a shortcode, a block or a sidebar widget. Free widget from MagicReply.
 * Version:           1.2.2
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            MagicReply
 * Author URI:        https://magicreply.ai
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       magicreply-reviews
 *
 * @package MagicReplyReviews
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MAGICREPLY_VERSION', '1.2.2' );
define( 'MAGICREPLY_PLUGIN_FILE', __FILE__ );
define( 'MAGICREPLY_DEFAULT_API', 'https://api.magicreply.ai' );

/**
 * Where a site owner gets a free widget id. The utm_source names this plugin.
 */
define( 'MAGICREPLY_GET_WIDGET_URL', 'https://magicreply.ai/website-reviews?utm_source=wordpress&utm_medium=plugin&utm_campaign=settings' );

/**
 * The MagicReply API the embed script comes from. A MAGICREPLY_API_BASE
 * constant in wp-config.php wins, then the Settings field, then the live API.
 *
 * @return string Base URL without a trailing slash.
 */
function magicreply_api_base() {
	if ( defined( 'MAGICREPLY_API_BASE' ) && is_string( MAGICREPLY_API_BASE ) && '' !== MAGICREPLY_API_BASE ) {
		return untrailingslashit( MAGICREPLY_API_BASE );
	}
	$custom = get_option( 'magicreply_api_base_url', '' );
	if ( is_string( $custom ) && '' !== $custom ) {
		return untrailingslashit( $custom );
	}
	return MAGICREPLY_DEFAULT_API;
}

/**
 * Sanitize the height setting: "auto" or a whole number of pixels.
 *
 * @param mixed $value Raw value.
 * @return string
 */
function magicreply_sanitize_height( $value ) {
	$value = is_scalar( $value ) ? strtolower( trim( (string) $value ) ) : '';
	if ( '' !== $value && ctype_digit( $value ) ) {
		return $value;
	}
	return 'auto';
}

/**
 * Sanitize the theme setting. An empty value keeps the theme chosen for the
 * widget in the MagicReply app.
 *
 * @param mixed $value Raw value.
 * @return string One of '', light, dark, auto.
 */
function magicreply_sanitize_theme( $value ) {
	$value = is_scalar( $value ) ? strtolower( trim( (string) $value ) ) : '';
	return in_array( $value, array( 'light', 'dark', 'auto' ), true ) ? $value : '';
}

/**
 * Sanitize a widget id: letters, digits, dashes and underscores only.
 *
 * MagicReply hands out the whole embed code (a "Copy code" button), so a
 * pasted embed code is accepted too: the id is read from its
 * data-magicreply-widget attribute.
 *
 * @param mixed $value Raw value.
 * @return string
 */
function magicreply_sanitize_widget_id( $value ) {
	$value = is_scalar( $value ) ? trim( (string) $value ) : '';
	if ( preg_match( '/data-magicreply-widget\s*=\s*(?:&quot;|&#0?34;|["\'])?\s*([A-Za-z0-9_-]+)/i', $value, $match ) ) {
		return $match[1];
	}
	return (string) preg_replace( '/[^A-Za-z0-9_-]/', '', $value );
}

/**
 * Sanitize a yes/no setting stored as "1" or "".
 *
 * @param mixed $value Raw value.
 * @return string
 */
function magicreply_sanitize_checkbox( $value ) {
	return empty( $value ) ? '' : '1';
}

/**
 * Sanitize the API base URL setting: an http or https URL without a trailing
 * slash, or an empty string to use the live MagicReply API.
 *
 * @param mixed $value Raw value.
 * @return string
 */
function magicreply_sanitize_api_base( $value ) {
	$value = is_scalar( $value ) ? trim( (string) $value ) : '';
	if ( '' === $value ) {
		return '';
	}
	$url = esc_url_raw( $value, array( 'http', 'https' ) );
	return '' === $url ? '' : untrailingslashit( $url );
}

/**
 * The HTML that magicreply_render_embed() prints, for wp_kses() when a widget
 * or block echoes it.
 *
 * @return array<string, array<string, bool>> Allowed tags and attributes.
 */
function magicreply_embed_allowed_html() {
	return array(
		'div'      => array(
			'id'                     => true,
			'class'                  => true,
			'style'                  => true,
			'data-magicreply-widget' => true,
			'data-height'            => true,
			'data-theme'             => true,
		),
		'noscript' => array(),
		'p'        => array(),
		'a'        => array(
			'href' => true,
		),
	);
}

/**
 * Whether the visible "Reviews managed by MagicReply" credit is on.
 * It is off until the site owner turns it on.
 *
 * @return bool
 */
function magicreply_attribution_enabled() {
	return '1' === get_option( 'magicreply_show_attribution', '' );
}

/**
 * Next element id for a reviews mount. embed.js finds mounts by
 * data-magicreply-widget, so the id only has to be unique on the page.
 *
 * @return string
 */
function magicreply_next_mount_id() {
	if ( function_exists( 'wp_unique_id' ) ) {
		return wp_unique_id( 'magicreply-reviews-' );
	}

	static $sequence = 0;
	++$sequence;
	return 'magicreply-reviews-' . $sequence;
}

/**
 * Register the embed script and the block. The script is the second line of
 * the HTML embed the MagicReply app copies:
 * <script src="https://api.magicreply.ai/api/website-reviews/embed.js" data-api="https://api.magicreply.ai" defer></script>
 */
function magicreply_register_assets() {
	wp_register_script(
		'magicreply-embed',
		magicreply_api_base() . '/api/website-reviews/embed.js',
		array(),
		MAGICREPLY_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	if ( function_exists( 'register_block_type' ) ) {
		register_block_type(
			__DIR__,
			array(
				'render_callback' => 'magicreply_render_block',
			)
		);
	}
}
add_action( 'init', 'magicreply_register_assets' );

/**
 * Give the embed script tag its data-api attribute, and defer on WordPress
 * versions older than 6.3, which do not know the strategy argument.
 *
 * @param string $tag    Script tag HTML.
 * @param string $handle Script handle.
 * @return string
 */
function magicreply_embed_script_tag( $tag, $handle ) {
	if ( 'magicreply-embed' !== $handle || false === strpos( $tag, ' src=' ) ) {
		return $tag;
	}
	$extra = ' data-api="' . esc_attr( magicreply_api_base() ) . '"';
	if ( ! preg_match( '/\sdefer[\s>=]/', $tag ) ) {
		$extra .= ' defer';
	}
	return preg_replace( '/ src=/', $extra . ' src=', $tag, 1 );
}
add_filter( 'script_loader_tag', 'magicreply_embed_script_tag', 10, 2 );

/**
 * The reviews mount for one widget: the first line of the HTML embed. Queues
 * the embed script for the footer.
 *
 * @param string $widget_id Widget id; empty falls back to the saved default.
 * @param string $height    "auto" or a pixel count.
 * @param string $theme     '', light, dark or auto.
 * @return string HTML, or an empty string when there is no widget id.
 */
function magicreply_render_embed( $widget_id, $height = 'auto', $theme = '' ) {
	$widget_id = magicreply_sanitize_widget_id( $widget_id );
	if ( '' === $widget_id ) {
		$widget_id = magicreply_sanitize_widget_id( get_option( 'magicreply_widget_id', '' ) );
	}
	if ( '' === $widget_id ) {
		if ( current_user_can( 'edit_posts' ) ) {
			return '<p>' . esc_html__( 'MagicReply Reviews: add a widget id under Settings > MagicReply Reviews. Only editors see this note.', 'magicreply-reviews' ) . '</p>';
		}
		return '';
	}

	wp_enqueue_script( 'magicreply-embed' );

	$height = magicreply_sanitize_height( $height );
	$theme  = magicreply_sanitize_theme( $theme );

	$attributes = ' data-magicreply-widget="' . esc_attr( $widget_id ) . '"';
	if ( 'auto' !== $height ) {
		$attributes .= ' data-height="' . esc_attr( $height ) . '"';
	}
	if ( '' !== $theme ) {
		$attributes .= ' data-theme="' . esc_attr( $theme ) . '"';
	}

	$output = '<div id="' . esc_attr( magicreply_next_mount_id() ) . '"' . $attributes . '>'
		. '<noscript><p>' . esc_html__( 'Turn on JavaScript to see the reviews.', 'magicreply-reviews' ) . '</p></noscript>'
		. '</div>';

	if ( magicreply_attribution_enabled() ) {
		$output .= sprintf(
			'<div class="magicreply-attribution" style="text-align:center;margin-top:8px;font-size:12px;">%s <a href="%s">MagicReply</a></div>',
			esc_html__( 'Reviews managed by', 'magicreply-reviews' ),
			esc_url( 'https://magicreply.ai/website-reviews?utm_source=review_widget&utm_medium=embed' )
		);
	}

	return $output;
}

/**
 * The [magicreply_reviews] shortcode.
 *
 * @param array|string $atts Shortcode attributes: id, height, theme.
 * @return string
 */
function magicreply_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'id'     => '',
			'height' => get_option( 'magicreply_default_height', 'auto' ),
			'theme'  => get_option( 'magicreply_default_theme', '' ),
		),
		$atts,
		'magicreply_reviews'
	);
	return magicreply_render_embed( $atts['id'], $atts['height'], $atts['theme'] );
}
add_shortcode( 'magicreply_reviews', 'magicreply_shortcode' );

/**
 * Server render for the magicreply/reviews block.
 *
 * @param array $attributes Block attributes: widgetId, height, theme.
 * @return string
 */
function magicreply_render_block( $attributes ) {
	$attributes = is_array( $attributes ) ? $attributes : array();
	$html       = magicreply_render_embed(
		isset( $attributes['widgetId'] ) ? $attributes['widgetId'] : '',
		isset( $attributes['height'] ) ? $attributes['height'] : 'auto',
		isset( $attributes['theme'] ) ? $attributes['theme'] : ''
	);
	if ( '' === $html ) {
		return '';
	}
	$wrapper = function_exists( 'get_block_wrapper_attributes' ) ? get_block_wrapper_attributes() : 'class="wp-block-magicreply-reviews"';
	return '<div ' . $wrapper . '>' . $html . '</div>';
}

require_once __DIR__ . '/includes/class-magicreply-reviews-widget.php';

/**
 * Register the sidebar widget.
 */
function magicreply_register_widget() {
	register_widget( 'MagicReply_Reviews_Widget' );
}
add_action( 'widgets_init', 'magicreply_register_widget' );

/**
 * Register the settings and their sanitize callbacks.
 */
function magicreply_register_settings() {
	register_setting(
		'magicreply_reviews_settings',
		'magicreply_widget_id',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'magicreply_sanitize_widget_id',
			'default'           => '',
		)
	);
	register_setting(
		'magicreply_reviews_settings',
		'magicreply_default_height',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'magicreply_sanitize_height',
			'default'           => 'auto',
		)
	);
	register_setting(
		'magicreply_reviews_settings',
		'magicreply_default_theme',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'magicreply_sanitize_theme',
			'default'           => '',
		)
	);
	register_setting(
		'magicreply_reviews_settings',
		'magicreply_show_attribution',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'magicreply_sanitize_checkbox',
			'default'           => '',
		)
	);
	register_setting(
		'magicreply_reviews_settings',
		'magicreply_api_base_url',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'magicreply_sanitize_api_base',
			'default'           => '',
		)
	);

	add_settings_section(
		'magicreply_main_section',
		__( 'Widget settings', 'magicreply-reviews' ),
		'magicreply_section_intro',
		'magicreply-reviews'
	);

	$fields = array(
		'magicreply_widget_id'        => array( __( 'Widget ID', 'magicreply-reviews' ), 'magicreply_field_widget_id' ),
		'magicreply_default_height'   => array( __( 'Height', 'magicreply-reviews' ), 'magicreply_field_height' ),
		'magicreply_default_theme'    => array( __( 'Theme', 'magicreply-reviews' ), 'magicreply_field_theme' ),
		'magicreply_show_attribution' => array( __( 'Credit link', 'magicreply-reviews' ), 'magicreply_field_attribution' ),
		'magicreply_api_base_url'     => array( __( 'API base URL', 'magicreply-reviews' ), 'magicreply_field_api_base' ),
	);
	foreach ( $fields as $name => $field ) {
		add_settings_field(
			$name,
			$field[0],
			$field[1],
			'magicreply-reviews',
			'magicreply_main_section',
			array( 'label_for' => $name )
		);
	}
}
add_action( 'admin_init', 'magicreply_register_settings' );

/**
 * Text above the settings fields.
 */
function magicreply_section_intro() {
	echo '<p>' . esc_html__( 'These defaults apply to every shortcode, block and sidebar widget that does not set its own.', 'magicreply-reviews' ) . '</p>';
}

/**
 * Widget id field, with the link to get a free one.
 */
function magicreply_field_widget_id() {
	printf(
		'<input type="text" id="magicreply_widget_id" name="magicreply_widget_id" value="%s" class="regular-text" autocomplete="off" />',
		esc_attr( get_option( 'magicreply_widget_id', '' ) )
	);
	printf(
		'<p class="description">%s <a href="%s" target="_blank" rel="noopener">%s</a></p>',
		esc_html__( 'Paste the embed code MagicReply gives you, or only the widget id in it (the value of data-magicreply-widget). No widget yet?', 'magicreply-reviews' ),
		esc_url( MAGICREPLY_GET_WIDGET_URL ),
		esc_html__( 'Get a free widget id', 'magicreply-reviews' )
	);
}

/**
 * Height field.
 */
function magicreply_field_height() {
	printf(
		'<input type="text" id="magicreply_default_height" name="magicreply_default_height" value="%s" class="small-text" />',
		esc_attr( get_option( 'magicreply_default_height', 'auto' ) )
	);
	echo '<p class="description">' . esc_html__( 'Enter "auto" or a number of pixels, such as 400.', 'magicreply-reviews' ) . '</p>';
}

/**
 * Theme field.
 */
function magicreply_field_theme() {
	$theme   = magicreply_sanitize_theme( get_option( 'magicreply_default_theme', '' ) );
	$choices = array(
		''      => __( 'As set in MagicReply', 'magicreply-reviews' ),
		'light' => __( 'Light', 'magicreply-reviews' ),
		'dark'  => __( 'Dark', 'magicreply-reviews' ),
		'auto'  => __( 'Auto (match the visitor)', 'magicreply-reviews' ),
	);
	echo '<select id="magicreply_default_theme" name="magicreply_default_theme">';
	foreach ( $choices as $value => $label ) {
		printf( '<option value="%s"%s>%s</option>', esc_attr( $value ), selected( $theme, $value, false ), esc_html( $label ) );
	}
	echo '</select>';
}

/**
 * Credit link field.
 */
function magicreply_field_attribution() {
	printf(
		'<label><input type="checkbox" id="magicreply_show_attribution" name="magicreply_show_attribution" value="1"%s /> %s</label>',
		checked( magicreply_attribution_enabled(), true, false ),
		esc_html__( 'Show a "Reviews managed by MagicReply" link under each widget', 'magicreply-reviews' )
	);
	echo '<p class="description">' . esc_html__( 'Off by default.', 'magicreply-reviews' ) . '</p>';
}

/**
 * API base URL field.
 */
function magicreply_field_api_base() {
	printf(
		'<input type="url" id="magicreply_api_base_url" name="magicreply_api_base_url" value="%s" class="regular-text" placeholder="%s" />',
		esc_attr( get_option( 'magicreply_api_base_url', '' ) ),
		esc_attr( MAGICREPLY_DEFAULT_API )
	);
	echo '<p class="description">' . esc_html__( 'Leave blank. Only for testing against another MagicReply server.', 'magicreply-reviews' ) . '</p>';
}

/**
 * Add Settings > MagicReply Reviews.
 */
function magicreply_add_admin_menu() {
	add_options_page(
		__( 'MagicReply Reviews', 'magicreply-reviews' ),
		__( 'MagicReply Reviews', 'magicreply-reviews' ),
		'manage_options',
		'magicreply-reviews',
		'magicreply_render_admin_page'
	);
}
add_action( 'admin_menu', 'magicreply_add_admin_menu' );

/**
 * A Settings link on the Plugins screen.
 *
 * @param string[] $links Action links.
 * @return string[]
 */
function magicreply_action_links( $links ) {
	$url = admin_url( 'options-general.php?page=magicreply-reviews' );
	array_unshift( $links, '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Settings', 'magicreply-reviews' ) . '</a>' );
	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'magicreply_action_links' );

/**
 * Settings page. options.php checks the nonce that settings_fields() prints.
 */
function magicreply_render_admin_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	?>
	<div class="wrap">
		<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>

		<div class="card" style="max-width: 800px;">
			<h2><?php esc_html_e( 'Show your Google reviews in three steps', 'magicreply-reviews' ); ?></h2>
			<ol>
				<li>
					<?php esc_html_e( 'Sign up to MagicReply for free, connect your Google Business Profile and copy your widget\'s embed code.', 'magicreply-reviews' ); ?>
					<a href="<?php echo esc_url( MAGICREPLY_GET_WIDGET_URL ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Get a free widget id', 'magicreply-reviews' ); ?></a>
				</li>
				<li><?php esc_html_e( 'Paste the embed code (or only its widget id) below and save.', 'magicreply-reviews' ); ?></li>
				<li><?php esc_html_e( 'Add the MagicReply Reviews block to a page, or type the shortcode [magicreply_reviews].', 'magicreply-reviews' ); ?></li>
			</ol>
			<h3><?php esc_html_e( 'Shortcode examples', 'magicreply-reviews' ); ?></h3>
			<p>
				<code>[magicreply_reviews]</code> <?php esc_html_e( 'uses the widget id saved below.', 'magicreply-reviews' ); ?><br>
				<code>[magicreply_reviews id="YOUR_WIDGET_ID"]</code> <?php esc_html_e( 'shows another widget.', 'magicreply-reviews' ); ?><br>
				<code>[magicreply_reviews id="YOUR_WIDGET_ID" height="500" theme="dark"]</code> <?php esc_html_e( 'sets the height and theme too.', 'magicreply-reviews' ); ?>
			</p>
		</div>

		<form action="options.php" method="post">
			<?php
			settings_fields( 'magicreply_reviews_settings' );
			do_settings_sections( 'magicreply-reviews' );
			submit_button();
			?>
		</form>
	</div>
	<?php
}
