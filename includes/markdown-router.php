<?php
/**
 * BusinessDoctor — Universal Central Markdown Router
 * Serves machine-readable, raw Markdown representations for any eligible public page
 * whenever .md is appended to the URL or requested via clean / central endpoints.
 */

declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/seo-sync.php';

class MarkdownRouter
{
    /**
     * Main dispatch entry point
     */
    public static function handleRequest(?string $requestUri = null): void
    {
        $uri = $requestUri ?? ($_SERVER['REQUEST_URI'] ?? '/');
        $parsedUrl = parse_url($uri);
        $path = $parsedUrl['path'] ?? '/';

        // Parse query string parameters into an associative array
        $queryParams = [];
        if (!empty($parsedUrl['query'])) {
            parse_str($parsedUrl['query'], $queryParams);
        }
        // Merge with $_GET to support both internal rewrites and external queries
        $params = array_merge($_GET, $queryParams);

        // Security Check 1: Directory traversal protection
        if (str_contains($path, '..') || str_contains($path, '\\')) {
            self::sendNotFound("Invalid path traversal sequence detected.");
        }

        // Security Check 2: Strictly block private and administrative namespaces
        if (preg_match('#^/(?:admin|database|scratch|includes|api)(?:/|$)#i', $path)) {
            self::sendNotFound("Access denied: Administrative and internal endpoints cannot be rendered as Markdown.");
        }

        // Handle direct discovery files: llms.txt, sitemap.xml
        if ($path === '/llms.txt') {
            $physicalLlms = ROOT_PATH . '/llms.txt';
            $content = (file_exists($physicalLlms) && is_file($physicalLlms))
                ? (string)file_get_contents($physicalLlms)
                : SeoSyncEngine::generateLlmsTxt();
            header("Content-Type: text/plain; charset=UTF-8");
            header("Cache-Control: no-cache, no-store, must-revalidate, max-age=0");
            header("Pragma: no-cache");
            header("Expires: 0");
            header("Access-Control-Allow-Origin: *");
            echo $content;
            exit;
        }

        if ($path === '/sitemap.xml') {
            $content = SeoSyncEngine::generateSitemapXml();
            header("Content-Type: application/xml; charset=UTF-8");
            header("Cache-Control: no-cache, no-store, must-revalidate, max-age=0");
            header("Pragma: no-cache");
            header("Expires: 0");
            echo $content;
            exit;
        }
        // Determine if this is a Markdown request
        $isMarkdownRequest = false;
        $cleanRoute = $path;

        if ($path === '/.md' || $path === '.md') {
            $isMarkdownRequest = true;
            $cleanRoute = '/';
        } elseif (str_ends_with($path, '.md')) {
            $isMarkdownRequest = true;
            $cleanRoute = substr($path, 0, -3);
        } elseif (str_starts_with($path, '/md/') && str_ends_with($path, '.md')) {
            $isMarkdownRequest = true;
        }

        if (!$isMarkdownRequest) {
            // Not a markdown request; return to allow normal pipeline to continue if included
            return;
        }

        // Normalize clean route
        $cleanRoute = ($cleanRoute !== '/') ? rtrim($cleanRoute, '/') : '/';

        // Block retired, index, .php.md, hidden dotfiles, and non-md-folder requests
        if ($cleanRoute === '/md' || $cleanRoute === '/md/index' || $cleanRoute === '/llms' || $path === '/llms.md'
            || $cleanRoute === '/home' || $cleanRoute === '/' || $cleanRoute === '/index' || $path === '/home.md'
            || $path === '/md/home.md' || $path === '/.md' || str_ends_with($cleanRoute, '.php')
            || str_contains($path, '/.')) {
            self::sendNotFound("The requested Markdown document does not exist.");
        }

        // ----------------------------------------------------
        // 1. Direct /md/... Physical Files ONLY (Strict md/ Folder Match)
        // ----------------------------------------------------
        if (str_starts_with($path, '/md/')) {
            $subPath = ltrim(substr($path, 4), '/');
            if ($subPath === '' || $subPath === 'index.md' || $subPath === 'home.md' || !str_ends_with($subPath, '.md')) {
                self::sendNotFound("The requested Markdown document does not exist.");
            }
            $physicalFile = ROOT_PATH . '/md/' . $subPath;
            if (file_exists($physicalFile) && is_file($physicalFile)) {
                self::sendResponse(file_get_contents($physicalFile));
            }
            self::sendNotFound("The requested Markdown document '{$path}' does not exist in the md/ folder.");
        }

        // ----------------------------------------------------
        // 2. Clean Canonical URLs Mapped Strictly to Physical Files in md/
        //    No dynamic fallback generation, no legacy aliases, no files outside md/
        // ----------------------------------------------------

        // A. Blog article: /blog/{slug}.md -> md/insights/{slug}.md (or md/blog/{slug}.md)
        if (preg_match('#^/blog/([a-zA-Z0-9_-]+)$#', $cleanRoute, $m)) {
            $slug = $m[1];
            foreach (['/md/insights/' . $slug . '.md', '/md/blog/' . $slug . '.md'] as $relCandidate) {
                $candidate = ROOT_PATH . $relCandidate;
                if (file_exists($candidate) && is_file($candidate)) {
                    self::sendResponse(file_get_contents($candidate));
                }
            }
            self::sendNotFound("The requested Markdown document '{$path}' does not exist in the md/ folder.");
        }

        // B. Case study detail: /case-studies/{slug}.md -> md/case-studies/{slug}.md
        if (preg_match('#^/case-studies/([a-zA-Z0-9_-]+)$#', $cleanRoute, $m)) {
            $candidate = ROOT_PATH . '/md/case-studies/' . $m[1] . '.md';
            if (file_exists($candidate) && is_file($candidate)) {
                self::sendResponse(file_get_contents($candidate));
            }
            self::sendNotFound("The requested Markdown document '{$path}' does not exist in the md/ folder.");
        }

        // B2. Service pages: /service/{page-name}.md -> md/services/{page-name}.md
        //     Services overview: /service/digital-marketing-company-in-india.md -> md/services.md
        if (preg_match('#^/service/([a-zA-Z0-9_-]+)$#', $cleanRoute, $m)) {
            $candidate = $m[1] === 'digital-marketing-company-in-india'
                ? ROOT_PATH . '/md/services.md'
                : ROOT_PATH . '/md/services/' . $m[1] . '.md';
            if (file_exists($candidate) && is_file($candidate)) {
                self::sendResponse(file_get_contents($candidate));
            }
            self::sendNotFound("The requested Markdown document '{$path}' does not exist in the md/ folder.");
        }

        // C. Root static/custom pages & canonical service pages: /{name}.md
        //    Checks md/{name}.md (or md/insights.md for /blog.md), then md/services/{name}.md
        if (preg_match('#^/([a-zA-Z0-9_-]+)$#', $cleanRoute, $m)) {
            $name = $m[1];
            if (!in_array($name, ['home', 'index', 'llms'], true)) {
                $rootCandidate = ROOT_PATH . '/md/' . $name . '.md';
                if (file_exists($rootCandidate) && is_file($rootCandidate)) {
                    self::sendResponse(file_get_contents($rootCandidate));
                }
                if ($name === 'digital-marketing-company-in-india') {
                    $servicesListing = ROOT_PATH . '/md/services.md';
                    if (file_exists($servicesListing) && is_file($servicesListing)) {
                        self::sendResponse(file_get_contents($servicesListing));
                    }
                }
                if ($name === 'blog') {
                    $insightsListing = ROOT_PATH . '/md/insights.md';
                    if (file_exists($insightsListing) && is_file($insightsListing)) {
                        self::sendResponse(file_get_contents($insightsListing));
                    }
                }
                $serviceCandidate = ROOT_PATH . '/md/services/' . $name . '.md';
                if (file_exists($serviceCandidate) && is_file($serviceCandidate)) {
                    self::sendResponse(file_get_contents($serviceCandidate));
                }
            }
        }

        // ----------------------------------------------------
        // 3. Everything Else: Strict 404 (Only physical files in md/ are served)
        // ----------------------------------------------------
        self::sendNotFound("The requested Markdown document '{$path}' does not exist in the md/ folder.");
    }

    /**
     * Send clean raw Markdown HTTP response with required headers
     */
    private static function sendResponse(string $markdown): void
    {
        header('Content-Type: text/markdown; charset=UTF-8');
        header('Access-Control-Allow-Origin: *');
        header('X-Robots-Tag: index, follow');
        header('Cache-Control: public, max-age=3600');
        echo $markdown;
        exit;
    }

    /**
     * Send clean raw Markdown 404 response
     */
    private static function sendNotFound(string $reason = ''): void
    {
        http_response_code(404);
        header('Content-Type: text/markdown; charset=UTF-8');
        header('Access-Control-Allow-Origin: *');
        header('X-Robots-Tag: noindex, nofollow');

        $baseUrl = SeoSyncEngine::getBaseUrl();
        echo "# 404 Not Found\n\n";
        echo "The requested Markdown document does not exist or has been unpublished.\n\n";
        if (!empty($reason)) {
            echo "> **Diagnostic Notice**: " . htmlspecialchars($reason) . "\n\n";
        }
        echo "Please explore our available AI discovery manifest:\n";
        echo "- AI Discovery Document: [{$baseUrl}/llms.txt]({$baseUrl}/llms.txt)\n";
        exit;
    }
}
