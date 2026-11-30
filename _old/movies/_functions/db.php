<?php 

function db_connect() {
    $dsn = "mysql:host=45.33.112.178;dbname=movies;charset=utf8";
    $opt = array(
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    );
    return new PDO($dsn,'drummin','rNvHzdgzvTb7zmPzllRMO-d2E', $opt);
}