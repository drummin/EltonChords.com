<?php

declare(strict_types=1);

date_default_timezone_set('America/New_York');
require_once __DIR__ . '/_classes/autoload.php';
require_once __DIR__ . '/_includes/catalog.php';

$catalog = loadCatalog();
$router = new Router();
$router->addRoute('~^/$~', function () use ($catalog) {
    require __DIR__ . '/_pages/index.php';
});
$router->addRoute('~^/chords/([^/]+)/([^/]+)/?$~', function ($matches) use ($catalog) {
    $albumSlug = rawurldecode($matches[1]);
    $songSlug = rawurldecode($matches[2]);
    foreach ($catalog as $album) {
        if ($album['directory'] !== $albumSlug) continue;
        foreach ($album['songs'] as $song) {
            if (pathinfo($song['file'], PATHINFO_EXTENSION) !== 'txt' || pathinfo($song['file'], PATHINFO_FILENAME) !== $songSlug) continue;
            $filename = __DIR__ . '/_chords/' . $album['directory'] . '/' . $song['file'];
            $chart = is_readable($filename) ? file_get_contents($filename) : false;
            if ($chart === false) break;
            require __DIR__ . '/_pages/chords.php';
            return;
        }
    }
    require __DIR__ . '/_pages/404.php';
});
$router->handle($router->createRoute($_SERVER['REQUEST_URI'] ?? '/'));
