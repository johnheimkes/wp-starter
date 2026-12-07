<?php

/**
 * Start a client site from the starter: copies the theme and the plugin and
 * renames them for the client.
 *
 *   composer new-site -- "Acme Dental"
 *   composer new-site -- "Acme Dental" --type=business --slug=acme --out=/path/to/site/wp-content
 *   composer new-site -- "Jane Doe" --type=portfolio
 *
 * The site type decides whether the portfolio features come along: the
 * Projects post type, its templates and the portfolio patterns. Without
 * --type, the script asks (or uses "business" when it can't ask).
 * - business: the portfolio files and the code between "portfolio:start" and
 *   "portfolio:end" comments are removed.
 * - portfolio: everything is kept and Projects are on from the start.
 *
 * Creates <out>/themes/<slug> and <out>/plugins/<slug>-core (default out:
 * build/<slug>), with:
 * - names: "WP Starter Theme" → "Acme Dental", "Starter Core" → "Acme Dental Core"
 * - slugs and text domains: wp-starter-theme → acme-dental,
 *   starter-core → acme-dental-core, and the wp-starter/… block, pattern and
 *   binding names → acme-dental/…
 * - PHP namespaces: Starter\ → AcmeDental\, StarterCore\ → AcmeDentalCore\
 * - versions reset to 1.0.0 and fresh changelogs
 *
 * Hook names (starter/…), CSS classes (starter-…) and option names stay as
 * they are, so the documentation still applies.
 *
 * @package Starter
 */

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    exit(1);
}

$root = dirname(__DIR__);
$args = array_slice($argv, 1);
$name = '';
$slug = '';
$out  = '';
$type = '';

foreach ($args as $arg) {
    if (str_starts_with($arg, '--type=')) {
        $type = substr($arg, 7);
    } elseif (str_starts_with($arg, '--slug=')) {
        $slug = substr($arg, 7);
    } elseif (str_starts_with($arg, '--out=')) {
        $out = substr($arg, 6);
    } elseif ('' === $name && ! str_starts_with($arg, '--')) {
        $name = trim($arg);
    }
}

$fail = static function (string $message): never {
    fwrite(STDERR, $message . "\n");
    exit(1);
};

if ('' === $name) {
    $fail('Usage: composer new-site -- "Client Name" [--type=business|portfolio] [--slug=client-name] [--out=path]');
}

$types = ['business', 'portfolio'];

if ('' === $type) {
    if (stream_isatty(STDIN)) {
        echo "Site type:\n  1) business\n  2) portfolio (adds Projects, project templates and portfolio patterns)\nChoose [1]: ";
        $answer = strtolower(trim((string) fgets(STDIN)));
        $type   = match ($answer) {
            '', '1', 'b', 'business' => 'business',
            '2', 'p', 'portfolio'    => 'portfolio',
            default                  => $answer,
        };
    } else {
        $type = 'business';
    }
}

if (! in_array($type, $types, true)) {
    $fail("\"{$type}\" isn't a site type: use --type=business or --type=portfolio.");
}

// The name is written into file headers, readmes and changelogs. Keep to
// characters that are safe in all of them.
if (preg_match('/[\x00-\x1f"\\\\<>]/', $name)) {
    $fail('The name can\'t contain quotes ("), backslashes, < or > or line breaks.');
}

$slug = $slug ?: trim((string) preg_replace('/[^a-z0-9]+/', '-', strtolower($name)), '-');

if (! preg_match('/^[a-z][a-z0-9-]*[a-z0-9]$/', $slug)) {
    $fail("\"{$slug}\" can't be used as a slug: use lowercase letters, numbers and dashes, starting with a letter.");
}

$studly = str_replace(' ', '', ucwords(str_replace('-', ' ', $slug)));
$out    = rtrim($out ?: $root . '/build/' . $slug, '/');
$theme  = $out . '/themes/' . $slug;
$plugin = $out . '/plugins/' . $slug . '-core';

foreach ([$theme, $plugin] as $target) {
    if (file_exists($target)) {
        $fail("{$target} already exists. Choose another --out or remove it first.");
    }
}

// Portfolio features. Business sites drop these files and the code marked
// "portfolio:start" … "portfolio:end"; portfolio sites keep them and only lose
// the markers. Keep this list in step with the portfolio parts of the starter.
$portfolioFiles = [
    'plugin/src/Content/Projects.php',
    'theme/App/Integrations/Projects.php',
    'theme/templates/archive-project.html',
    'theme/templates/single-project.html',
    'theme/templates/taxonomy-project_type.html',
    'theme/patterns/page-case-study.php',
    'theme/patterns/page-portfolio.php',
    'theme/patterns/page-resume.php',
    'theme/patterns/portfolio-intro.php',
    'theme/patterns/project-details.php',
    'theme/patterns/project-story.php',
    'theme/patterns/projects-archive.php',
    'theme/patterns/projects-grid.php',
    'theme/patterns/resume.php',
];

foreach ($portfolioFiles as $file) {
    if (! is_file(strtr($file, ['theme/' => $root . '/themes/wp-starter-theme/', 'plugin/' => $root . '/plugins/starter-core/']))) {
        $fail("Missing portfolio file {$file}: update the list in scripts/new-site.php.");
    }
}

/**
 * Copy a folder, skipping files that only matter inside the starter repo.
 */
$copy = static function (string $from, string $to) use (&$copy): void {
    mkdir($to, 0755, true);

    foreach (scandir($from) as $item) {
        if (in_array($item, ['.', '..', '.DS_Store', 'node_modules', 'vendor'], true)) {
            continue;
        }

        $source = $from . '/' . $item;
        $target = $to . '/' . $item;

        is_dir($source) ? $copy($source, $target) : copy($source, $target);
    }
};

$copy($root . '/themes/wp-starter-theme', $theme);
$copy($root . '/plugins/starter-core', $plugin);
rename($plugin . '/starter-core.php', $plugin . '/' . $slug . '-core.php');

if ('business' === $type) {
    foreach ($portfolioFiles as $file) {
        unlink(strtr($file, ['theme/' => $theme . '/', 'plugin/' => $plugin . '/']));
    }
}

$marked = '/^[ \t]*\/\/ portfolio:start\R(.*?)^[ \t]*\/\/ portfolio:end\R/ms';
$files  = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($out, FilesystemIterator::SKIP_DOTS));

foreach ($files as $file) {
    if ('php' !== $file->getExtension()) {
        continue;
    }

    $path     = $file->getPathname();
    $contents = (string) file_get_contents($path);
    $updated  = (string) preg_replace($marked, 'business' === $type ? '' : '$1', $contents);

    if ($updated !== $contents) {
        file_put_contents($path, $updated);
    }
}

if ('portfolio' === $type) {
    $projects = $plugin . '/src/Content/Projects.php';
    file_put_contents($projects, str_replace('DEFAULT_ENABLED = false;', 'DEFAULT_ENABLED = true;', (string) file_get_contents($projects)));
}

$starterTheme = preg_match('/^Version:\s*(\S+)/m', (string) file_get_contents($root . '/themes/wp-starter-theme/style.css'), $m) ? $m[1] : '';
$starterCore  = preg_match('/Version:\s*(\S+)/', (string) file_get_contents($root . '/plugins/starter-core/starter-core.php'), $m) ? $m[1] : '';

// Order matters: longer names first.
$replace = [
    'for the WP Starter Theme' => 'for the ' . $name . ' theme',
    'WP Starter Theme'         => $name,
    'Starter Core'             => $name . ' Core',
    'WP Starter'               => $name,
    'wp-starter-theme'         => $slug,
    'starter-core'             => $slug . '-core',
    'wp-starter'               => $slug,
];

$patterns = [
    '/\bStarterCore\\\\/'      => $studly . 'Core\\',
    '/\bStarterCore\b/'        => $studly . 'Core',
    '/\bStarter\\\\/'          => $studly . '\\',
    '/@package Starter\b/'     => '@package ' . $studly,
];

$files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($out, FilesystemIterator::SKIP_DOTS));
$count = 0;

foreach ($files as $file) {
    if (! preg_match('/\.(php|js|json|css|html|md|txt|xml)$/', $file->getFilename())) {
        continue;
    }

    $path     = $file->getPathname();
    $contents = (string) file_get_contents($path);
    $updated  = (string) preg_replace(array_keys($patterns), array_values($patterns), strtr($contents, $replace));

    if ($updated !== $contents) {
        file_put_contents($path, $updated);
        ++$count;
    }
}

// Versions start at 1.0.0.
$edit = static function (string $path, array $map): void {
    file_put_contents($path, (string) preg_replace(array_keys($map), array_values($map), (string) file_get_contents($path)));
};

$edit($theme . '/style.css', ['/^(Version:\s*)\S+/m' => '${1}1.0.0']);
$edit($theme . '/functions.php', ["/const THEME_VERSION = '[^']*';/" => "const THEME_VERSION = '1.0.0';"]);
$edit($theme . '/blocks/color-scheme-toggle/editor.asset.php', ["/'version' => '[^']*'/" => "'version' => '1.0.0'"]);
$edit($plugin . '/' . $slug . '-core.php', [
    '/(\* Version:\s*)\S+/'                    => '${1}1.0.0',
    "/const STARTER_CORE_VERSION = '[^']*';/" => "const STARTER_CORE_VERSION = '1.0.0';",
]);
$edit($plugin . '/readme.txt', [
    '/^Stable tag: \S+/m'         => 'Stable tag: 1.0.0',
    '/== Changelog ==.*/s'        => "== Changelog ==\n\n= 1.0.0 =\n* Started from Starter Core {$starterCore}.\n",
]);

$date = gmdate('Y-m-d');
$log  = "# Change Log\n\nThe format is based on [Keep a Changelog](http://keepachangelog.com/)\nand this project adheres to [Semantic Versioning](http://semver.org/).\n\n## [1.0.0] - {$date}\n### Added\n- Started from %s %s.\n";
file_put_contents($theme . '/CHANGELOG.md', sprintf($log, 'WP Starter Theme', $starterTheme));
file_put_contents($plugin . '/CHANGELOG.md', sprintf($log, 'Starter Core', $starterCore));

echo "Created \"{$name}\", a {$type} site ({$count} files renamed):\n";
echo "  theme:  {$theme}\n";
echo "  plugin: {$plugin}\n";
echo "Copy them into the site's wp-content/themes and wp-content/plugins, then activate the plugin and the theme.\n";
