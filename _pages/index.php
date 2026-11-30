<?php
$pageTitle = 'EltonChords.com : The online catalog for all songs Elton John.';
$description = "The near complete, and continually growing, reference for Elton John's songs on piano.";
require dirname(__DIR__) . '/_includes/header.php';
function renderSongs(array $album): void {
    foreach ($album['songs'] as $song) {
        $extension = strtolower(pathinfo($song['file'], PATHINFO_EXTENSION));
        echo '<a href="' . escape(songUrl($album, $song)) . '">' . escape($song['title']);
        if ($extension !== 'txt') echo ' <span class="format">' . escape(strtoupper($extension)) . '</span>';
        echo '</a>';
    }
}
?>
<div class="mainBody homepage">


 	<div class="news">
		<p>
			<strong>Currently looking for chords for Who Believes in Angels.</strong><br /><br />
			You can always email us at <a href="mailto:admin@eltonchords.com">admin@eltonchords.com</a><br /><br />
			For those that don't scroll, an <a href="#eltons-cafe">archive of PDFs</a> from Glenn Breed at Elton's Cafe are hosted below.
		</p>
	</div>

	<section id="albumArea">
<?php foreach ($catalog as $album): ?>
<?php if (in_array($album['directory'], ['singles-and-non-album-tracks', 'eltons-cafe'], true)) continue; ?>
<div class="album"><h2><?= escape($album['title']) ?></h2><?php if (!empty($album['note'])): ?><p class="album-note"><?= escape($album['note']) ?></p><?php endif; ?><?php renderSongs($album); ?></div>
<?php endforeach; ?>
</section>

	<div class="advertising">
		<!--
		No one likes to see ads on the sites they visit, and I would like to keep the site advertising free.
		Saying that, it would be great if you could support this site by
		<a href="http://www.amazon.com/?tag=eltonchords-20" target="_blank">shopping at Amazon.com through this affiliate link.</a>
		It's the only income that this site generates.
		-->
	</div>

	<div class="eltons-cafe" id="eltons-cafe">
		<h1>PDFs from Elton's Cafe</h1>
		<p>
			Glenn Breed from Elton's Cafe was always great to this site. He was always kind to me and recommended the site frequently.
			Elton's Cafe stopped updating in 2006 and has left and reappeared a few times over the years under someone else's control.
			Everyone has done a good job of trying to keep his transcriptions around, and I am also keeping the PDFs here so that they remain available.
			They are a very good resource.
		</p>	
		<div class="songs">
<?php foreach ($catalog as $album) { if ($album['directory'] === 'eltons-cafe') renderSongs($album); } ?>
</div>
	</div>

	<div class="advertising">
		<!--
		No one likes to see ads on the sites they visit, and I would like to keep the site advertising free.
		Saying that, it would be great if you could support this site by
		<a href="http://www.amazon.com/?tag=eltonchords-20" target="_blank">shopping at Amazon.com through this affiliate link.</a>
		It's the only income that this site generates.
		-->
	</div>

	<div class="misc-wrapper">
		<div class="misc-album">
    <h1>Miscellaneous Tracks</h1>
    <div class="songs">
<?php foreach ($catalog as $album) { if ($album['directory'] === 'singles-and-non-album-tracks') renderSongs($album); } ?>
</div>
</div>
	</div>

	<div class="footer-space"></div>

</div>

</body>
</html>