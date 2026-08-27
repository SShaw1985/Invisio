<?php
/**
 * Reusable Invisio layout components (enclosing shortcodes).
 *
 * Paste into the page editor — edit the text between the tags.
 * Layout/CSS stays consistent; copy is yours.
 *
 * @package Invisio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Invisio component shortcode tag list.
 *
 * @return string[]
 */
function invisio_component_tags() {
	return array(
		'invisio_page_hero',
		'invisio_band',
		'invisio_section_open',
		'invisio_section_close',
		'invisio_intro',
		'invisio_feature',
		'invisio_goals',
		'invisio_goal',
		'invisio_page_cta',
		'invisio_page_links',
		'invisio_split',
		'invisio_figure',
		'invisio_team_open',
		'invisio_team_close',
		'invisio_team_member',
		'invisio_contact_channels',
		'invisio_contact_grid',
		'invisio_contact_open',
		'invisio_contact_close',
		'invisio_contact_card',
		'invisio_resources',
		'invisio_brochure_grid',
		'invisio_brochure',
		'invisio_article_grid',
		'invisio_article',
		'invisio_resources_notice',
		'invisio_prose',
		'invisio_section',
	);
}

/**
 * Re-join enclosing shortcodes that wpautop / the Classic block split across <p> tags.
 *
 * @param string $content Post content.
 * @return string
 */
function invisio_reassemble_enclosing_shortcodes( $content ) {
	$tags = array(
		'invisio_page_hero',
		'invisio_band',
		'invisio_intro',
		'invisio_feature',
		'invisio_goals',
		'invisio_goal',
		'invisio_page_cta',
		'invisio_page_links',
		'invisio_team_member',
		'invisio_contact_channels',
		'invisio_contact_grid',
		'invisio_brochure_grid',
		'invisio_article_grid',
		'invisio_prose',
	);

	foreach ( $tags as $tag ) {
		// <p>[tag]</p> … <p>[/tag]</p>
		$content = preg_replace(
			'#<p>\s*(\[' . $tag . '\b[^\]]*\])\s*</p>\s*(.*?)\s*<p>\s*(\[/' . $tag . '\])\s*</p>#is',
			'$1$2$3',
			$content
		);
		// <p>[tag] … [/tag]</p>
		$content = preg_replace(
			'#<p>\s*(\[' . $tag . '\b[^\]]*\])(.*?)(\[/' . $tag . '\])\s*</p>#is',
			'$1$2$3',
			$content
		);
	}

	return $content;
}

/**
 * Strip stray <p>/<br> wrappers around Invisio shortcode tags.
 *
 * @param string $content Post content.
 * @return string
 */
function invisio_fix_component_shortcodes( $content ) {
	$tags = implode( '|', array_map( 'preg_quote', invisio_component_tags() ) );

	$content = preg_replace(
		'/<p>\s*(\[\/?(?:' . $tags . ')(?![a-z0-9_-])[^\]]*\])\s*<\/p>/i',
		'$1',
		$content
	);
	$content = preg_replace(
		'/<p>\s*(\[\/?(?:' . $tags . ')(?![a-z0-9_-])[^\]]*\])\s*<br\s*\/?>\s*/i',
		'$1',
		$content
	);
	$content = preg_replace(
		'/(\[\/?(?:' . $tags . ')(?![a-z0-9_-])[^\]]*\])\s*<\/p>/i',
		'$1',
		$content
	);
	$content = preg_replace(
		'/<br\s*\/?>\s*(\[\/?(?:' . $tags . ')(?![a-z0-9_-]))/i',
		'$1',
		$content
	);
	$content = preg_replace(
		'/(\[\/?(?:' . $tags . ')(?![a-z0-9_-])[^\]]*\])\s*<br\s*\/?>/i',
		'$1',
		$content
	);

	return $content;
}

/**
 * Expand Invisio shortcodes BEFORE wpautop (priority 10).
 * Nested/enclosing shortcodes break if paragraphs are inserted first.
 *
 * @param string $content Post content.
 * @return string
 */
function invisio_expand_shortcodes_early( $content ) {
	if ( false === strpos( $content, '[invisio_' ) ) {
		return $content;
	}

	$content = invisio_normalize_shortcode_attribute_quotes( $content );
	$content = invisio_reassemble_enclosing_shortcodes( $content );
	$content = invisio_fix_component_shortcodes( $content );
	$content = invisio_expand_page_hero_prepass( $content );

	global $shortcode_tags;
	$all = $shortcode_tags;
	$GLOBALS['invisio_all_shortcode_tags'] = $all;
	$shortcode_tags = array();
	foreach ( $all as $tag => $callback ) {
		if ( 0 === strpos( $tag, 'invisio_' ) ) {
			$shortcode_tags[ $tag ] = $callback;
		}
	}
	$content = do_shortcode( $content );
	$shortcode_tags = $all;
	unset( $GLOBALS['invisio_all_shortcode_tags'] );

	return $content;
}
add_filter( 'the_content', 'invisio_expand_shortcodes_early', 8 );

/**
 * Straighten curly / HTML-entity quotes inside [invisio_*] opening tags.
 * Visual editors often convert title="..." into title=“...” which breaks parsing.
 *
 * @param string $content Post content.
 * @return string
 */
function invisio_normalize_shortcode_attribute_quotes( $content ) {
	return preg_replace_callback(
		'/\[invisio_[a-z0-9_-]+\b[^\]]*\]/i',
		static function ( $m ) {
			$tag = html_entity_decode( $m[0], ENT_QUOTES | ENT_HTML5, 'UTF-8' );
			$tag = str_replace(
				array( "\xE2\x80\x9C", "\xE2\x80\x9D", "\xE2\x80\x98", "\xE2\x80\x99", '«', '»' ),
				array( '"', '"', "'", "'", '"', '"' ),
				$tag
			);
			return $tag;
		},
		$content
	);
}

/**
 * Reliable [invisio_page_hero] expansion before wpautop can split it.
 * Supports:
 *   [invisio_page_hero title="..." text="..."]
 *   [invisio_page_hero title="..."]Lead…[/invisio_page_hero]
 *   [invisio_page_hero lead="..."]Title[/invisio_page_hero]
 *
 * @param string $content Post content.
 * @return string
 */
function invisio_expand_page_hero_prepass( $content ) {
	// Enclosing form first.
	$content = preg_replace_callback(
		'/\[invisio_page_hero\b([^\]]*)\](.*?)\[\/invisio_page_hero\]/is',
		static function ( $m ) {
			$atts = shortcode_parse_atts( $m[1] );
			if ( ! is_array( $atts ) ) {
				$atts = array();
			}
			$atts['_inner'] = $m[2];
			return invisio_render_page_hero_from_atts( $atts );
		},
		$content
	);

	// Self-closing leftovers (title= / text= / lead=).
	$content = preg_replace_callback(
		'/\[invisio_page_hero\b([^\]]*)\/?\]/i',
		static function ( $m ) {
			$atts = shortcode_parse_atts( $m[1] );
			if ( ! is_array( $atts ) ) {
				$atts = array();
			}
			return invisio_render_page_hero_from_atts( $atts );
		},
		$content
	);

	return $content;
}

/**
 * Build hero HTML from parsed attributes (+ optional _inner body).
 *
 * @param array $atts Attributes.
 * @return string
 */
function invisio_render_page_hero_from_atts( $atts ) {
	$title_attr = isset( $atts['title'] ) ? trim( html_entity_decode( (string) $atts['title'], ENT_QUOTES | ENT_HTML5, 'UTF-8' ) ) : '';
	$lead_attr  = isset( $atts['lead'] ) ? trim( html_entity_decode( (string) $atts['lead'], ENT_QUOTES | ENT_HTML5, 'UTF-8' ) ) : '';
	$text_attr  = isset( $atts['text'] ) ? trim( html_entity_decode( (string) $atts['text'], ENT_QUOTES | ENT_HTML5, 'UTF-8' ) ) : '';
	$inner      = isset( $atts['_inner'] ) ? (string) $atts['_inner'] : '';
	$inner      = trim( wp_strip_all_tags( html_entity_decode( $inner, ENT_QUOTES | ENT_HTML5, 'UTF-8' ) ) );
	$inner      = trim( preg_replace( '/\s+/u', ' ', $inner ) );

	if ( '' !== $title_attr ) {
		$title = $title_attr;
		$lead  = ( '' !== $text_attr ) ? $text_attr : ( ( '' !== $lead_attr ) ? $lead_attr : $inner );
	} elseif ( '' !== $text_attr || '' !== $lead_attr ) {
		$title = $inner ? $inner : get_the_title();
		$lead  = ( '' !== $text_attr ) ? $text_attr : $lead_attr;
	} else {
		$title = $inner ? $inner : get_the_title();
		$lead  = '';
	}

	$lead = trim( preg_replace( '/\s+/u', ' ', (string) $lead ) );

	ob_start();
	?>
	<section class="hero" aria-labelledby="page-title">
		<div class="wrap">
			<h1 class="display" id="page-title"><?php echo esc_html( $title ); ?></h1>
			<?php if ( '' !== $lead ) : ?>
				<p class="hero-lead"><?php echo esc_html( $lead ); ?></p>
			<?php endif; ?>
		</div>
	</section>
	<?php
	return trim( ob_get_clean() );
}

/**
 * Remove empty paragraphs wpautop inserts between shortcode HTML siblings.
 *
 * @param string $content Post content.
 * @return string
 */
function invisio_strip_empty_autop_paragraphs( $content ) {
	if ( false === strpos( $content, 'philosophy-feature' ) && false === strpos( $content, 'invisio-' ) ) {
		return $content;
	}
	return preg_replace( '#<p>\s*(?:&nbsp;)?\s*</p>#i', '', $content );
}
add_filter( 'the_content', 'invisio_strip_empty_autop_paragraphs', 12 );

/**
 * If contact cards leaked outside the grid, wrap consecutive orphans into a grid.
 *
 * @param string $content Post content.
 * @return string
 */
function invisio_wrap_orphan_contact_cards( $content ) {
	if ( false === strpos( $content, 'contact-card' ) ) {
		return $content;
	}
	// Already have cards inside a grid — nothing to do.
	if ( preg_match( '/class="[^"]*contact-grid[^"]*"[^>]*>\s*<article class="card contact-card/i', $content ) ) {
		return $content;
	}

	return preg_replace_callback(
		'#(?:<article class="card contact-card\b[^>]*>.*?</article>\s*){2,}#is',
		static function ( $m ) {
			return '<section id="contact-channels" class="contact-channels"><div class="wrap contact-grid">' . trim( $m[0] ) . '</div></section>';
		},
		$content
	);
}
add_filter( 'the_content', 'invisio_wrap_orphan_contact_cards', 14 );

/**
 * Parse chips attribute or CSV content into chip HTML.
 *
 * @param string $csv Comma-separated labels.
 * @param bool   $last_assist Style last chip as chip-assist.
 * @return string
 */
function invisio_chips_html( $csv, $last_assist = true ) {
	$chips = array_filter( array_map( 'trim', explode( ',', (string) $csv ) ) );
	if ( ! $chips ) {
		return '';
	}
	$count  = count( $chips );
	$output = '';
	foreach ( $chips as $i => $chip ) {
		$class = 'chip';
		if ( $last_assist && $i === $count - 1 ) {
			$class .= ' chip-assist';
		}
		$output .= '<span class="' . esc_attr( $class ) . '">' . esc_html( $chip ) . '</span>';
	}
	return $output;
}

/**
 * Turn a text attribute into paragraph HTML.
 * Use || between paragraphs.
 *
 * @param string $text Raw attribute text.
 * @return string
 */
function invisio_text_attr_to_html( $text ) {
	$text = trim( html_entity_decode( (string) $text, ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
	if ( '' === $text ) {
		return '';
	}
	$parts = preg_split( '/\s*\|\|\s*/', $text );
	$html  = '';
	$count = count( $parts );
	foreach ( $parts as $i => $part ) {
		$part = trim( $part );
		if ( '' === $part ) {
			continue;
		}
		$margin = ( $i === $count - 1 ) ? '0 0 16px' : '0 0 12px';
		$html  .= '<p class="body-medium" style="margin: ' . esc_attr( $margin ) . ';">' . esc_html( $part ) . '</p>';
	}
	return $html;
}

/**
 * Normalize inner shortcode content (paragraphs).
 *
 * @param string $content Raw content.
 * @return string
 */
function invisio_component_content( $content ) {
	$content = trim( $content );
	$content = shortcode_unautop( $content );
	$content = do_shortcode( $content );
	if ( '' === $content ) {
		return '';
	}
	if ( false === strpos( $content, '<' ) ) {
		$content = wpautop( $content );
	}
	return $content;
}

/**
 * [invisio_page_hero title="Coaching" text="Lead sentence."]
 * Prefer self-closing title= + text= (most reliable in the Classic/Visual editor).
 * Also supports: [invisio_page_hero title="Coaching"]Lead…[/invisio_page_hero]
 */
function invisio_sc_hero( $atts, $content = null ) {
	$atts = shortcode_atts(
		array(
			'lead'  => '',
			'title' => '',
			'text'  => '',
		),
		$atts,
		'invisio_page_hero'
	);
	$atts['_inner'] = (string) $content;
	return invisio_render_page_hero_from_atts( $atts );
}
add_shortcode( 'invisio_page_hero', 'invisio_sc_hero' );

/**
 * [invisio_section_open surface="dim"]
 * Self-closing — opens a grey content band. Pair with [invisio_section_close].
 * Prefer this over nesting shortcodes inside [invisio_band].
 */
function invisio_sc_section_open( $atts ) {
	$atts = shortcode_atts(
		array(
			'surface' => 'dim',
			'class'   => '',
			'id'      => '',
		),
		$atts,
		'invisio_section_open'
	);

	$surface_map = array(
		'dim'     => 'surface-dim',
		'low'     => 'surface-low',
		'inverse' => 'surface-inverse',
		'none'    => '',
	);
	$surface = isset( $surface_map[ $atts['surface'] ] ) ? $surface_map[ $atts['surface'] ] : 'surface-dim';
	$classes = trim( $surface . ' page-content ' . $atts['class'] );
	$id_attr = $atts['id'] ? ' id="' . esc_attr( $atts['id'] ) . '"' : '';

	return '<section class="' . esc_attr( $classes ) . '"' . $id_attr . '><div class="wrap">';
}
add_shortcode( 'invisio_section_open', 'invisio_sc_section_open' );

/**
 * [invisio_section_close]
 */
function invisio_sc_section_close() {
	return '</div></section>';
}
add_shortcode( 'invisio_section_close', 'invisio_sc_section_close' );

/**
 * [invisio_band surface="dim"]...[/invisio_band]
 * Prefer [invisio_section_open] / [invisio_section_close] — nesting breaks in the Classic editor.
 * If content is empty (broken nesting), open a section so later siblings can still sit in a band
 * only when using section_open/close; empty band outputs nothing harmful beyond an empty section.
 */
function invisio_sc_band( $atts, $content = null ) {
	$atts = shortcode_atts(
		array(
			'surface' => 'dim',
			'class'   => '',
			'id'      => '',
		),
		$atts,
		'invisio_band'
	);

	$content = trim( (string) $content );
	// Broken nesting: editor turned this into a self-closing empty tag — ignore it.
	if ( '' === $content ) {
		return '';
	}

	$surface_map = array(
		'dim'     => 'surface-dim',
		'low'     => 'surface-low',
		'inverse' => 'surface-inverse',
		'none'    => '',
	);
	$surface = isset( $surface_map[ $atts['surface'] ] ) ? $surface_map[ $atts['surface'] ] : 'surface-dim';

	$classes = trim( $surface . ' page-content ' . $atts['class'] );
	$id_attr = $atts['id'] ? ' id="' . esc_attr( $atts['id'] ) . '"' : '';

	return '<section class="' . esc_attr( $classes ) . '"' . $id_attr . '><div class="wrap">' .
		invisio_component_content( $content ) .
		'</div></section>';
}
add_shortcode( 'invisio_band', 'invisio_sc_band' );

/**
 * [invisio_intro overline="Facilitation" center="1" chips="Executive, Team"]Lead text[/invisio_intro]
 */
function invisio_sc_intro( $atts, $content = null ) {
	$atts = shortcode_atts(
		array(
			'overline' => '',
			'title'    => '',
			'center'   => '1',
			'chips'    => '',
		),
		$atts,
		'invisio_intro'
	);

	$center = ( '1' === (string) $atts['center'] || 'true' === strtolower( (string) $atts['center'] ) );
	$header = 'section-header invisio-constrain' . ( $center ? ' center' : '' );
	$body   = invisio_component_content( (string) $content );
	$chips  = invisio_chips_html( $atts['chips'], true );

	ob_start();
	?>
	<div class="<?php echo esc_attr( $header ); ?>">
		<?php if ( $atts['overline'] ) : ?>
			<span class="overline"><?php echo esc_html( $atts['overline'] ); ?></span>
		<?php endif; ?>
		<?php if ( $atts['title'] ) : ?>
			<h2 class="headline-large" style="color: var(--md-on-surface);"><?php echo esc_html( $atts['title'] ); ?></h2>
		<?php endif; ?>
		<?php if ( $body ) : ?>
			<div class="body-large"><?php echo $body; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
		<?php endif; ?>
		<?php if ( $chips ) : ?>
			<div class="facilitation-methods" style="justify-content: <?php echo $center ? 'center' : 'flex-start'; ?>; margin-top: 20px;" aria-label="<?php esc_attr_e( 'Highlights', 'invisio' ); ?>"><?php echo $chips; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
		<?php endif; ?>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'invisio_intro', 'invisio_sc_intro' );

/**
 * [invisio_feature icon="forum" title="..." chips="ToP, World Café" text="Para one.||Para two."]
 * Prefer the text= attribute (self-closing) — enclosing content is often broken by the Visual editor.
 */
function invisio_sc_feature( $atts, $content = null ) {
	$atts = shortcode_atts(
		array(
			'icon'  => 'auto_awesome',
			'title' => '',
			'chips' => '',
			'text'  => '',
		),
		$atts,
		'invisio_feature'
	);

	$body = invisio_component_content( (string) $content );
	if ( '' === trim( wp_strip_all_tags( $body ) ) ) {
		$body = invisio_text_attr_to_html( $atts['text'] );
	}
	$chips = invisio_chips_html( $atts['chips'], true );

	ob_start();
	?>
	<article class="card philosophy-methodology-card invisio-constrain"><div class="card-content philosophy-feature"><span class="material-symbols-rounded philosophy-feature-icon" aria-hidden="true"><?php echo esc_html( $atts['icon'] ); ?></span><div class="philosophy-feature-copy"><?php if ( $atts['title'] ) : ?><h2 class="title-large" style="color: var(--md-primary); margin: 0 0 12px;"><?php echo esc_html( $atts['title'] ); ?></h2><?php endif; ?><div class="invisio-feature-body"><?php echo $body; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div><?php if ( $chips ) : ?><div class="facilitation-methods" aria-label="<?php esc_attr_e( 'Highlights', 'invisio' ); ?>"><?php echo $chips; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div><?php endif; ?></div></div></article>
	<?php
	return trim( ob_get_clean() );
}
add_shortcode( 'invisio_feature', 'invisio_sc_feature' );

/**
 * Collect nested goals while rendering parent.
 *
 * @var array
 */
$GLOBALS['invisio_goal_items'] = array();

/**
 * [invisio_goal icon="door_open" title="Opening"]Text[/invisio_goal]
 */
function invisio_sc_goal( $atts, $content = null ) {
	$atts = shortcode_atts(
		array(
			'icon'  => 'check_circle',
			'title' => '',
		),
		$atts,
		'invisio_goal'
	);

	$GLOBALS['invisio_goal_items'][] = array(
		'icon'  => $atts['icon'],
		'title' => $atts['title'],
		'text'  => trim( wp_strip_all_tags( do_shortcode( (string) $content ) ) ),
	);

	return '';
}
add_shortcode( 'invisio_goal', 'invisio_sc_goal' );

/**
 * [invisio_goals overline="..." title="..." lead="..."]
 *   [invisio_goal]...[/invisio_goal]
 * [/invisio_goals]
 */
function invisio_sc_goals( $atts, $content = null ) {
	$atts = shortcode_atts(
		array(
			'overline' => '',
			'title'    => '',
			'lead'     => '',
			'columns'  => '2x2',
		),
		$atts,
		'invisio_goals'
	);

	$GLOBALS['invisio_goal_items'] = array();
	do_shortcode( (string) $content );
	$items = $GLOBALS['invisio_goal_items'];
	$GLOBALS['invisio_goal_items'] = array();

	$grid = ( '2x2' === $atts['columns'] ) ? 'goals-grid goals-grid--2x2' : 'goals-grid';

	ob_start();
	?>
	<div class="invisio-constrain">
	<?php
	if ( $atts['overline'] || $atts['title'] || $atts['lead'] ) :
		?>
		<div class="section-header center" style="margin-top: 48px;">
			<?php if ( $atts['overline'] ) : ?>
				<span class="overline"><?php echo esc_html( $atts['overline'] ); ?></span>
			<?php endif; ?>
			<?php if ( $atts['title'] ) : ?>
				<h2 class="headline-large" style="color: var(--md-on-surface);"><?php echo esc_html( $atts['title'] ); ?></h2>
			<?php endif; ?>
			<?php if ( $atts['lead'] ) : ?>
				<p class="body-large"><?php echo esc_html( $atts['lead'] ); ?></p>
			<?php endif; ?>
		</div>
		<?php
	endif;
	?>
	<div class="<?php echo esc_attr( $grid ); ?>">
		<?php foreach ( $items as $item ) : ?>
			<article class="card goal-card">
				<div class="card-content">
					<div class="goal-icon"><span class="material-symbols-rounded"><?php echo esc_html( $item['icon'] ); ?></span></div>
					<div>
						<?php if ( $item['title'] ) : ?>
							<h3 class="title-medium"><?php echo esc_html( $item['title'] ); ?></h3>
						<?php endif; ?>
						<?php if ( $item['text'] ) : ?>
							<p class="body-medium"><?php echo esc_html( $item['text'] ); ?></p>
						<?php endif; ?>
					</div>
				</div>
			</article>
		<?php endforeach; ?>
	</div>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'invisio_goals', 'invisio_sc_goals' );

/**
 * [invisio_page_cta title="..." button="..." url="..."]Body[/invisio_page_cta]
 */
function invisio_sc_cta( $atts, $content = null ) {
	$atts = shortcode_atts(
		array(
			'overline' => '',
			'title'    => "What's the next step?",
			'button'   => 'Get in touch today',
			'url'      => '',
		),
		$atts,
		'invisio_page_cta'
	);

	$url  = $atts['url'] ? $atts['url'] : invisio_contact_url();
	$body = trim( wp_strip_all_tags( do_shortcode( (string) $content ) ) );

	ob_start();
	get_template_part(
		'template-parts/content',
		'cta',
		array(
			'overline' => $atts['overline'],
			'title'    => $atts['title'],
			'body'     => $body ? $body : invisio_mod( 'page_cta_text', 'Reach out to a member of our team to schedule your discovery call.' ),
			'button'   => $atts['button'],
			'url'      => $url,
		)
	);
	return ob_get_clean();
}
add_shortcode( 'invisio_page_cta', 'invisio_sc_cta' );

/**
 * [invisio_page_links primary="Read our approach" primary_url="our-approach" secondary="Meet the team" secondary_url="team"]
 * Mid-page button row (matches philosophy-closing / insights-links in the HTML).
 */
function invisio_sc_page_links( $atts ) {
	$atts = shortcode_atts(
		array(
			'primary'        => '',
			'primary_url'    => '',
			'secondary'      => '',
			'secondary_url'  => '',
		),
		$atts,
		'invisio_page_links'
	);

	$primary_url   = $atts['primary_url'] ? invisio_page_url( $atts['primary_url'] ) : '';
	$secondary_url = $atts['secondary_url'] ? invisio_page_url( $atts['secondary_url'] ) : '';

	// Allow full URLs if they don't look like slugs.
	if ( $atts['primary_url'] && preg_match( '#^(https?:)?//#i', $atts['primary_url'] ) ) {
		$primary_url = $atts['primary_url'];
	}
	if ( $atts['secondary_url'] && preg_match( '#^(https?:)?//#i', $atts['secondary_url'] ) ) {
		$secondary_url = $atts['secondary_url'];
	}

	if ( ! $atts['primary'] && ! $atts['secondary'] ) {
		return '';
	}

	ob_start();
	?>
	<p class="body-large philosophy-closing insights-links invisio-constrain">
		<?php if ( $atts['primary'] ) : ?>
			<a href="<?php echo esc_url( $primary_url ? $primary_url : '#' ); ?>" class="btn btn-filled-tonal"><?php echo esc_html( $atts['primary'] ); ?></a>
		<?php endif; ?>
		<?php if ( $atts['secondary'] ) : ?>
			<a href="<?php echo esc_url( $secondary_url ? $secondary_url : '#' ); ?>" class="btn btn-text"><?php echo esc_html( $atts['secondary'] ); ?></a>
		<?php endif; ?>
	</p>
	<?php
	return trim( ob_get_clean() );
}
add_shortcode( 'invisio_page_links', 'invisio_sc_page_links' );

/**
 * Resolve an image URL from attachment ID, absolute URL, or theme filename.
 *
 * @param string $image Attribute value.
 * @param string $size  Attachment size when using an ID.
 * @return string URL or empty.
 */
function invisio_resolve_image_url( $image, $size = 'large' ) {
	$image = trim( (string) $image );
	if ( '' === $image ) {
		return '';
	}
	if ( ctype_digit( $image ) ) {
		$url = wp_get_attachment_image_url( (int) $image, $size );
		return $url ? $url : '';
	}
	if ( preg_match( '#^(https?:)?//#i', $image ) || 0 === strpos( $image, '/' ) ) {
		return $image;
	}
	return invisio_img( $image );
}

/**
 * [invisio_split image="1787" title="..." text="Para one.||Para two." chips="A, B" cta="Learn more" cta_url="our-approach" flip="0"]
 * Image + copy row. Prefer Text tab / self-closing. flip="1" puts the image on the left.
 */
function invisio_sc_split( $atts ) {
	$atts = shortcode_atts(
		array(
			'image'   => '',
			'flip'    => '0',
			'overline'=> '',
			'title'   => '',
			'text'    => '',
			'chips'   => '',
			'cta'     => '',
			'cta_url' => '',
			'alt'     => '',
		),
		$atts,
		'invisio_split'
	);

	$img_url = invisio_resolve_image_url( $atts['image'], 'large' );
	$body    = invisio_text_attr_to_html( $atts['text'] );
	$chips   = invisio_chips_html( $atts['chips'], true );
	$flip    = ( '1' === (string) $atts['flip'] || 'true' === strtolower( (string) $atts['flip'] ) );

	$cta_url = '';
	if ( $atts['cta_url'] ) {
		if ( preg_match( '#^(https?:)?//#i', $atts['cta_url'] ) ) {
			$cta_url = $atts['cta_url'];
		} else {
			$cta_url = invisio_page_url( $atts['cta_url'] );
		}
	}

	$classes = 'invisio-split invisio-constrain' . ( $flip ? ' invisio-split--flip' : '' );

	ob_start();
	?>
	<div class="<?php echo esc_attr( $classes ); ?>">
		<div class="invisio-split-copy">
			<?php if ( $atts['overline'] ) : ?>
				<span class="overline"><?php echo esc_html( $atts['overline'] ); ?></span>
			<?php endif; ?>
			<?php if ( $atts['title'] ) : ?>
				<h2 class="headline-large" style="color: var(--md-on-surface); font-size: 1.75rem;"><?php echo esc_html( $atts['title'] ); ?></h2>
			<?php endif; ?>
			<?php if ( $body ) : ?>
				<div class="invisio-split-body"><?php echo $body; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
			<?php endif; ?>
			<?php if ( $chips ) : ?>
				<div class="facilitation-methods" style="margin-top: 16px;" aria-label="<?php esc_attr_e( 'Highlights', 'invisio' ); ?>"><?php echo $chips; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
			<?php endif; ?>
			<?php if ( $atts['cta'] ) : ?>
				<p style="margin-top: 24px;">
					<a href="<?php echo esc_url( $cta_url ? $cta_url : '#' ); ?>" class="btn btn-outlined"><?php echo esc_html( $atts['cta'] ); ?></a>
				</p>
			<?php endif; ?>
		</div>
		<?php if ( $img_url ) : ?>
			<img class="invisio-split-photo" src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( $atts['alt'] ? $atts['alt'] : $atts['title'] ); ?>" loading="lazy" width="900" height="675">
		<?php endif; ?>
	</div>
	<?php
	return trim( ob_get_clean() );
}
add_shortcode( 'invisio_split', 'invisio_sc_split' );

/**
 * [invisio_figure image="1922"]
 * Centered full-width figure (e.g. logo strip).
 */
function invisio_sc_figure( $atts ) {
	$atts = shortcode_atts(
		array(
			'image' => '',
			'alt'   => '',
		),
		$atts,
		'invisio_figure'
	);

	$img_url = invisio_resolve_image_url( $atts['image'], 'full' );
	if ( ! $img_url ) {
		return '';
	}

	return '<p class="invisio-figure invisio-constrain"><img src="' . esc_url( $img_url ) . '" alt="' . esc_attr( $atts['alt'] ) . '" loading="lazy"></p>';
}
add_shortcode( 'invisio_figure', 'invisio_sc_figure' );

/**
 * Resolve a team photo from attachment ID, absolute URL, or theme image filename.
 *
 * @param string $image Attribute value.
 * @return string URL or empty.
 */
function invisio_team_image_url( $image ) {
	return invisio_resolve_image_url( $image, 'medium_large' );
}

/**
 * [invisio_team_open]
 * Opens the Team.html profile list band. Pair with [invisio_team_close].
 */
function invisio_sc_team_open() {
	return '<section class="surface-dim team-profiles" id="team"><div class="wrap team-profiles-list">';
}
add_shortcode( 'invisio_team_open', 'invisio_sc_team_open' );

/**
 * [invisio_team_close]
 */
function invisio_sc_team_close() {
	return '</div></section>';
}
add_shortcode( 'invisio_team_close', 'invisio_sc_team_close' );

/**
 * [invisio_team_member name="..." role="..." image="762" email="..." phone="..." linkedin="..."]Bio para one.||Bio para two.[/invisio_team_member]
 *
 * image= accepts a Media Library attachment ID, full URL, or theme filename under assets/images/.
 * Prefer Text tab. Separate bio paragraphs with || .
 */
function invisio_sc_team_member( $atts, $content = null ) {
	$atts = shortcode_atts(
		array(
			'name'     => '',
			'role'     => '',
			'image'    => '',
			'email'    => '',
			'phone'    => '',
			'linkedin' => '',
			'text'     => '',
		),
		$atts,
		'invisio_team_member'
	);

	$name = $atts['name'];
	$role = $atts['role'];
	$img  = invisio_team_image_url( $atts['image'] );
	if ( ! $img && $name ) {
		$img = 'https://ui-avatars.com/api/?name=' . rawurlencode( $name ) . '&background=f79321&color=fff&size=240';
	}

	$raw = trim( (string) $content );
	if ( '' === $raw ) {
		$raw = $atts['text'];
	}
	$raw = trim( html_entity_decode( $raw, ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
	$raw = preg_replace( '#</?p[^>]*>#i', '||', $raw );
	$raw = wp_strip_all_tags( $raw );
	$paras = array_values(
		array_filter(
			array_map( 'trim', preg_split( '/\s*\|\|\s*/', $raw ) )
		)
	);

	$email    = $atts['email'] ? $atts['email'] : '';
	$phone    = $atts['phone'] ? $atts['phone'] : '';
	$linkedin = $atts['linkedin'] ? $atts['linkedin'] : '';
	$has_social = ( $email || $phone || $linkedin );

	ob_start();
	?>
	<article class="team-profile">
		<div class="team-profile-media">
			<?php if ( $img ) : ?>
				<img class="team-profile-photo" src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $name ); ?>" width="120" height="120" loading="lazy">
			<?php endif; ?>
			<?php if ( $has_social ) : ?>
				<div class="team-profile-social">
					<?php if ( $linkedin ) : ?>
						<a href="<?php echo esc_url( $linkedin ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: person name */ __( '%s on LinkedIn', 'invisio' ), $name ) ); ?>"><span class="material-symbols-rounded">link</span></a>
					<?php endif; ?>
					<?php if ( $phone ) : ?>
						<a href="<?php echo esc_url( 'tel:' . preg_replace( '/\s+/', '', $phone ) ); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: person name */ __( 'Call %s', 'invisio' ), $name ) ); ?>"><span class="material-symbols-rounded">call</span></a>
					<?php endif; ?>
					<?php if ( $email ) : ?>
						<a href="<?php echo esc_url( 'mailto:' . $email ); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: person name */ __( 'Email %s', 'invisio' ), $name ) ); ?>"><span class="material-symbols-rounded">mail</span></a>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
		<div class="team-profile-body">
			<h2 class="team-profile-heading">
				<?php if ( $name ) : ?><span class="name"><?php echo esc_html( $name ); ?></span><?php endif; ?>
				<?php if ( $name && $role ) : ?><span class="sep">|</span><?php endif; ?>
				<?php if ( $role ) : ?><span class="role"><?php echo esc_html( $role ); ?></span><?php endif; ?>
			</h2>
			<?php if ( $paras ) : ?>
				<div class="team-profile-bio">
					<?php foreach ( $paras as $para ) : ?>
						<p><?php echo esc_html( $para ); ?></p>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</article>
	<?php
	return trim( ob_get_clean() );
}
add_shortcode( 'invisio_team_member', 'invisio_sc_team_member' );

/**
 * [invisio_contact_channels cf7="c8f1f2f"]
 * Three contact cards (call / chat / form). Pass your Contact Form 7 id via cf7=.
 *
 * @param array       $atts    Attributes.
 * @param string|null $content Optional nested form shortcode (prefer cf7= attribute).
 * @return string
 */
function invisio_sc_contact_channels( $atts, $content = null ) {
	$atts = shortcode_atts(
		array(
			'cf7' => '',
		),
		$atts,
		'invisio_contact_channels'
	);

	if ( $atts['cf7'] ) {
		$GLOBALS['invisio_contact_cf7_id'] = sanitize_text_field( $atts['cf7'] );
	}

	$form = trim( shortcode_unautop( (string) $content ) );
	if ( $form && preg_match( '/\[contact-form-7\b/i', $form ) ) {
		global $shortcode_tags;
		$prev = $shortcode_tags;
		if ( ! empty( $GLOBALS['invisio_all_shortcode_tags'] ) && is_array( $GLOBALS['invisio_all_shortcode_tags'] ) ) {
			$shortcode_tags = $GLOBALS['invisio_all_shortcode_tags'];
		}
		$GLOBALS['invisio_contact_form_html'] = do_shortcode( $form );
		$shortcode_tags = $prev;
	}

	ob_start();
	get_template_part( 'template-parts/sections/section', 'contact-channels' );
	$html = trim( ob_get_clean() );

	unset( $GLOBALS['invisio_contact_form_html'], $GLOBALS['invisio_contact_cf7_id'] );

	return $html;
}
add_shortcode( 'invisio_contact_channels', 'invisio_sc_contact_channels' );

/**
 * Decode editor-escaped HTML and smart quotes from the Visual editor.
 *
 * @param string $content Raw content.
 * @return string
 */
function invisio_unescape_editor_html( $content ) {
	$content = html_entity_decode( (string) $content, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	$content = str_replace(
		array( "\xC2\xA0", '“', '”', '‘', '’', '″', '′' ),
		array( ' ', '"', '"', "'", "'", '"', "'" ),
		$content
	);
	return $content;
}

/**
 * Expand nested shortcodes (e.g. Contact Form 7) even during early Invisio-only expand.
 *
 * @param string $content Inner content.
 * @return string
 */
function invisio_do_nested_shortcodes( $content ) {
	$content = invisio_unescape_editor_html( $content );
	$content = trim( shortcode_unautop( $content ) );
	if ( '' === $content ) {
		return '';
	}

	global $shortcode_tags;
	$prev = $shortcode_tags;
	if ( ! empty( $GLOBALS['invisio_all_shortcode_tags'] ) && is_array( $GLOBALS['invisio_all_shortcode_tags'] ) ) {
		$shortcode_tags = $GLOBALS['invisio_all_shortcode_tags'];
	}
	$html = do_shortcode( $content );
	$shortcode_tags = $prev;

	return $html;
}

/**
 * [invisio_contact_grid]
 *   [invisio_contact_card ...]
 *   [invisio_contact_card ...]
 * [/invisio_contact_grid]
 *
 * Collects nested cards into the grid so they cannot render as full-width stacked siblings.
 *
 * @param array       $atts    Attributes.
 * @param string|null $content Nested card shortcodes.
 * @return string
 */
function invisio_sc_contact_grid( $atts, $content = null ) {
	$GLOBALS['invisio_building_contact_grid'] = true;
	$GLOBALS['invisio_contact_grid_items']    = array();

	$inner = trim( (string) $content );
	$inner = shortcode_unautop( $inner );
	invisio_do_nested_shortcodes( $inner );

	$items = isset( $GLOBALS['invisio_contact_grid_items'] ) ? (array) $GLOBALS['invisio_contact_grid_items'] : array();
	$GLOBALS['invisio_building_contact_grid'] = false;
	unset( $GLOBALS['invisio_contact_grid_items'] );

	return '<section id="contact-channels" class="contact-channels"><div class="wrap contact-grid">' . implode( '', $items ) . '</div></section>';
}
add_shortcode( 'invisio_contact_grid', 'invisio_sc_contact_grid' );

/**
 * [invisio_contact_open]
 * Prefer [invisio_contact_grid]…[/invisio_contact_grid] instead.
 */
function invisio_sc_contact_open() {
	return '<section id="contact-channels"><div class="wrap contact-grid">';
}
add_shortcode( 'invisio_contact_open', 'invisio_sc_contact_open' );

/**
 * [invisio_contact_close]
 */
function invisio_sc_contact_close() {
	return '</div></section>';
}
add_shortcode( 'invisio_contact_close', 'invisio_sc_contact_close' );

/**
 * [invisio_contact_card title="Call us now!" phones="+353 45 900810|+353 45 900812"]
 * [invisio_contact_card title="Chat with us" id="chat" text="Para one.||Para two."]
 * [invisio_contact_card title="Schedule a call" id="contact-form" text="Intro." cf7="c8f1f2f"]
 *
 * Prefer attributes (self-closing). Do not put HTML between tags — the Visual editor escapes it.
 *
 * @param array       $atts    Attributes.
 * @param string|null $content Optional body (avoid if possible).
 * @return string
 */
function invisio_sc_contact_card( $atts, $content = null ) {
	$atts = shortcode_atts(
		array(
			'title'  => '',
			'id'     => '',
			'phones' => '',
			'text'   => '',
			'cf7'    => '',
		),
		$atts,
		'invisio_contact_card'
	);

	$body = '';

	// Phone list from phones="a|b" or phones="a, b"
	$phones = array_filter(
		array_map(
			'trim',
			preg_split( '/\s*[|,]\s*/', (string) $atts['phones'] )
		)
	);
	if ( $phones ) {
		$body .= '<ul class="tel-list">';
		foreach ( $phones as $phone ) {
			$tel   = preg_replace( '/[^\d+]/', '', $phone );
			$body .= '<li><a href="tel:' . esc_attr( $tel ) . '">' . esc_html( $phone ) . '</a></li>';
		}
		$body .= '</ul>';
	}

	// Paragraphs from text="one.||two."
	if ( $atts['text'] ) {
		$parts = preg_split( '/\s*\|\|\s*/', invisio_unescape_editor_html( $atts['text'] ) );
		foreach ( $parts as $part ) {
			$part = trim( $part );
			if ( '' === $part ) {
				continue;
			}
			$body .= '<p class="body-medium">' . esc_html( $part ) . '</p>';
		}
	}

	// Contact Form 7 by id
	if ( $atts['cf7'] ) {
		$GLOBALS['invisio_contact_cf7_id'] = sanitize_text_field( $atts['cf7'] );
		$body                             .= invisio_get_contact_form_html();
		unset( $GLOBALS['invisio_contact_cf7_id'], $GLOBALS['invisio_contact_form_html'] );
	}

	// Optional enclosing content (decode if Visual editor escaped HTML)
	$inner = invisio_do_nested_shortcodes( (string) $content );
	if ( $inner && ! preg_match( '#^(\s*<p>\s*(?:&nbsp;)?\s*</p>\s*)+$#i', $inner ) ) {
		$body .= $inner;
	}

	$id_attr = $atts['id'] ? ' id="' . esc_attr( $atts['id'] ) . '"' : '';

	ob_start();
	?>
	<article class="card contact-card"<?php echo $id_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><div class="card-content"><?php if ( $atts['title'] ) : ?><h2 class="title-large"><?php echo esc_html( $atts['title'] ); ?></h2><?php endif; ?><?php echo $body; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div></article>
	<?php
	$html = trim( ob_get_clean() );

	// When building [invisio_contact_grid], collect cards and output nothing here.
	if ( ! empty( $GLOBALS['invisio_building_contact_grid'] ) ) {
		if ( ! isset( $GLOBALS['invisio_contact_grid_items'] ) || ! is_array( $GLOBALS['invisio_contact_grid_items'] ) ) {
			$GLOBALS['invisio_contact_grid_items'] = array();
		}
		$GLOBALS['invisio_contact_grid_items'][] = $html;
		return '';
	}

	return $html;
}
add_shortcode( 'invisio_contact_card', 'invisio_sc_contact_card' );

/**
 * [invisio_resources]…[/invisio_resources]
 * Outer surface band for Resources.html layout.
 *
 * @param array       $atts    Attributes.
 * @param string|null $content Nested resource shortcodes.
 * @return string
 */
function invisio_sc_resources( $atts, $content = null ) {
	$inner = invisio_do_nested_shortcodes( (string) $content );
	$inner = preg_replace( '#<p>\s*(?:&nbsp;)?\s*</p>#i', '', $inner );
	return '<section class="surface-dim resources-main"><div class="wrap">' . $inner . '</div></section>';
}
add_shortcode( 'invisio_resources', 'invisio_sc_resources' );

/**
 * [invisio_brochure_grid title="Brochures" id="brochures"]
 *   [invisio_brochure ...]
 * [/invisio_brochure_grid]
 *
 * @param array       $atts    Attributes.
 * @param string|null $content Nested brochure shortcodes.
 * @return string
 */
function invisio_sc_brochure_grid( $atts, $content = null ) {
	$atts = shortcode_atts(
		array(
			'title' => 'Brochures',
			'id'    => 'brochures',
		),
		$atts,
		'invisio_brochure_grid'
	);

	$GLOBALS['invisio_building_brochure_grid'] = true;
	$GLOBALS['invisio_brochure_items']         = array();
	invisio_do_nested_shortcodes( (string) $content );
	$items = isset( $GLOBALS['invisio_brochure_items'] ) ? (array) $GLOBALS['invisio_brochure_items'] : array();
	$GLOBALS['invisio_building_brochure_grid'] = false;
	unset( $GLOBALS['invisio_brochure_items'] );

	$id_attr = $atts['id'] ? ' id="' . esc_attr( $atts['id'] ) . '"' : '';

	return '<div class="resources-section"' . $id_attr . '>' .
		'<h2 class="resources-section-title">' . esc_html( $atts['title'] ) . '</h2>' .
		'<div class="brochure-grid">' . implode( '', $items ) . '</div>' .
		'</div>';
}
add_shortcode( 'invisio_brochure_grid', 'invisio_sc_brochure_grid' );

/**
 * [invisio_brochure title="Introducing Invisio" image="1579" url="https://..."]
 *
 * @param array $atts Attributes.
 * @return string
 */
function invisio_sc_brochure( $atts ) {
	$atts = shortcode_atts(
		array(
			'title' => '',
			'image' => '',
			'url'   => '#',
		),
		$atts,
		'invisio_brochure'
	);

	$img = invisio_team_image_url( $atts['image'] );
	$url = $atts['url'] ? $atts['url'] : '#';

	ob_start();
	?>
	<a class="brochure-item" href="<?php echo esc_url( $url ); ?>"<?php echo ( $url && '#' !== $url ) ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>>
		<?php if ( $img ) : ?>
			<img class="brochure-cover" src="<?php echo esc_url( $img ); ?>" alt="" width="180" height="240" loading="lazy">
		<?php endif; ?>
		<span class="brochure-title"><?php echo esc_html( $atts['title'] ); ?></span>
	</a>
	<?php
	$html = trim( ob_get_clean() );

	if ( ! empty( $GLOBALS['invisio_building_brochure_grid'] ) ) {
		$GLOBALS['invisio_brochure_items'][] = $html;
		return '';
	}
	return $html;
}
add_shortcode( 'invisio_brochure', 'invisio_sc_brochure' );

/**
 * [invisio_article_grid title="Articles" id="articles"]
 *   [invisio_article ...]
 * [/invisio_article_grid]
 *
 * @param array       $atts    Attributes.
 * @param string|null $content Nested article shortcodes.
 * @return string
 */
function invisio_sc_article_grid( $atts, $content = null ) {
	$atts = shortcode_atts(
		array(
			'title' => 'Articles',
			'id'    => 'articles',
		),
		$atts,
		'invisio_article_grid'
	);

	$GLOBALS['invisio_building_article_grid'] = true;
	$GLOBALS['invisio_article_items']         = array();
	invisio_do_nested_shortcodes( (string) $content );
	$items = isset( $GLOBALS['invisio_article_items'] ) ? (array) $GLOBALS['invisio_article_items'] : array();
	$GLOBALS['invisio_building_article_grid'] = false;
	unset( $GLOBALS['invisio_article_items'] );

	$id_attr = $atts['id'] ? ' id="' . esc_attr( $atts['id'] ) . '"' : '';

	return '<div class="resources-section"' . $id_attr . '>' .
		'<h2 class="resources-section-title">' . esc_html( $atts['title'] ) . '</h2>' .
		'<div class="article-grid">' . implode( '', $items ) . '</div>' .
		'</div>';
}
add_shortcode( 'invisio_article_grid', 'invisio_sc_article_grid' );

/**
 * [invisio_article title="..." image="1564" url="..." author="Louise McNamara" foot="Full foot link text"]
 *
 * @param array $atts Attributes.
 * @return string
 */
function invisio_sc_article( $atts ) {
	$atts = shortcode_atts(
		array(
			'title'  => '',
			'image'  => '',
			'url'    => '#',
			'author' => '',
			'foot'   => '',
			'excerpt'=> '',
		),
		$atts,
		'invisio_article'
	);

	$img  = invisio_team_image_url( $atts['image'] );
	$url  = $atts['url'] ? $atts['url'] : '#';
	$foot = $atts['foot'] ? $atts['foot'] : $atts['title'];
	if ( $atts['author'] && false === stripos( $foot, $atts['author'] ) ) {
		$foot = $atts['title'] . ' by ' . $atts['author'];
	}

	$author_img = '';
	if ( $atts['author'] ) {
		$author_img = 'https://ui-avatars.com/api/?name=' . rawurlencode( $atts['author'] ) . '&background=f79321&color=fff&size=64';
	}

	ob_start();
	?>
	<article class="resource-article">
		<a class="resource-article-card" href="<?php echo esc_url( $url ); ?>"<?php echo ( $url && '#' !== $url ) ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>>
			<?php if ( $img ) : ?>
				<img class="resource-article-img" src="<?php echo esc_url( $img ); ?>" alt="" width="400" height="225" loading="lazy">
			<?php endif; ?>
			<div class="resource-article-banner">
				<span class="resource-article-label"><?php esc_html_e( 'Article', 'invisio' ); ?></span>
				<h3 class="resource-article-heading"><?php echo esc_html( $atts['title'] ); ?></h3>
			</div>
			<div class="resource-article-body">
				<?php if ( $atts['author'] ) : ?>
					<div class="resource-article-author">
						<?php if ( $author_img ) : ?>
							<img src="<?php echo esc_url( $author_img ); ?>" alt="" width="40" height="40" loading="lazy">
						<?php endif; ?>
						<span><?php echo esc_html( $atts['author'] ); ?></span>
					</div>
				<?php endif; ?>
				<?php if ( $atts['excerpt'] ) : ?>
					<p class="resource-article-excerpt"><?php echo esc_html( $atts['excerpt'] ); ?></p>
				<?php endif; ?>
			</div>
		</a>
		<p class="resource-article-foot"><a href="<?php echo esc_url( $url ); ?>"<?php echo ( $url && '#' !== $url ) ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>><?php echo esc_html( $foot ); ?></a></p>
	</article>
	<?php
	$html = trim( ob_get_clean() );

	if ( ! empty( $GLOBALS['invisio_building_article_grid'] ) ) {
		$GLOBALS['invisio_article_items'][] = $html;
		return '';
	}
	return $html;
}
add_shortcode( 'invisio_article', 'invisio_sc_article' );

/**
 * [invisio_resources_notice]
 * Copyright / reuse notice under the grids.
 *
 * @param array       $atts    Attributes.
 * @param string|null $content Optional custom notice (paragraphs with ||).
 * @return string
 */
function invisio_sc_resources_notice( $atts, $content = null ) {
	$raw = trim( (string) $content );
	if ( '' === $raw ) {
		$paras = array(
			'This content is copyright of Invisio Limited - © Invisio Limited. All rights reserved.',
			'Any redistribution or reproduction of part or all of the contents in any form is prohibited other than printing or downloading extracts for personal and non-commercial use, or copying to individual third parties for their personal use if you acknowledge the website as the source.',
			'You may not, except with our express written permission, distribute or commercially exploit the content, or transmit or store it in any other website or electronic retrieval system.',
		);
	} else {
		$paras = array_filter( array_map( 'trim', preg_split( '/\s*\|\|\s*/', wp_strip_all_tags( invisio_unescape_editor_html( $raw ) ) ) ) );
	}

	ob_start();
	?>
	<aside class="resources-notice" aria-label="<?php esc_attr_e( 'Copyright notice', 'invisio' ); ?>">
		<span class="material-symbols-rounded resources-notice-icon" aria-hidden="true">info</span>
		<div>
			<?php foreach ( $paras as $i => $para ) : ?>
				<p><?php echo 0 === $i ? '<strong>' . esc_html__( 'Please note:', 'invisio' ) . '</strong> ' : ''; ?><?php echo esc_html( $para ); ?></p>
			<?php endforeach; ?>
		</div>
	</aside>
	<?php
	return trim( ob_get_clean() );
}
add_shortcode( 'invisio_resources_notice', 'invisio_sc_resources_notice' );

/**
 * [invisio_prose]Freeform paragraphs / lists[/invisio_prose]
 */
function invisio_sc_prose( $atts, $content = null ) {
	return '<div class="page-prose">' . invisio_component_content( (string) $content ) . '</div>';
}
add_shortcode( 'invisio_prose', 'invisio_sc_prose' );

/**
 * Facilitation starter markup for the editor.
 *
 * @return string
 */
function invisio_facilitation_editable_markup() {
	return <<<'MARKUP'
[invisio_page_hero title="Facilitation Services" text="We design and manage the process so your group can focus on the conversation and reach clear outcomes."]

[invisio_section_open surface="dim"]

[invisio_intro overline="Facilitation"]Invisio facilitators help groups have productive conversations, reach agreement, and leave with agreed action plans. We hold the process; you own the content.[/invisio_intro]

[invisio_feature icon="forum" title="Our facilitation style" chips="ToP, World Café, Open Space, And more" text="We keep a clear line of thought around the questions that matter. All opinions count; we protect ideas that might otherwise be lost and help groups explore them fully.||We bring engagement, relationships, disruption, action, and impact to every event — matching the approach to your objectives."]

[invisio_goals overline="The framework" title="Every session includes" lead="Whether two hours or two days, our facilitated events follow four essential phases."]
[invisio_goal icon="door_open" title="Opening"]Set focus, build psychological safety, and align the group on the task at hand.[/invisio_goal]
[invisio_goal icon="call_split" title="Divergence"]Explore options, widen thinking, and surface ideas before decisions are made.[/invisio_goal]
[invisio_goal icon="merge" title="Convergence"]Facilitate decisions, priorities, and commitments the group can stand behind.[/invisio_goal]
[invisio_goal icon="task_alt" title="Closing"]Wrap up loose ends and inspire clear next steps and ownership to act.[/invisio_goal]
[/invisio_goals]

[invisio_section_close]

[invisio_page_cta title="What's the next step?" button="Get in touch today"]Reach out to a member of our team to schedule your discovery call.[/invisio_page_cta]
MARKUP;
}

/**
 * Register editable component patterns.
 */
function invisio_register_component_patterns() {
	if ( ! function_exists( 'register_block_pattern' ) ) {
		return;
	}

	register_block_pattern_category(
		'invisio-components',
		array( 'label' => __( 'Invisio Components', 'invisio' ) )
	);

	$fac = invisio_facilitation_editable_markup();
	register_block_pattern(
		'invisio/facilitation-editable',
		array(
			'title'       => __( 'Facilitation page (editable text)', 'invisio' ),
			'description' => __( 'Full Facilitation layout. Edit the words between the shortcode tags.', 'invisio' ),
			'categories'  => array( 'invisio-components', 'invisio-service' ),
			'content'     => '<!-- wp:freeform -->' . $fac . '<!-- /wp:freeform -->',
		)
	);

	$starters = array(
		'hero'    => array(
			__( 'Component: Hero', 'invisio' ),
			'[invisio_page_hero title="Your page title" text="Add your lead sentence here."]',
		),
		'feature' => array(
			__( 'Component: Feature card', 'invisio' ),
			'[invisio_feature icon="forum" title="Card title" chips="Chip one, Chip two" text="Add your first paragraph here.||Add your second paragraph here."]',
		),
		'goals'   => array(
			__( 'Component: Goals / cards grid', 'invisio' ),
			'[invisio_goals overline="Overline" title="Section title" lead="Optional lead."]' . "\n" .
			'[invisio_goal icon="door_open" title="Card one"]Card text.[/invisio_goal]' . "\n" .
			'[invisio_goal icon="bolt" title="Card two"]Card text.[/invisio_goal]' . "\n" .
			'[/invisio_goals]',
		),
		'cta'     => array(
			__( 'Component: CTA band', 'invisio' ),
			'[invisio_page_cta title="What\'s the next step?" button="Get in touch today"]Reach out to a member of our team.[/invisio_page_cta]',
		),
		'band'    => array(
			__( 'Component: Content band', 'invisio' ),
			'[invisio_section_open surface="dim"]' . "\n" .
			'[invisio_intro overline="Section" title="Headline"]Intro text.[/invisio_intro]' . "\n" .
			'[invisio_section_close]',
		),
	);

	foreach ( $starters as $id => $pair ) {
		register_block_pattern(
			'invisio/component-' . $id,
			array(
				'title'       => $pair[0],
				'description' => __( 'Reusable styled component — edit text between the tags.', 'invisio' ),
				'categories'  => array( 'invisio-components' ),
				'content'     => '<!-- wp:freeform -->' . $pair[1] . '<!-- /wp:freeform -->',
			)
		);
	}
}
add_action( 'init', 'invisio_register_component_patterns' );
