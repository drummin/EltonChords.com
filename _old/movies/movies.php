<?php 

function db_connect() {
    $dsn = "mysql:host=45.33.112.178;dbname=movies;charset=utf8";
    $opt = array(
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    );
    return new PDO($dsn,'drummin','rNvHzdgzvTb7zmPzllRMO-d2E', $opt);
}
function getTopMovies() {

try {
	$PDO = db_connect();
	$statement = $PDO->prepare('select * from tblMovies where plot is null order by gross desc limit 1;');
	$statement->execute();
	$movieArray = $statement->fetchAll(PDO::FETCH_ASSOC);

	return $movieArray;
}

catch(PDOException $e) {
    echo $e->getMessage();
}




}

$movies = getTopMovies();

// echo '<pre>'; print_r($movies); echo '</pre>';

?>




<?php foreach ($movies as $m) { ?>
	<?php // echo '<pre>'; print_r($m); echo '</pre>'; ?>
	<h1><?php echo $m['movie']; ?></h1>

<?php 
	$movie = $m['movie'];
	error_log($movie);
	error_log($m['movieID']);
	$movie = str_replace(':', '', $movie);
	$movie = urlencode($movie);
	// $movie = htmlentities($m['movie']);
	// echo $movie;
	// setlocale(LC_MONETARY, 'en_US.UTF-8');
	// echo 'Gross: ' . money_format('%.2n', intval($m['totalGross'])) . '<br />';
	// echo 'Year: ' . $m['year'] . '<br />';
	// echo 'Release Date: ' . $m['releaseDate'] . '-' . $m['year'] . '<br /><br />';

	$url = 'http://www.omdbapi.com/?apikey=1d237a72&t=' . $movie;
	// $info = file_get_contents($url);
	// $info = json_decode($info, true);

	// echo '<pre>'; print_r($info); echo '</pre>';

	// echo 'Rating: ' . $info['Rated'] . '<br /><br />';
	// echo 'Plot: ' . $info['Plot'] . '<br /><br />';
	// echo 'imdbID: ' . $info['imdbID'] . '<br /><br />';


	$moreInfoURL = 'https://api.themoviedb.org/3/search/movie?api_key=f7df1c83f9f3c90e541ddbd0d0952379&language=en-US&query='. $movie . '&page=1&include_adult=false';
	$moreInfo = file_get_contents($moreInfoURL);
	$moreInfo = json_decode($moreInfo, true);

	// echo '<pre>'; print_r($moreInfo); echo '</pre>';
	$movieID = $moreInfo['results'][0]['id'];
	$overview = $moreInfo['results'][0]['overview'];
	$releaseDate = $moreInfo['results'][0]['release_date'];

	// echo 'Release Date: ' . $releaseDate . '<br /><br />';
	echo 'Overview: ' . $overview . '<br /><br />';


	$urlForCredits = 'https://api.themoviedb.org/3/movie/'. $moreInfo['results'][0]['id'] .'?api_key=f7df1c83f9f3c90e541ddbd0d0952379&append_to_response=release_dates';
	$creditsInfo = file_get_contents($urlForCredits);
	$creditsInfo = json_decode($creditsInfo, true);
	// echo '<pre>'; print_r($creditsInfo); echo '</pre>';

	foreach ($creditsInfo as $ci) {
		// echo '<pre>'; print_r($ci); echo '</pre>';
		foreach ($ci['results'] as $r) {
			// echo '<pre>'; print_r($r); echo '</pre>';
			if ($r['iso_3166_1'] == 'US') {
				// echo '<pre>'; print_r($r); echo '</pre>';
				foreach ($r['release_dates'] as $rd) {
					if ($rd['type'] == 3) {
						echo 'RATING: ' . $rd['certification'];
					}
					// echo '<pre>'; print_r($rd); echo '</pre>';
				}
			}
		}
	}

	$genres = $creditsInfo['genres'];
	$genreArray = [];
	foreach ($genres as $g) {
		$genreArray[] = $g['name'];
	}
	$genres = implode(', ', $genreArray);


	// error_log("update info");
	try {
		$PDO = db_connect();
		$statement = $PDO->prepare('update tblMovies set rating = :rating, plot = :plot, imdbID = :imdbid, betterDate = :releasedate, genres = :genres, blnGotData = 1 where movieID = :movieid');
		$statement->bindParam(':rating', $rd['certification'], PDO::PARAM_STR);
		$statement->bindParam(':plot', $overview, PDO::PARAM_STR);
		$statement->bindParam(':imdbid', $info['imdbID'], PDO::PARAM_STR);
		$statement->bindParam(':releasedate', $releaseDate, PDO::PARAM_STR);
		$statement->bindParam(':genres', $genres, PDO::PARAM_STR);
		$statement->bindParam(':movieid', $m['movieID'], PDO::PARAM_STR);
		$statement->execute();
	}

	catch(PDOException $e) {
	    echo $e->getMessage();
	}

	// echo '<pre>'; print_r($genreArray); echo '</pre>';

	// $actors = $creditsInfo['credits']['cast'];
	// $str_arr = preg_split ("/\,\s?/", $actors);  
	// echo '<pre>'; print_r($actors); echo '</pre>';
	// foreach ($actors as $a) {
	// 	echo $a['name'] . '<br />';
	// }

	// $i = 0;
	// foreach ($actors as $a) {
	// 	try {
	// 		$PDO = db_connect();
	// 		$statement = $PDO->prepare('insert into tblActors (actorName, movieID) values (:name, :movieid)');
	// 		$statement->bindParam(':name', $a['name'], PDO::PARAM_STR);
	// 		$statement->bindParam(':movieid', $m['movieID'], PDO::PARAM_INT);
	// 		$statement->execute();
	// 	}

	// 	catch(PDOException $e) {
	// 	    echo $e->getMessage();
	// 	}
	// // }
	// // 	echo $a['name'] . '<br />';
	//     if (++$i == 15) break;
	// }


?>


<?php } ?>