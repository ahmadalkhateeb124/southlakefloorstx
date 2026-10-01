<?php
// Dynamic robots.txt — points crawlers at our sitemap.
// Stop PHP from attaching session cookies / no-cache headers.
if (session_status() === PHP_SESSION_ACTIVE) {
    session_write_close();
}
header_remove('Set-Cookie');
header_remove('Pragma');
header_remove('Expires');

header('Content-Type: text/plain; charset=utf-8');
header('Cache-Control: public, max-age=86400');

$site = rtrim($base_url ?? '/', '/') . '/';

// --- Default rule ---------------------------------------------------
echo "User-agent: *\n";
echo "Allow: /\n";
echo "Disallow: /admin/\n";
echo "Disallow: /sql/\n";
echo "Disallow: /inc/\n";
echo "Disallow: /parts/\n";
echo "Disallow: /sendemail\n";
echo "Disallow: /free-quote\n";
echo "Disallow: /submit-review\n";
# Block thin/duplicate query-param URLs (blog search, filters, pagination).
echo "Disallow: /*?q=\n";
echo "Disallow: /*?cat=\n";
echo "Disallow: /*?pg=\n";
echo "Disallow: /*&q=\n";
echo "Disallow: /*&cat=\n";
echo "Disallow: /*&pg=\n";
echo "\n";

// --- Explicit allowlist for AI / LLM crawlers (GEO) -----------------
// Listing them by name signals intent and avoids ambiguity. Same path
// rules apply — public content is allowed, admin/utility paths blocked.
$aiAgents = [
    'GPTBot',          // OpenAI (ChatGPT)
    'OAI-SearchBot',   // OpenAI search
    'ChatGPT-User',    // ChatGPT user actions
    'ClaudeBot',       // Anthropic
    'Claude-Web',      // Anthropic legacy
    'anthropic-ai',    // Anthropic legacy
    'PerplexityBot',   // Perplexity
    'Perplexity-User', // Perplexity user actions
    'Google-Extended', // Google Bard / AI Overview training
    'GoogleOther',     // Google misc agents
    'Applebot-Extended', // Apple Intelligence
    'Bingbot',         // Bing + Copilot use this
    'CCBot',           // Common Crawl (powers many LLMs)
    'Diffbot',
    'Bytespider',      // ByteDance
    'Amazonbot',       // Amazon
    'DuckAssistBot',   // DuckDuckGo AI
    'Meta-ExternalAgent', // Meta AI
    'Meta-ExternalFetcher',
    'cohere-ai',       // Cohere
    'YouBot',          // You.com
    'Mistral-Bot',     // Mistral
];
foreach ($aiAgents as $ua) {
    echo "User-agent: {$ua}\n";
    echo "Allow: /\n";
    echo "Disallow: /admin/\n";
    echo "Disallow: /sql/\n";
    echo "Disallow: /inc/\n";
    echo "Disallow: /parts/\n";
    echo "Disallow: /sendemail\n";
    echo "Disallow: /free-quote\n";
    echo "Disallow: /submit-review\n";
    echo "\n";
}

// --- Discovery feeds ------------------------------------------------
echo "Sitemap: {$site}sitemap.xml\n";
echo "# LLM-friendly site summary (https://llmstxt.org/):\n";
echo "# {$site}llms.txt\n";
