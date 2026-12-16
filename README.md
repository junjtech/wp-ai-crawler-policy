# WP AI Crawler Policy

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE)
[![PHP](https://img.shields.io/badge/PHP-%3E%3D7.4-777BB4.svg)](https://www.php.net/)
[![WordPress](https://img.shields.io/badge/WordPress-MU--Plugin%20%7C%20Plugin-21759B.svg)](https://wordpress.org/)

> **A zero-bloat WordPress plugin / MU-Plugin that explicitly declares `robots.txt` policies for 16 major AI search & LLM crawlers without breaking existing SEO rules.**
>
> **轻量级 WordPress 插件 / MU-Plugin：在虚拟 `robots.txt` 中显式声明 16 个主流 AI 搜索与大模型爬虫的抓取范围，面向 SEO 与 GEO（生成式引擎优化）工程落地，零前端开销、不破坏现有规则。**

---

## Why This Exists / 为什么做这个插件

Many WordPress sites face two opposite mistakes when dealing with AI crawlers (`GPTBot`, `OAI-SearchBot`, `ClaudeBot`, `PerplexityBot`, `DeepSeekBot`, etc.):

1. Leaving `robots.txt` ambiguous when tightening default rules later, accidentally blocking search/citation AI bots; or
2. Blocking all AI crawlers indiscriminately instead of solving the real root cause of high CPU usage (**uncached dynamic PHP requests**).

`WP AI Crawler Policy` takes a clean engineering approach:
- Appends explicit `User-agent` blocks for **16 mainstream AI crawlers** via WordPress's native `robots_txt` filter;
- Preserves all existing `User-agent: *` and `Sitemap:` declarations from WordPress core or SEO plugins;
- Automatically respects WordPress's *"Discourage search engines from indexing this site"* (`$public === false`) setting;
- Auto-detects `/llms.txt` at site root and appends a clean discovery reference comment;
- Fully customizable via WordPress filter hooks — **zero database tables, zero options, zero frontend assets**.

---

## Covered AI Crawlers (Default 16 UAs)

| Ecosystem | User-Agents |
|---|---|
| OpenAI / ChatGPT | `GPTBot`, `OAI-SearchBot`, `ChatGPT-User` |
| Anthropic / Claude | `ClaudeBot`, `Claude-Web`, `anthropic-ai` |
| Perplexity | `PerplexityBot`, `Perplexity-User` |
| Google AI | `Google-Extended`, `GoogleOther` |
| DeepSeek | `DeepSeekBot` |
| Apple / Meta / Amazon / CommonCrawl / DuckDuckGo | `Applebot-Extended`, `meta-externalagent`, `Amazonbot`, `CCBot`, `DuckAssistBot` |

---

## Installation / 安装方式

### Option 1: MU-Plugin (Recommended / 推荐)

Download `wp-ai-crawler-policy.php` and place it directly into:

```text
wp-content/mu-plugins/wp-ai-crawler-policy.php
```

It loads automatically without needing activation in the WordPress admin.

### Option 2: Standard WordPress Plugin

1. Create `wp-content/plugins/wp-ai-crawler-policy/` and copy `wp-ai-crawler-policy.php` inside.
2. Activate **WP AI Crawler Policy** in **WP Admin → Plugins**.

### Verify / 验证

Visit `https://your-domain.com/robots.txt` (clear page/CDN cache if cached) and confirm the 16 AI `User-agent` blocks appear at the bottom while preserving your `Sitemap:` line.

---

## Customization Hooks / 扩展钩子

### Customize the AI crawler list (`wpacp_ai_crawler_agents`)

```php
add_filter( 'wpacp_ai_crawler_agents', function ( array $agents ): array {
    // Example: remove CCBot, add Bytespider
    $agents = array_diff( $agents, array( 'CCBot' ) );
    $agents[] = 'Bytespider';
    return $agents;
} );
```

### Customize disallowed paths (`wpacp_disallow_paths`)

```php
add_filter( 'wpacp_disallow_paths', function ( array $paths ): array {
    $paths[] = '/login/';
    $paths[] = '/?s=';
    return $paths;
} );
```

---

## Engineering Boundaries / 工程边界声明

- **Explicit `Allow` ≠ guaranteed citation**: Allowing AI crawlers removes crawl barriers, but whether an AI search engine indexes or cites your pages depends on page quality, entity clarity, structured data, and third-party authority.
- **Pair with static page caching**: If AI crawlers spike your WordPress CPU, enable full-page static caching (Nginx FastCGI cache / CDN / static cache plugin) so crawler requests hit static HTML instead of PHP + MySQL.
- **No rate limiting inside PHP**: Rate-limiting abusive scrapers belongs in Nginx or WAF, not WordPress PHP.

For a deeper technical breakdown on layered AI crawler governance for WordPress sites, see:
- [WordPress 外贸独立站被 AI 爬虫刷爆 CPU：一刀切屏蔽还是分层治理做 GEO？](https://www.junj.cn/wordpress-ai-crawlers-block-or-geo/)

---

## Maintainer / 维护团队

Maintained by **温州隽杰信息科技有限公司（隽杰科技 / Junj Technology）** — a Wenzhou-based digital engineering & marketing team focused on B2B manufacturing global growth, custom WordPress export websites, Google SEO, Google Ads, and GEO (Generative Engine Optimization).

- Official Website / 官网: https://www.junj.cn/
- GEO Engineering & Service / GEO 服务与实践: https://www.junj.cn/service/geo/
- Technical SEO / 谷歌 SEO 服务: https://www.junj.cn/service/seo/

## License

MIT License — see [LICENSE](LICENSE).
