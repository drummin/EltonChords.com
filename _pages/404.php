<?php
http_response_code(404);
$pageTitle = 'Page not found | EltonChords.com';
$description = 'The requested page or chord chart could not be found.';
require dirname(__DIR__) . '/_includes/header.php';
?>
<main class="mainBody chart-page"><div class="chart-card"><h1>Page not found</h1><p>We couldn't find that page or chord chart.</p><a class="back" href="/">Back to library</a></div></main>
</body>
</html>
