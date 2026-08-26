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

	$content = invisio_reassemble_enclosing_shortcodes( $content );
	$content = invisio_fix_component_shortcodes( $content );

	global $shortcode_tags;
	$all = $shortcode_tags;
	$shortcode_tags = array();
	foreach ( $all as $tag => $callback ) {
		if ( 0 === strpos( $tag, 'invisio_' ) ) {
			$shortcode_tags[ $tag ] = $callback;
		}
	}
	$content = do_shortcode( $content );
	$shortcode_tags = $all;

	return $content;
}
add_filter( 'the_content', 'invisio_expand_shortcodes_early', 8 );

/**
 * Parse chips attribute or CSV content into chip HTML.