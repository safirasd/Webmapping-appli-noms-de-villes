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
    <h1><a href="/">FRENCH CITIES EXPLORER</a></h1>    
    <header id="header">
                <form action="">
                    <button @click.prevent="afficherCount = !afficherCount">Afficher données</button>
                    <input id="barre" type="text" class="form-control fs-2 me-2" v-model="recherche" @input="research">
                    <ul id="communes" v-if="communes.commence_par.length || communes.contient.length 
                    || communes.finit_par.length" @submit-prevent="geocode"> 
                        <li v-if="communes.commence_par.length"><strong>Commence par :</strong></li>
                        <li v-for="commune in communes.commence_par" @click="recupgeom(commune)">
                        {{ commune.nom }} {{ commune.insee }}
                        </li>
                         <li v-if="communes.contient.length"><strong>Contient:</strong></li>
                        <li v-for="commune in communes.contient" @click="recupgeom(commune)">
                          {{ commune.nom }} {{ commune.insee }}  
                        </li>
                         <li v-if="communes.finit_par.length"><strong>Finit par :</strong></li>
                        <li v-for="commune in communes.finit_par" @click="recupgeom(commune)">
                          {{ commune.nom }} {{ commune.insee }}  
                        </li>
                    </ul> 
                    </form> 

                <ul id="surfcom" v-if="afficherCount"> 
                    <p>Classification du nombre de communes par superficie en km²</p>
                    <li>0-36km²: {{ count.classe1 }} communes</li>
                    <li>36-72km²: {{ count.classe2 }} communes </li>
                    <li>72-108km²: {{ count.classe3 }} communes</li>
                    <li>108-144km²: {{ count.classe4 }} communes</li>
                    <li>+ de 144km² : {{ count.classe5 }} communes</li>
                </ul>
                <script src="https://cdn.jsdelivr.net/npm/vue"></script>
    </header>
  
        
    <menu id="menu">
        <ul>           
            <li><strong><a href="/login">Connexion</a></strong></li>
            <li><strong><a href="/map">Explorer la carte</a></strong></li>
            <li><strong><a href="/map?recherche=Geo&option=commence_par">Noms commençant par "Geo"</a></strong></li>
            <li><strong><a href="/map?recherche=ma&option=contient">Noms contenant "ma"</a></strong></li>
            <li><strong><a href="/map?recherche=tic&option=finit_par">Noms finissant par "tic"</a></strong></li>
            <li @click="afficherCount = !afficherCount"> {{ afficherCount ? 'Masquer' : 'Afficher' }} les stats</li>
        </ul>
    </menu>

    <div id="carte">
    <script src="assets/map.js"></script></div>
</body>
</html>