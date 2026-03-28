<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
     integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
     crossorigin=""/>
     <link rel="stylesheet" href="assets/map.css">
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
     integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
     crossorigin=""></script>
    <title>Carte</title>
</head>
<body> 
    <h1><a href="/">Carte & Géolocalisation</a></h1>    
    <header id="header">
                <form action="">
                    <input type="text" class="form-control fs-2 me-2" v-model="recherche" @input="autocomplete"> 
                        <ul id="communes" v-if="communes.length" @click="geocode"> 
                        <li v-for="commune in communes" @click="recupgeom(commune)">
                        {{ commune.nom }} {{ commune.insee }}
                        </li>
                    </ul>
                </form> 
    </header>
        <script src="https://cdn.jsdelivr.net/npm/vue"></script>
  

    <menu id="menu">
        <ul>
            <li><strong><a href="/login">Connexion</a></strong></li>
            <li><strong><a href="/map">Explorer la carte</a></strong></li>
        </ul>
    </menu>

    <div id="carte">
    <script src="assets/map.js"></script></div>
</body>
</html>