<?php
include_once($_SERVER['DOCUMENT_ROOT'] . "/_functions/db.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/_functions/functions.php");

error_log('start');
$url = 'http://movies.local:8888/_files/movie_ids_02_28_2020.json';
$info = file($url);

foreach ($info as $i) {
	$x = json_decode($i, true);
	echo '<pre>'; print_r($x); echo '</pre>';
}
// echo $info[10];
// echo '<pre>'; print_r($info); echo '</pre>';
// $info = json_decode($info, true);
// echo '<pre>'; print_r($info); echo '</pre>';
error_log('finish');