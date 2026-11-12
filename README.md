# Application Webcartographique des noms de communes de France Métropolitaine et des territoires ultra-marins 

Auteur : Safira Said 
<br> D'après le cours de *Programmation* de Vincent De Oliveira - [Le web de A à Z](https://web.iamvdo.me)
<br> Édité en mars 2026


Vous trouverez en page d'accueil :
- La page "connexion" dans le menu qui n'est autre qu'une simulation de connexion.
- La page "explorer la carte" qui vous redirige vers la rubrique dédiée à la recherche des noms de communes françaises.

### Exploration de la carte

Taper sur la barre de recherche le nom de la/des commune(s) qui vous intéresse. 
\
Cliquer sur la commune de votre choix dans la liste afin de faire apparaître sa géométrie et le popup. En cliquant sur le pop-up, le nom de la commune et sa superficie en km² s'affichent sur la petite fenêtre.
\
Saisir une autre commune sur la barre de recherche pour vider l'ancienne requête.
\
Cliquer sur les options du Menu pour afficher les communes "Noms commençant par 'Geo'", "Noms contenant 'Ma'" et "Noms finissant par 'Tic'" via l'API `https://data.geopf.fr/geocodage/openapi`.

#### Fonctionnalité supplémentaire
Cliquer sur le bouton `Afficher données` pour visualiser les données sur la classification des communes par superficie en km². Un panneau apparaît par-dessus la carte avec les informations. Pour désactiver le panneau, recliquer sur le bouton. 

**Note** : *Lorsque l'on clique* `Entrée`, *la carte s'actualise et vide la recherche.*
\
*Une boîte de dialogue s'affiche automatiquement dès que l'utilisateur saisit un certain nombre de caractères qui ne matche avec aucun résultat.*

### Environnement
**Librairies** :
`LeafletJS` `VueJS`

**Langage** :
`Javascript` `PHP` `HTML` `CSS`

**Data source** : INSEE, OpenstreetMap
