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
        $sql2 = "SELECT nom, insee FROM communes WHERE nom LIKE '%$recherche%' LIMIT 10";  
        $sql3= "SELECT nom, insee FROM communes WHERE nom LIKE '%$recherche' LIMIT 10";
        

        $requete = mysqli_query($link, $sql);
        $requete2 = mysqli_query($link, $sql2);
        $requete3 = mysqli_query($link, $sql3);

        $com_commence_par = [];
        foreach ($requete as $commune)
            $com_commence_par[] = $commune;

        $com_contient = [];
        foreach ($requete2 as $commune)
            $com_contient[] = $commune;

        $com_finit_par = [];
        foreach ($requete3 as $commune)
            $com_finit_par[] = $commune;

        $communes = [
            'commence_par' => $com_commence_par,
            'contient' => $com_contient,
            'finit_par' => $com_finit_par,
            ];

       Flight::json($communes);
    } else {
        Flight::render('map');
    }
});

Flight::route('/villes', function () {
    $link = Flight::get('link');
    $commune = [];
    
    $insee = $_GET['insee'];

    $requete = "SELECT ST_AsGeoJSON(geometry) AS geom,
    ST_X(ST_Centroid(geometry)) AS lon, ST_Y(ST_Centroid(geometry)) AS lat
    FROM communes WHERE insee = '$insee'";

    $result = mysqli_query($link, $requete);
    if (!$result) {
        die('ERREUR SQL' . mysqli_error($link));
    }
    $commune = mysqli_fetch_assoc($result);
    if ($commune) {
        $commune['geom'] = json_decode($commune['geom']);
        $commune['lon'] = floatval($commune['lon']);
        $commune['lat'] = floatval($commune['lat']);}

    ini_set('serialize_precision', '-1');
    Flight::json($commune);

});


if (!$link) {
  die('Erreur de connexion');
} else {
  echo '';
}

 
Flight::start();
