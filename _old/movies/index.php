<?php 
include_once($_SERVER['DOCUMENT_ROOT'] . "/movies/_functions/db.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/movies/_functions/functions.php");

// getMovieList($startYear = '1980', $endYear ='2020', $genreOne = '', $genreTwo = '', $blnWatched = 0, $order = 1) {
// $movies = getMovieList();
// echo '<pre>'; print_r($movies); echo '</pre>';


?>


<!DOCTYPE html>
<html>
<head>
	
	<title>NEED_A_TITLE</title>
	
	<meta charset="UTF-8">
	<meta name="description" content="NEED_A_DESCRIPTION" />
	<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
	<link rel="stylesheet" href="/movies/_styles/styles.css">
<style>


</style>
	
</head>

<body>

<div class="movie-options">
Start Year:
<br />
<?php
	$currently_selected = 1980; 
	$earliest_year = 1980; 
	$latest_year = date('Y'); 

	echo '<select id="startYear" >';
	foreach ( range( $latest_year, $earliest_year ) as $i ) {
	echo '<option value="'.$i.'"'.($i === $currently_selected ? ' selected="selected"' : '').'>'.$i.'</option>';
	}
	echo '</select>';
?>
<br />
End Year
<br />
<?php
	$currently_selected = date('Y'); 
	$earliest_year = 1980; 
	$latest_year = date('Y'); 

	echo '<select id="endYear" >';
	foreach ( range( $latest_year, $earliest_year ) as $i ) {
	echo '<option value="'.$i.'"'.($i === $currently_selected ? ' selected="selected"' : '').'>'.$i.'</option>';
	}
	echo '</select>';
?>
<br />
Genre
<br />
<select id="genre">
	<option value="" selected>Select A Genre</option>
	<option value="Adventure">Adventure</option>
	<option value="Action">Action</option>
	<option value="Comedy">Comedy</option>
	<option value="Crime">Crime</option>
	<option value="Family">Family</option>
	<option value="Fantasy">Fantasy</option>
	<option value="Horror">Horror</option>
	<option value="Mystery">Mystery</option>
	<option value="Romance">Romance</option>
	<option value="Science Fiction">Science Fiction</option>
</select>
<br />
Include R Rated
<br />
<select id="rated">
	<option value="1">Yes</option>
	<option value="0" selected>No</option>
</select>
<br />
Include Animation<br />
<select id="animation">
	<option value="1">Yes</option>
	<option value="0" selected>No</option>
</select>
<br />
Hide Already Watched
<br />
<select id="watched">
	<option value="1" selected>Yes</option>
	<option value="0">No</option>
</select>
<br />

<a class="button" id="getMovies">GET MOVIES!!!</a>


</div>

<div class="movie-list-area">
	<table class="movie-list">
		<tr>
			<td>Movie - Year - Rating</td>
			<td>Watched?</td>
		</tr>
	</table>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>


<script>
$('body').on('click', 'td.notwatched', function(){
	var movieid = $(this).attr('data-movieid');
	console.log(movieid);

	$.post("/movies/_functions/functions.php?markwatched", {movieid : movieid}, function( data ) {
		// console.log(data);
		if (data == 1) {
			$('tr[data-movieid=' + movieid + ']').remove();	
		}
	});
});



$('#getMovies').on('click', function(){
	var startyear = $('#startYear').val();
	var endyear = $('#endYear').val();
	var genre = $('#genre').val();
	var watched = $('#watched').val();
	var rated = $('#rated').val();
	var animation = $('#animation').val();

	console.log(startyear);
	console.log(endyear);
	console.log(genre);
	console.log(rated);
	console.log(watched);

$.post("/movies/_functions/functions.php?getmovies", {startyear : startyear, endyear : endyear, genre : genre, rated : rated,  watched : watched, animation : animation }, function( data ) {
	// console.log(data);
	$('.movie-list').empty();
	var d = JSON.parse(data);
	// console.log(d);
	var i = 0;



	$.each(d, function() {
		// console.log(d[i]);

		var watched;

		if (d[i].blnWatched == 1) {
			watched = '<td class="watched"><span data-movieid="' + d[i].movieID + '" class="watched">Watched</span></td>';
		} else {
			watched = '<td class="notwatched" data-movieid="' + d[i].movieID + '"><span class="watched">Mark Watched</span></td>';
		}

		$('.movie-list').append('<tr data-movieid="' + d[i].movieID + '"><td class="movie">' + d[i].movie + ' ' + d[i].year + ' (' + d[i].rating + ')</td>' + watched + '</tr>');
		i++;
	});

});


});



</script>
</body>
</html>