var map = L.map('carte').setView([48.85, 2.35], 13);

L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
}).addTo(map);

let research = L.geoJSON().addTo(map);
let marker = L.geoJSON().addTo(map);
let geomCommune = L.geoJSON().addTo(map);

Vue.createApp({
    data() {
        return {
            recherche: '',
            communes: {
            'commence_par': [],
            'contient': [],
            'finit_par': [],
            },
        };
    },

    methods: {
        geocode() {
            let url = this.recherche;
            fetch(`https://data.geopf.fr/geocodage/search?q=${url}`)
                .then(result => result.json())
                .then(donnees => {
                    research.clearLayers()
                    research.addData(donnees);
                });
        },

        research() {
            let url = '/map?recherche=' + this.recherche;
            fetch(url)
                .then(result => result.json())
                .then(donnees => {
                    if (donnees.commence_par.length === 0 &&
                        donnees.contient.length === 0 &&
                        donnees.finit_par.length === 0) {
                        alert('Aucune commune trouvée');
                    }
                        this.communes = donnees;
                });
            },

        recupgeom(commune) {
            this.communes = {
                'commence_par': [],
                'contient': [],
                'finit_par': [],
                };
            this.recherche = commune.nom;
            let url ='/villes?insee=' + commune.insee; 
            fetch(url)
                .then(result => result.json())
                .then(donnees => {
                    geomCommune.clearLayers();
                    geomCommune.addData(donnees.geom);
                    let bounds = geomCommune.getBounds();
                    map.fitBounds(bounds);

                    let surfareakm2 = (donnees.area/100).toFixed(2);
                    marker.clearLayers();
                    L.marker([donnees.lat, donnees.lon]).addTo(marker).bindPopup(commune.nom + ' - ' + surfareakm2 + 'km²');
                    })
                    .catch(error => {
                        console.error('Erreur:', error);
                    });
            }
        },

}).mount('#header');