<?php
/**
 * Minimalista Blocks - Validation & Joomla Package Builder
 *
 * Checks:
 *  1. PHP syntax (php -l) on 100% of .php files
 *  2. Zero UTF-8 BOM on all text source files
 *  3. Valid XML & JSON manifests
 *  4. 100% key parity between pt-BR and en-GB language files
 *  5. Builds individual extension ZIPs and dist/pkg_minimalistablocks-0.0.14.zip
 *  6. Updates <sha256> inside update.xml
 */

declare(strict_types=1);

$root    = \dirname(__DIR__);
$version = '0.0.14';
$distDir = $root . '/dist';
$tmpPkgs = $distDir . '/packages';
$phpBin  = \PHP_BINARY;

$errors = [];

echo "=== Minimalista Blocks Build & QA Validator ===\n";

// 1. Collect files & validate BOM + Syntax + XML/JSON
$textExts = ['php', 'xml', 'ini', 'sql', 'json', 'css', 'js', 'md', 'yml'];
$rii      = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS));

$phpFiles  = [];
$xmlFiles  = [];
$jsonFiles = [];
$bomFiles  = [];

foreach ($rii as $file) {
    /** @var SplFileInfo $file */
    if (!$file->isFile()) {
        continue;
    }
    $path = str_replace('\\', '/', $file->getPathname());
    if (str_contains($path, '/.git/') || str_contains($path, '/dist/')) {
        continue;
    }

    $ext = strtolower($file->getExtension());
    if (\in_array($ext, $textExts, true)) {
        $head = file_get_contents($path, false, null, 0, 3);
        if ($head === "\xEF\xBB\xBF") {
            $bomFiles[] = $path;
        }
    }

    if ($ext === 'php') {
        $phpFiles[] = $path;
    } elseif ($ext === 'xml') {
        $xmlFiles[] = $path;
    } elseif ($ext === 'json') {
        $jsonFiles[] = $path;
    }
}

if ($bomFiles !== []) {
    $errors[] = 'UTF-8 BOM detected in: ' . implode(', ', $bomFiles);
}

// 2. PHP lint check
foreach ($phpFiles as $php) {
    $cmd = escapeshellarg($phpBin) . ' -l ' . escapeshellarg($php) . ' 2>&1';
    exec($cmd, $out, $code);
    if ($code !== 0) {
        $errors[] = "PHP syntax error in {$php}: " . implode(' ', $out);
    }
}
echo sprintf("[OK] PHP syntax checked: %d files\n", \count($phpFiles));

// 3. XML validation
libxml_use_internal_errors(true);
foreach ($xmlFiles as $xml) {
    $dom = new DOMDocument();
    if (!$dom->load($xml)) {
        $errors[] = "Invalid XML in {$xml}";
    }
}
echo sprintf("[OK] XML checked: %d files\n", \count($xmlFiles));

// 4. JSON validation
foreach ($jsonFiles as $json) {
    json_decode((string) file_get_contents($json), true);
    if (json_last_error() !== \JSON_ERROR_NONE) {
        $errors[] = "Invalid JSON in {$json}: " . json_last_error_msg();
    }
}
echo sprintf("[OK] JSON checked: %d files\n", \count($jsonFiles));

// 5. pt-BR / en-GB Language Parity check
$ptFiles = [];
foreach ($rii as $file) {
    if (!$file->isFile()) {
        continue;
    }
    $path = str_replace('\\', '/', $file->getPathname());
    if (str_contains($path, '/language/pt-BR/') && str_ends_with($path, '.ini')) {
        $ptFiles[] = $path;
    }
}

foreach ($ptFiles as $ptPath) {
    $enPath = str_replace('/language/pt-BR/', '/language/en-GB/', $ptPath);
    if (!is_file($enPath)) {
        $errors[] = "Missing en-GB pair for {$ptPath}";
        continue;
    }
    $ptKeys = parseIniKeys($ptPath);
    $enKeys = parseIniKeys($enPath);

    $missingInEn = array_diff($ptKeys, $enKeys);
    $missingInPt = array_diff($enKeys, $ptKeys);

    if ($missingInEn !== []) {
        $errors[] = "Keys in {$ptPath} missing in en-GB: " . implode(', ', $missingInEn);
    }
    if ($missingInPt !== []) {
        $errors[] = "Keys in {$enPath} missing in pt-BR: " . implode(', ', $missingInPt);
    }
}
echo sprintf("[OK] i18n parity checked: %d pairs (pt-BR <-> en-GB)\n", \count($ptFiles));

if ($errors !== []) {
    fwrite(\STDERR, "\n[FAIL] Validation errors:\n - " . implode("\n - ", $errors) . "\n");
    exit(1);
}

// 6. Build ZIP packages
if (!\class_exists('ZipArchive')) {
    fwrite(\STDERR, "[FAIL] PHP ZipArchive extension is required.\n");
    exit(1);
}

if (!is_dir($tmpPkgs)) {
    mkdir($tmpPkgs, 0755, true);
}

// 6a. Assets file extension (media + layouts)
$assetsManifest = <<<'XML'
<?xml version="1.0" encoding="utf-8"?>
<extension type="file" method="upgrade">
    <name>FILE_MBLOCKS_ASSETS</name>
    <author>UzielWeb</author>
    <creationDate>2026-12</creationDate>
    <copyright>Copyright (C) 2026 UzielWeb. All rights reserved.</copyright>
    <license>GNU General Public License version 3 or later; see LICENSE</license>
    <version>0.0.14</version>
    <description>Shared media assets and Joomla Layouts for Minimalista Blocks.</description>
    <fileset>
        <files folder="media" target="media/pkg_minimalistablocks">
            <filename>joomla.asset.json</filename>
            <folder>css</folder>
            <folder>js</folder>
        </files>
        <files folder="layouts" target="layouts/minimalista_blocks">
            <filename>wrapper.php</filename>
            <folder>blocks</folder>
        </files>
    </fileset>
</extension>
XML;

$assetsZipPath = $tmpPkgs . '/file_minimalistablocks_assets.zip';
$zip           = new ZipArchive();
$zip->open($assetsZipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE);
$zip->addFromString('file_minimalistablocks_assets.xml', $assetsManifest);
addDirToZip($zip, $root . '/media/pkg_minimalistablocks', 'media');
addDirToZip($zip, $root . '/layouts/minimalista_blocks', 'layouts');
$zip->close();

// 6b. Individual extensions
$subPackages = [
    $root . '/libraries/minimalistablocks'            => $tmpPkgs . '/lib_minimalistablocks.zip',
    $root . '/components/com_minimalistablocks'       => $tmpPkgs . '/com_minimalistablocks.zip',
    $root . '/plugins/content/minimalistablocks'      => $tmpPkgs . '/plg_content_minimalistablocks.zip',
    $root . '/plugins/editors-xtd/minimalistablocks'  => $tmpPkgs . '/plg_editors-xtd_minimalistablocks.zip',
    $root . '/plugins/system/minimalistablocks'       => $tmpPkgs . '/plg_system_minimalistablocks.zip',
    $root . '/plugins/content/minimalistawebp'        => $tmpPkgs . '/plg_content_minimalistawebp.zip',
    $root . '/plugins/task/minimalistablocks'         => $tmpPkgs . '/plg_task_minimalistablocks.zip',
    $root . '/plugins/privacy/minimalistablocks'      => $tmpPkgs . '/plg_privacy_minimalistablocks.zip',
];

foreach ($subPackages as $srcDir => $destZip) {
    $z = new ZipArchive();
    $z->open($destZip, ZipArchive::CREATE | ZipArchive::OVERWRITE);
    addDirToZip($z, $srcDir, '');
    $z->close();
}

// 6c. Unified package ZIP
$finalZip = $distDir . "/pkg_minimalistablocks-{$version}.zip";
$pkg      = new ZipArchive();
$pkg->open($finalZip, ZipArchive::CREATE | ZipArchive::OVERWRITE);
$pkg->addFile($root . '/pkg_minimalistablocks.xml', 'pkg_minimalistablocks.xml');
$pkg->addFile($root . '/pkg.script.php', 'pkg.script.php');
$pkg->addFile($root . '/LICENSE', 'LICENSE');
addDirToZip($pkg, $root . '/language', 'language');
addDirToZip($pkg, $tmpPkgs, 'packages');
$pkg->close();

// 7. Update <sha256> in update.xml
$sha256    = hash_file('sha256', $finalZip);
$updateXml = (string) file_get_contents($root . '/update.xml');
$updateXml = preg_replace('/<sha256>.*?<\/sha256>/', '<sha256>' . $sha256 . '</sha256>', $updateXml);
file_put_contents($root . '/update.xml', $updateXml);

echo sprintf("[OK] Package built: %s (%.2f KB)\n", $finalZip, filesize($finalZip) / 1024);
echo sprintf("[OK] SHA-256 updated in update.xml: %s\n", $sha256);

/**
 * @return array<int, string>
 */
function parseIniKeys(string $filePath): array
{
    $keys  = [];
    $lines = file($filePath, \FILE_IGNORE_NEW_LINES | \FILE_SKIP_EMPTY_LINES) ?: [];
    foreach ($lines as $line) {
        $trim = trim($line);
        if ($trim === '' || str_starts_with($trim, ';') || str_starts_with($trim, '[')) {
            continue;
        }
        $pos = strpos($trim, '=');
        if ($pos !== false) {
            $keys[] = trim(substr($trim, 0, $pos));
        }
    }

    return array_values(array_unique($keys));
}

function addDirToZip(ZipArchive $zip, string $dir, string $prefix): void
{
    $dir = rtrim(str_replace('\\', '/', $dir), '/');
    $it  = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS));
    foreach ($it as $file) {
        /** @var SplFileInfo $file */
        if (!$file->isFile()) {
            continue;
        }
        $fullPath = str_replace('\\', '/', $file->getPathname());
        $relPath  = ltrim(substr($fullPath, \strlen($dir)), '/');
        $zipPath  = $prefix !== '' ? rtrim($prefix, '/') . '/' . $relPath : $relPath;
        $zip->addFile($fullPath, $zipPath);
    }
}
