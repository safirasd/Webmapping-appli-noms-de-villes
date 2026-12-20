# WebMapping Application – French Municipalities 

Author : Safira Said 
<br> Based on Vincent De Oliveira's *Web Programming* course - [Le web de A à Z](https://web.iamvdo.me)
<br> Last updated in March 2026

### Overview

This web mapping application allows users to search for and explore the names and geographical boundaries of municipalities in Metropolitan France and French overseas territories.

### Home Page

The home page provides access to two sections:

- "Login" section in the menu which simulate login page.
- "Map explorer" section redirected users to the map exploration interface, where they can search for French municipalities.

### Map exploration

Users can interact with the map through the following features:

Search for municipalities: Enter the name of one or more municipalities in the search bar.

Display geographical boundaries: Select a municipality from the search results to display its geographical boundaries and an associated popup on the map.

View municipality information: Click on the popup to display the municipality's name and area in square kilometres (km²) in a dedicated information window.

Search for another municipality: Enter a new municipality name in the search bar to clear the previous search.

Explore search filters: Use the menu options to retrieve municipalities based on specific name patterns:

Names starting with "Geo"

Names containing "Ma"

Names ending with "Tic"

These search options use the IGN Geocoding API `https://data.geopf.fr/geocodage/openapi`.

#### Additional Feature

Click the Display Data button  `Afficher données` to view data classifying municipalities according to their area (km²). An information panel appears over the map. Click the button again to close it.

**Additional Notes** : *Pressing the Enter key refreshes the map and clears the current search.*
\
*A dialog box automatically appears when the user enters a query containing a certain number of characters without matching any search results.*

### Technical Environment
**Libraries and Frameworks** :
`LeafletJS` `VueJS`

**Languages** :
`Javascript` `PHP` `HTML` `CSS`

**Data sources** : INSEE, OpenstreetMap
