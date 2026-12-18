<?php
// BusinessDoctor PHP Built-in Server Router for Local Development
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$file = __DIR__ . $uri;

// Block /md, /audit, /diagnostic, /home.md, /md/home.md, /.md, dotfiles inside /md/, and retired /llms.md
if ($uri === '/md' || $uri === '/md/' || $uri === '/md/index' || $uri === '/md/index.php' || $uri === '/md/index.md' || $uri === '/llms.md' || $uri === '/home.md' || $uri === '/md/home.md' || $uri === '/.md' || $uri === '/home.php.md' || $uri === '/index.php.md' || $uri === '/index.md' || str_starts_with($uri, '/md/.')
    || $uri === '/audit' || $uri === '/audit/' || $uri === '/audit.php' || $uri === '/audit.md' || $uri === '/md/audit.md'
    || $uri === '/diagnostic' || $uri === '/diagnostic/' || $uri === '/diagnostic.php' || $uri === '/diagnostic.md') {
    http_response_code(404);
    echo "404 Not Found";
    return true;
}

// 301 Redirect old "-in-delhi" URLs (HTML + .md) to the new "-in-india" URLs
if (preg_match('#^/(?:service/)?([a-zA-Z0-9_-]+)-in-delhi(\.md)?/?$#', $uri, $dm)) {
    $qs = !empty($_SERVER['QUERY_STRING']) ? '?' . $_SERVER['QUERY_STRING'] : '';
    if ($dm[1] === 'seo-company') {
        $target = '/service/seo-services-in-india' . ($dm[2] ?? '');
    } elseif ($dm[1] === 'digital-marketing-company' || $dm[1] === 'company') {
        $target = '/service/digital-marketing-company-in-india';
    } else {
        $target = '/service/' . $dm[1] . '-in-india' . ($dm[2] ?? '');
    }
    header("Location: " . $target . $qs, true, 301);
    return true;
}

// ============================================================
// Universal Discovery & Markdown Request Interception (*.md, /llms.txt, /sitemap.xml)
// ============================================================
if (str_ends_with($uri, '.md') || in_array($uri, ['/.md', '/llms.txt', '/sitemap.xml'], true) || (str_starts_with($uri, '/md/') && str_ends_with($uri, '.md'))) {
    require_once __DIR__ . '/includes/markdown-router.php';
    MarkdownRouter::handleRequest($_SERVER['REQUEST_URI']);
    return true;
}

// 1. Admin clean URL handling
if ($uri === '/admin' || $uri === '/admin/') {
    require __DIR__ . '/admin/index.php';
    return true;
}

if (str_starts_with($uri, '/admin/')) {
    $adminScript = __DIR__ . $uri;
    if (file_exists($adminScript) && !is_dir($adminScript)) {
        return false;
    }
    if (file_exists($adminScript . '.php')) {
        require $adminScript . '.php';
        return true;
    }
}

// 2. 301 Permanent Redirects for any public .php URLs (Clean URL Enforcement)
if (str_ends_with($uri, '.php') && !str_starts_with($uri, '/admin/') && !str_starts_with($uri, '/api/')) {
    require_once __DIR__ . '/includes/functions.php';
    $qs = !empty($_SERVER['QUERY_STRING']) ? '?' . $_SERVER['QUERY_STRING'] : '';

    if ($uri === '/index.php') {
        header("Location: /" . $qs, true, 301);
        exit;
    }
    if ($uri === '/services.php') {
        header("Location: /service/digital-marketing-company-in-india" . $qs, true, 301);
        exit;
    }
    if ($uri === '/service-detail.php') {
        $slug = trim($_GET['slug'] ?? '');
        if ($slug !== '') {
            $target = getServiceUrl($slug);
            header("Location: " . parse_url($target, PHP_URL_PATH), true, 301);
        } else {
            header("Location: /service/digital-marketing-company-in-india", true, 301);
        }
        exit;
    }
    if ($uri === '/insights.php') {
        header("Location: /blog" . $qs, true, 301);
        exit;
    }
    if ($uri === '/insight-detail.php') {
        $slug = trim($_GET['slug'] ?? '');
        if ($slug !== '') {
            header("Location: /blog/" . rawurlencode($slug), true, 301);
        } else {
            header("Location: /blog", true, 301);
        }
        exit;
    }
    if ($uri === '/case-studies.php') {
        header("Location: /case-studies" . $qs, true, 301);
        exit;
    }
    if ($uri === '/case-study-detail.php') {
        $slug = trim($_GET['slug'] ?? '');
        if ($slug !== '') {
            header("Location: /case-studies/" . rawurlencode($slug), true, 301);
        } else {
            header("Location: /case-studies", true, 301);
        }
        exit;
    }
    if ($uri === '/about.php') {
        header("Location: /about" . $qs, true, 301);
        exit;
    }
    if ($uri === '/contact.php') {
        header("Location: /contact" . $qs, true, 301);
        exit;
    }

    // Generic public .php -> clean URL
    $cleanPath = substr($uri, 0, -4);
    header("Location: " . $cleanPath . $qs, true, 301);
    exit;
}

// service/*.php are page content files: never serve them directly (the overview file redirects itself)
if (preg_match('#^/service/[^/]+\.php$#', $uri) && $uri !== '/service/digital-marketing-company-in-india.php') {
    http_response_code(404);
    echo "404 Not Found";
    return true;
}

// 3. Static physical files (assets, images, scripts, etc. - excluding .php handled above)
if ($uri !== '/' && file_exists($file) && !is_dir($file)) {
    return false; // serve directly
}

// 4. Services overview: canonical /service/digital-marketing-company-in-india (file service/digital-marketing-company-in-india.php).
//    Legacy /services, /company, /company-in-india, /digital-marketing-company-in-india reach the same
//    file, which 301-redirects every non-canonical URL itself.
if (preg_match('#^/(?:service/digital-marketing-company-in-india|digital-marketing-company-in-india|services|company-in-india|company)/?$#', $uri)) {
    require __DIR__ . '/service/digital-marketing-company-in-india.php';
    return true;
}

// 5. Service pages: canonical /service/{page-name} (content file service/{page-name}.php)
if (preg_match('#^/service/([a-zA-Z0-9_-]+)/?$#', $uri, $matches)) {
    $_GET['slug'] = 'service/' . $matches[1];
    require __DIR__ . '/service-detail.php';
    return true;
}

// Legacy service URLs (/services/{x}, /company/{x}, /{x}-company-in-india, /seo-services-in-india):
// service-detail.php 301-redirects them to the canonical /service/{page-name}
if (preg_match('#^/(?:services|company)/([a-zA-Z0-9_-]+)/?$#', $uri, $matches)
    || preg_match('#^/(seo-services-in-india|[a-zA-Z0-9_-]+-(?:company|services)-in-india)/?$#', $uri, $matches)) {
    $_GET['slug'] = $matches[1];
    require __DIR__ . '/service-detail.php';
    return true;
}

// 6. Clean Blog Listing & Articles: /blog and /blog/{slug}
if ($uri === '/blog' || $uri === '/blog/') {
    require __DIR__ . '/insights.php';
    return true;
}

if (preg_match('#^/blog/([a-zA-Z0-9_-]+)/?$#', $uri, $matches)) {
    $_GET['slug'] = $matches[1];
    require __DIR__ . '/insight-detail.php';
    return true;
}

// Legacy Blog 301 Permanent Redirects (/insights and /insights/{slug} -> /blog and /blog/{slug})
if (preg_match('#^/insights/([a-zA-Z0-9_-]+)/?$#', $uri, $matches)) {
    $qs = !empty($_SERVER['QUERY_STRING']) ? '?' . $_SERVER['QUERY_STRING'] : '';
    header("Location: /blog/" . $matches[1] . $qs, true, 301);
    return true;
}
if ($uri === '/insights' || $uri === '/insights/') {
    $qs = !empty($_SERVER['QUERY_STRING']) ? '?' . $_SERVER['QUERY_STRING'] : '';
    header("Location: /blog" . $qs, true, 301);
    return true;
}

// 7. Clean Case Study URLs: /case-studies and /case-studies/{slug}
if (preg_match('#^/case-studies/([a-zA-Z0-9_-]+)/?$#', $uri, $matches)) {
    $_GET['slug'] = $matches[1];
    require __DIR__ . '/case-study-detail.php';
    return true;
}
if ($uri === '/case-studies' || $uri === '/case-studies/') {
    require __DIR__ . '/case-studies.php';
    return true;
}

// 8. Clean Core Public Pages (/about, /contact)
if ($uri === '/about' || $uri === '/about/') {
    require __DIR__ . '/about.php';
    return true;
}

if ($uri === '/contact' || $uri === '/contact/') {
    require __DIR__ . '/contact.php';
    return true;
}

// 9. Home Page
if ($uri === '/' || $uri === '') {
    require __DIR__ . '/index.php';
    return true;
}

// 10. Direct PHP extension fallback (e.g. /terms -> terms.php)
if (file_exists(__DIR__ . $uri . '.php')) {
    require __DIR__ . $uri . '.php';
    return true;
}

return false;
