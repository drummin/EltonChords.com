<?php

function escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function loadCatalog(): array
{
    $catalog = json_decode(file_get_contents(dirname(__DIR__) . '/_data/catalog.json'), true, 512, JSON_THROW_ON_ERROR);
    $metadata = array_column($catalog, null, 'directory');
    $catalog = [];
    $root = dirname(__DIR__) . '/_chords';
    foreach (scandir($root) as $directory) {
        if ($directory[0] === '.' || !is_dir($root . '/' . $directory) || is_link($root . '/' . $directory)) continue;
        $album = $metadata[$directory] ?? ['directory' => $directory, 'title' => titleFromFilename($directory), 'songs' => []];
        $titles = array_column($album['songs'], 'title', 'file');
        $album['songs'] = [];
        foreach (scandir($root . '/' . $directory) as $file) {
            if ($file[0] === '.' || str_starts_with($file, '~$')
                || !in_array(strtolower(pathinfo($file, PATHINFO_EXTENSION)), ['txt', 'pdf', 'rtf'], true)
                || !is_file($root . '/' . $directory . '/' . $file)
                || is_link($root . '/' . $directory . '/' . $file)) continue;
            $album['songs'][] = ['file' => $file, 'title' => $titles[$file] ?? titleFromFilename(pathinfo($file, PATHINFO_FILENAME))];
        }
        usort($album['songs'], fn ($a, $b) => strnatcasecmp($a['title'], $b['title']));
        $catalog[] = $album;
    }
    foreach ($metadata as $directory => $album) {
        if (!empty($album['showWithoutCharts']) && !is_dir($root . '/' . $directory)) $catalog[] = $album;
    }
    usort($catalog, fn ($a, $b) => strnatcasecmp($a['directory'], $b['directory']));
    return $catalog;
}

function downloadUrl(array $album, array $song): string
{
    return '/_chords/' . rawurlencode($album['directory']) . '/' . rawurlencode($song['file']);
}

function songUrl(array $album, array $song): string
{
    if (strtolower(pathinfo($song['file'], PATHINFO_EXTENSION)) !== 'txt') return downloadUrl($album, $song);
    return '/chords/' . rawurlencode($album['directory']) . '/' . rawurlencode(pathinfo($song['file'], PATHINFO_FILENAME));
}

// New files appear automatically; catalog.json supplies editorial title overrides.
function titleFromFilename(string $name): string
{
    return ucwords(str_replace(['-', '_'], ' ', $name));
}

function chartText(string $text): string
{
    // Preserve source downloads while displaying older Windows punctuation as UTF-8.
    if (!preg_match('//u', $text) && function_exists('iconv')) {
        $converted = iconv('Windows-1252', 'UTF-8//IGNORE', $text);
        if ($converted !== false) return $converted;
    }
    return $text;
}
