<?php
$pageTitle = $song['title'] . ' — ' . $album['title'] . ' | EltonChords.com';
$description = $song['title'] . ' chords from ' . $album['title'] . '. Elton John piano chord chart.';
require dirname(__DIR__) . '/_includes/header.php';
?>
<main class="mainBody chart-page"><div class="chart-card">
<h1><?= escape($song['title']) ?></h1>
<p><?= escape($album['title']) ?></p>
<nav class="tools" aria-label="Chart tools">
<a class="back" href="/">Back to library</a>
<a href="<?= escape(downloadUrl($album, $song)) ?>" download>Download TXT</a>
<button type="button" onclick="window.print()">Print</button>
</nav>
<div class="chart" tabindex="0" role="region" aria-label="Chord chart"><pre id="chart-text"><?= escape(chartText($chart)) ?></pre></div>
</div></main>
</body>
</html>
