<?php

declare(strict_types=1);

require_once 'flight/Flight.php';
// require 'flight/autoload.php';

Flight::route('/', function () {
    Flight::render('accueil');
    });

Flight::route('GET /login', function () {
    // user est "null" par défaut
    $user = null;
    Flight::render('login', ['user' => $user]);
});

Flight::route('POST /login', function () {
    $user = $_POST['login'];
    Flight::render('login', ['user' => $user]);

});

Flight::route('/logout', function () {
    $_SESSION = [];
    Flight::redirect('/login');
});

$link = mysqli_connect('localhost', 'root', 'root', 'geobase');
Flight::set('link', $link);

Flight::route('/map', function () {
    $link = Flight::get('link');

    if (isset($_GET['recherche'])) {
        $recherche = $_GET['recherche'];
        $sql = "SELECT nom, insee FROM communes WHERE nom LIKE '$recherche%' LIMIT 10";
        $sql2 = "SELECT nom, insee FROM communes WHERE nom LIKE '%$recherche' LIMIT 10";
        $sql3 = "SELECT nom, insee FROM communes WHERE nom LIKE '%$recherche%' LIMIT 10";  

        $requete = mysqli_query($link, $sql);
        $requete2 = mysqli_query($link, $sql2);
        $requete3 = mysqli_query($link, $sql3);

    $communes = [];
    foreach ($requete as $commune)
        $communes[] = $commune;

       Flight::json($communes);
    } else {
        Flight::render('map');
    }
});

Flight::route('/villes', function () {
    $link = Flight::get('link');
    $commune = [];
    
    $insee = $_GET['insee'];

    $requete = "SELECT st_asgeojson(geometry) AS geom FROM communes WHERE insee = '$insee'";
    $result = mysqli_query($link, $requete);
    $commune = mysqli_fetch_assoc($result);
    $commune['geom'] = json_decode($commune['geom']);
    ini_set('serialize_precision', '-1');

    Flight::json($commune);

});


if (!$link) {
  die('Erreur de connexion');
} else {
  echo '';
}

 
Flight::start();
