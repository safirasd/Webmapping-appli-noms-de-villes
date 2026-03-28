<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets\map.css">
    <title>Géolocalisation</title>
</head>

<body>
    <!-- HEADER -->  
<h1><a href="/">Carte & Géolocalisation</a></h1>    
<header id="header">
</header>
<!-- MENU -->
<menu id="menu">
<ul>
    <li><strong><a href="/login">Connexion</a></strong></li>
    <li><strong><a href="/map">Explorer la carte</a></strong></li>
</ul>
</menu>

<!-- CONTENT -->

<main>
    <h3>Identification</h3>

    <?php if ($user == null) { ?>
        <form action="/login" method="post">
        <p>Identifiant : <input type="text" name="login"></p>
        <p>Mot de passe : <input type="password" name="pass"></p>
        <p><button>Connexion</button></p>
    </form>

    <?php } else { ?>
        <p>Connecté! <?= $user ?></p>
        <form action="/logout" method="get">
            <button>Se déconnecter</button>
        </form>
    <?php } ?>
</main>

</body>
</html>
