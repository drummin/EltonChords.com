<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8" />
	<title><?= escape($pageTitle) ?></title>
	<meta name="description" content="<?= escape($description) ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />

	<script type="text/javascript" src="https://use.typekit.com/gat0cus.js"></script>
	<script type="text/javascript">try{Typekit.load();}catch(e){}</script>

	<style type="text/css">
		/* Global layout */
		* {
			box-sizing: border-box;
		}

		body {
			margin: 0;
			padding: 0;
			font-family: -apple-system, BlinkMacSystemFont, "Helvetica Neue", Helvetica, Arial, sans-serif;
			background-color: #f5f5f7;
			color: #444;
		}

		a {
			color: #1457a3;
			text-decoration: none;
		}
		a:hover {
			text-decoration: underline;
		}

		.mainBody {
			margin: 0 auto;
			padding: 16px 16px 40px;
		}

/* Full-width white header bar with centered image */
.header {
    width: 100%;
    background: #ffffff;
    padding: 20px 0;
    text-align: center;

    /* Bottom-only drop shadow */
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

/* Make sure the header image stays centered & responsive */
.header img {
    max-width: 100%;
    height: auto;
    display: block;
    margin: 0 auto;
}

		/* News / intro */
		.news {
			background: #ffffff;
			border-radius: 12px;
			padding: 20px 24px;
			margin-bottom: 28px;
			line-height: 1.6;
			box-shadow: 0 10px 25px rgba(0,0,0,0.06);
		}
		.news p {
			margin: 0;
		}

		/* Album grid */
		#albumArea {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
			gap: 24px;
			margin-bottom: 32px;
		}

		.album {
			background: #ffffff;
			border-radius: 12px;
			padding: 16px 18px 14px;
			box-shadow: 0 8px 20px rgba(0,0,0,0.05);
			display: flex;
			flex-direction: column;
			min-height: 0;
		}

		.album h2 {
			font-size: 18px;
			margin: 0 0 10px 0;
			color: #222;
		}

		.album a {
			display: block;
			font-size: 14px;
			color: #555;
			padding: 3px 0;
			line-height: 1.4;
			border-radius: 4px;
		}
		.album a:hover {
			background-color: #f0f4ff;
			text-decoration: none;
		}

		/* Advertising block */
		.advertising {
			background-color: #1457a3;
			margin: 24px 0;
			color: white;
			padding: 18px 20px;
			line-height: 1.4;
			font-size: 18px;
			border-radius: 12px;
			box-shadow: 0 8px 20px rgba(0,0,0,0.12);
		}
		.advertising a {
			color: #ffeb99;
			font-weight: 600;
		}

		/* Full-width song sections */
		.eltons-cafe,
		.misc-album {
			background: #ffffff;
			border-radius: 12px;
			padding: 20px 24px 16px;
			margin-bottom: 32px;
			box-shadow: 0 8px 20px rgba(0,0,0,0.05);
		}

		.eltons-cafe h1 {
			font-size: 22px;
			margin: 0 0 10px 0;
			color: #222;
		}

		.eltons-cafe p {
			margin: 0 0 14px 0;
			line-height: 1.6;
		}

		.eltons-cafe .songs {
			margin-top: 8px;
			column-width: 220px;
			column-gap: 1.5rem;
		}

		.eltons-cafe .songs a {
			display: inline-block;
			width: 100%;
			font-size: 14px;
			color: #555;
			padding: 3px 0;
			line-height: 1.4;
			break-inside: avoid;
		}
		.eltons-cafe .songs a:hover {
			background-color: #f0f4ff;
			text-decoration: none;
			border-radius: 4px;
		}

/* Make Miscellaneous Tracks display in clean columns */
.misc-album .songs {
    column-width: 220px;
    column-gap: 1.5rem;
}

.misc-album .songs a {
    display: inline-block;
    width: 100%;
    break-inside: avoid;
    padding: 3px 0;
    line-height: 1.4;
    font-size: 14px;
    color: #555;
}

.misc-album .songs a:hover {
    background-color: #f0f4ff;
    text-decoration: none;
    border-radius: 4px;
}

/* Mobile: collapse to 1 column */
@media (max-width: 768px) {
    .misc-album .songs {
        column-count: 1;
        column-width: auto;
    }
}

		/* Footer spacer */
		.footer-space {
			height: 40px;
		}

		/* Mobile tweaks */
		@media (max-width: 768px) {
			.mainBody {
				padding: 12px 12px 32px;
			}

			.news, 
			.eltons-cafe, 
			.misc-album, 
			.advertising {
				padding: 16px 14px;
			}

			#albumArea {
				grid-template-columns: 1fr;
				gap: 16px;
			}

			.album {
				padding: 14px 14px 10px;
			}

			.album h2 {
				font-size: 17px;
			}

			.eltons-cafe .songs {
				column-count: 1;
				column-width: auto;
			}
		}

		@media (max-width: 480px) {
			.news,
			.eltons-cafe,
			.misc-album {
				font-size: 14px;
			}
			.advertising {
				font-size: 16px;
			}
		}
	
        .homepage { max-width: 1200px; }
        .album-note { font-size: 13px; line-height: 1.4; margin: 0 0 10px; color: #666; }

        /* Chart viewer and keyboard access; homepage layout follows the live site. */
        a:focus-visible, button:focus-visible, input:focus-visible { outline: 3px solid #3081b8; outline-offset: 3px; }
        .chart-page { max-width: 1100px; }
        .chart-card { background: #fff; border-radius: 12px; padding: 20px 24px; box-shadow: 0 8px 20px rgba(0,0,0,.05); }
        .chart-card h1 { margin-top: 0; color: #222; }
        .tools { display: flex; flex-wrap: wrap; align-items: center; gap: 12px; margin: 20px 0; }
        .tools a, .tools button { color: #3081b8; }
        .tools .back, .back { color: #b62435; }
        .tools button { font: inherit; border: 1px solid #3081b8; border-radius: 4px; background: white; padding: 6px 12px; cursor: pointer; }
        .chart { overflow-x: auto; border: 1px solid #ddd; padding: 16px; }
        .chart pre { font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size: 12px; line-height: 1.6; margin: 0; white-space: pre; tab-size: 8; }
        .format { font-size: .75rem; color: #666; }
        @media (max-width: 768px) { .chart-card { padding: 16px 14px; } }
        @media print { .header, .chart-card > :not(.chart) { display: none; } .chart-page { max-width: none; padding: 0; } .chart-card { box-shadow: none; padding: 0; } .chart { overflow: visible; border: 0; padding: 0; } .chart pre { font-size: 10px !important; } body { background: white; } }
	</style>

	<!-- Google tag (gtag.js) -->
	<script async src="https://www.googletagmanager.com/gtag/js?id=G-Z3PL59M0TR"></script>
	<script>
	  window.dataLayer = window.dataLayer || [];
	  function gtag(){dataLayer.push(arguments);}
	  gtag('js', new Date());
	  gtag('config', 'G-Z3PL59M0TR');
	</script>
</head>

<body>

	<div class="header">
		<a href="/">
			<img src="/images/header2011.jpg" alt="Header image. Elton standing in a b/w photo. Text - EltonChords.com. The near complete, and continually growing, reference for Elton John's songs on piano." />
		</a>
	</div>

