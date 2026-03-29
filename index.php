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
        $commence_par = [];
        $contient = [];
        $finit_par = [];

        if (isset($_GET['option'])) {
            $option = $_GET['option'];

        if ($option === 'commence_par') {
            $sql = "SELECT nom, insee FROM communes WHERE nom LIKE '$recherche%' LIMIT 10";
            $result = mysqli_query($link, $sql);
            foreach ($result as $commune)
                $commence_par[] = $commune;
        }
        
        if ($option === 'contient') {
            $sql2 = "SELECT nom, insee FROM communes WHERE nom LIKE '%$recherche%' LIMIT 10";  
            $result = mysqli_query($link, $sql2);        
            foreach ($result as $commune)
                $contient[] = $commune;
        }
        
        if ($option === 'finit_par') {
            $sql3 = "SELECT nom, insee FROM communes WHERE nom LIKE '%$recherche' LIMIT 10";
            $result = mysqli_query($link, $sql3);
            foreach ($result as $commune)
                $finit_par[] = $commune;}

        } else {
            $sql = "SELECT nom, insee FROM communes WHERE nom LIKE '$recherche%' LIMIT 10";
            $result = mysqli_query($link, $sql);
            foreach ($result as $commune)
                $commence_par[] = $commune;

            $sql2 = "SELECT nom, insee FROM communes WHERE nom LIKE '%$recherche%' LIMIT 10";  
            $result = mysqli_query($link, $sql2);        
            foreach ($result as $commune)
                $contient[] = $commune;

            $sql3 = "SELECT nom, insee FROM communes WHERE nom LIKE '%$recherche' LIMIT 10";
            $result = mysqli_query($link, $sql3);
            foreach ($result as $commune)
                $finit_par[] = $commune; 
            }
        
        
            $communes = [
                'commence_par' => $commence_par,
                'contient' => $contient,
                'finit_par' => $finit_par,
            ];
        
            Flight::json($communes);

        } elseif (isset($_GET['surfcount'])) {
            $requete = "SELECT COUNT(CASE WHEN surface < 3600 THEN 1 END) AS classe1, 
                       COUNT(CASE WHEN surface >= 3600 AND surface < 7200 THEN 1 END) AS classe2, 
                       COUNT(CASE WHEN surface >= 7200 AND surface < 10800 THEN 1 END) AS classe3, 
                       COUNT(CASE WHEN surface >= 10800 AND surface < 14400 THEN 1 END) AS classe4, 
                       COUNT(CASE WHEN surface >= 14400 THEN 1 END) AS classe5 FROM communes";
            $result = mysqli_query($link, $requete);
            $surfcount = mysqli_fetch_assoc($result);

        Flight::json($surfcount);

    } else {
        Flight::render('map');
    }
});

Flight::route('/villes', function () {
    $link = Flight::get('link');
    $commune = [];
    
    $insee = $_GET['insee'];

    $requete = "SELECT ST_AsGeoJSON(geometry) AS geom,
    ST_X(ST_GeomFromText(ST_AsText(ST_Centroid(geometry)),4326)) AS lon, 
    ST_Y(ST_GeomFromText(ST_AsText(ST_Centroid(geometry)),4326)) AS lat,
    surface AS area
    FROM communes WHERE insee = '$insee'";

    $result = mysqli_query($link, $requete);
    if (!$result) {
        die('ERREUR SQL' . mysqli_error($link));
    }
    $commune = mysqli_fetch_assoc($result);
    if ($commune) {
        $commune['geom'] = json_decode($commune['geom']);
        $commune['lon'] = floatval($commune['lon']);
        $commune['lat'] = floatval($commune['lat']);
        $commune['area'] = floatval($commune['area']);
        }

    ini_set('serialize_precision', '-1');
    Flight::json($commune);

});


if (!$link) {
  die('Erreur de connexion');
} else {
  echo '';
}

 
Flight::start();
