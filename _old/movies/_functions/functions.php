<?php 
include_once($_SERVER['DOCUMENT_ROOT'] . "/movies/_functions/db.php");

function getTopMovies() {
	try {
		$PDO = db_connect();
		$statement = $PDO->prepare('select * from tblMovies where blnGotData is null order by gross desc limit 10');
		$statement->execute();
		$movieArray = $statement->fetchAll(PDO::FETCH_ASSOC);

		return $movieArray;
	}

	catch(PDOException $e) {
	    echo $e->getMessage();
	}
}


if (isset($_GET['getmovies'])) {
	error_log("Get movies.");
	$startYear = $_POST['startyear'];
	$endYear = $_POST['endyear'];
	$genre = $_POST['genre'];
	$blnWatched = $_POST['watched'];
	$rated = $_POST['rated'];
	$animation = $_POST['animation'];
	getMovieList($startYear, $endYear, $genre, $rated, $blnWatched, $animation);
}

function getMovieList($startYear = '1980', $endYear ='2020', $genre = '', $rated, $blnWatched = 0, $animation) {

	error_log($startYear);
	error_log($endYear);
	error_log($genre);
	error_log($blnWatched);
	error_log('Rated R: ' . $rated);

	$sql = 'select * from tblMovies where year >= :startYear and year <= :endYear and genres like "%' . $genre . '%"';

	if ($rated == 0) {
		$sql .= ' and rating != "R"';
	}

	if ($blnWatched == 1) {
		$sql .= ' and blnWatched = 0';
	}

	if ($animation == 0) {
		$sql .= ' and genres not like "%animation%"';
	}

	$sql .= ' order by totalGross desc';
	$sql .= ' limit 1000';

	error_log($sql);

	try {
		$PDO = db_connect();
		$statement = $PDO->prepare($sql);
		$statement->bindParam(':startYear', $startYear, PDO::PARAM_INT);
		$statement->bindParam(':endYear', $endYear, PDO::PARAM_INT);
		$statement->execute();
		$movieArray = $statement->fetchAll(PDO::FETCH_ASSOC);
		print_r(json_encode($movieArray));
	}

	catch(PDOException $e) {
	    echo $e->getMessage();
	}

}


if (isset($_GET['markwatched'])) {
	error_log("Get movies.");
	$movieid = $_POST['movieid'];
	markMovieAsWatched($movieid);
}

function markMovieAsWatched($movieid) {
	$sql = 'update tblMovies set blnWatched = 1 where movieID = :movieid';

	try {
		$PDO = db_connect();
		$statement = $PDO->prepare($sql);
		$statement->bindParam(':movieid', $movieid, PDO::PARAM_INT);
		$statement->execute();
		echo 1;
	}

	catch(PDOException $e) {
	    echo $e->getMessage();
	}

}