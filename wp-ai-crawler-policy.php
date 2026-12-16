<?php
/**
 * Plugin Name: WP AI Crawler Policy
 * Plugin URI:  https://github.com/junjtech/wp-ai-crawler-policy
 * Description: Explicitly declares robots.txt Allow/Disallow rules for 16 major AI search & LLM crawlers (GPTBot, OAI-SearchBot, ClaudeBot, PerplexityBot, DeepSeekBot, Google-Extended, etc.) without breaking default WordPress robots.txt rules.
 * Version:     1.0.0
 * Requires PHP: 7.4
 * Author:      Junj Technology (隽杰科技)
 * Author URI:  https://www.junj.cn/
 * License:     MIT
 * License URI: https://opensource.org/licenses/MIT
 *
 * Installation:
 * - Drop this single file into `wp-content/mu-plugins/` (auto-loads without activation), OR
 * - Install in `wp-content/plugins/wp-ai-crawler-policy/` and activate from the Plugins screen.
 *
 * Engineering boundaries:
 * - Explicit `Allow: /` does not guarantee indexing or AI citation; each AI platform decides independently.
 * - Google Web Search does not use `llms.txt`; `llms.txt` serves AI assistants and automated tooling.
 * - This plugin does not rate-limit or block crawlers; handle high-frequency scraping at Nginx/WAF + full-page static cache layers.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default list of AI search, citation, and model crawlers to declare explicitly in robots.txt.
 *
 * @return string[]
 */
function wpacp_ai_crawler_agents(): array {
	$agents = array(
		'GPTBot',
		'OAI-SearchBot',
		'ChatGPT-User',
		'ClaudeBot',
		'Claude-Web',
		'anthropic-ai',
		'PerplexityBot',
		'Perplexity-User',
		'Google-Extended',
		'GoogleOther',
		'Applebot-Extended',
		'CCBot',
		'DeepSeekBot',
		'Amazonbot',
		'meta-externalagent',
		'DuckAssistBot',
	);

	return array_values( array_unique( array_filter( (array) apply_filters( 'wpacp_ai_crawler_agents', $agents ) ) ) );
}

/**
 * Paths disallowed for declared AI crawlers.
 *
 * @return string[]
 */
function wpacp_disallow_paths(): array {
	$paths = array(
		'/wp-admin/',
	);

	return array_values( array_unique( array_filter( (array) apply_filters( 'wpacp_disallow_paths', $paths ) ) ) );
}

/**
 * Append explicit AI crawler blocks to WordPress virtual robots.txt.
 *
 * Appends cleanly without parsing or mutating existing rules from WordPress core or SEO plugins.
 *
 * @param string $output Existing robots.txt content.
 * @param bool   $public Whether the site is marked public (Search Engine Visibility unchecked).
 * @return string
 */
function wpacp_append_ai_crawler_rules( $output, $public ) {
	if ( ! $public ) {
		return $output;
	}

	$agents   = wpacp_ai_crawler_agents();
	$disallow = wpacp_disallow_paths();

	if ( empty( $agents ) ) {
		return $output;
	}

	$disallow_lines = array();
	foreach ( $disallow as $path ) {
		$disallow_lines[] = 'Disallow: ' . $path;
	}
	$disallow_block = implode( "\n", $disallow_lines );

	$blocks = array();
	foreach ( $agents as $agent ) {
		$block = "User-agent: {$agent}\nAllow: /";
		if ( '' !== $disallow_block ) {
			$block .= "\n" . $disallow_block;
		}
		$blocks[] = $block;
	}

	$extra = "\n\n# AI crawlers: explicit allow, admin paths excluded (via WP AI Crawler Policy)\n" . implode( "\n\n", $blocks ) . "\n";

	// If the site root contains an llms.txt file, include a helpful reference comment.
	if ( defined( 'ABSPATH' ) && is_file( ABSPATH . 'llms.txt' ) ) {
		$extra .= "\n# LLMs discovery file: " . home_url( '/llms.txt' ) . "\n";
	}

	return rtrim( (string) $output ) . $extra;
}
add_filter( 'robots_txt', 'wpacp_append_ai_crawler_rules', 20, 2 );
