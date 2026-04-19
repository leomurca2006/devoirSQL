<?php
	require 'connexion.php';

	$sql = "SELECT * FROM favoris";

	if (isset($_GET['search']) && $_GET['search'] != '') {
		$search = $_GET['search'];
		$sql = $sql . " WHERE (nom LIKE '%".$search."%' OR description LIKE '%".$search."%')";
	}

	$triAutorise = ['nom', 'prix'];
	if (isset($_GET['tri']) && in_array($_GET['tri'], $triAutorise)) {
		$tri = $_GET['tri'];
		$sql = $sql . " ORDER BY $tri ASC";
	} else {
		$tri = 'nom';
	}

	$requete = $pdo->prepare($sql);
	$requete->execute();

	$produits = $requete->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    
</head>
<body>
    <title>
        Cartes à collectionner LOL
    </title>
         <ul class="menu">
    <li><a class="menuItem" href="index.html">Ma collection</a></li>
    <li><a class="menuItem" href="page-profil.html">Profil</a></li>
    <li><a class="menuItem" href="ADC.html">ADC</a></li>
    <li><a class="menuItem" href="Support.html">Support</a></li>
    <li><a class="menuItem" href="Midlanner.html">Midlanner</a></li>
    <li><a class="menuItem" href="Jungler.html">Jungler</a></li>
    <li><a class="menuItem" href="Toplanner.html">Toplanner</a></li>
    <li><a class="menuItem" href="Connecter.html">Connecter</a></li>
    <li><a class="menuItem" href="Nous-contacter.html">Model 3D</a></li>
    <li><a class="menuItem" href="Nos-réseaux.html">Cartes</a></li>
    <li><a class="menuItem" href="api.html">Autres</a></li>
  </ul>
  <button class="hamburger">
    <!-- material icons https://material.io/resources/icons/ -->
    <i class="menuIcon material-icons">menu</i>
    <i class="closeIcon material-icons">close</i>
  </button>
        <button class="ChangementDeMode ">dark mode</button>
        <header>
            <article class="presentation-section"><!--permet de regrouiper le header pour leur appliquer des paramètre identiques -->
    <div class="logo">
    <img src="Bon-logo-Lol.png" alt="Logo de LOL" style="width: 75px;height: 75;">
    </div>
        <div class="Titre_du_site">
            <h1>
                LOL c'est bien
            </h1>
        </div>
        <div class="barre-de-recherche"><!--permet de rechercher-->
            <input type="text" placeholder="Search..">
        </div>
        </article>
        <article class="Menu-déroulant"><!--Trier les différentes catégories du site-->
            <div class="topnav">
                <div class="Ma-collection">
                   <a href="index.html">Ma collection</a>   
                </div>
                <div class="Profil">
  <a class="active" href="page-profil.html">Profil</a>
  </div>
 <div class="ADC">
    <img src="Logo adc.png" alt="Logo ADC" style="width: 30px;height: 30px;">
  <a href="ADC.html">ADC</a>
  </div>
  <div class="Support">
    <img src="Logo support.png" alt="Logo support" style="width: 30px;height: 30px;">
  <a href="Support.html">Support</a>
  </div>
  <div class="Midlanner">
    <img src="Logo midlanner LOL.png" alt="Logo Midlanner" style="width: 30px;height: 30px;">
    <a href="Midlanner.html">Midlanner</a>
    </div>
    <div class="Jungler">
    <img src="Logo jungler lol.jpeg" alt="Logo Midlanner" style="width: 30px;height: 30px;">
    <a href="Jungler.html">Jungler</a>
    </div>
    <div class="Toplanner">
    <img src="Logo toplane Lol.jpg" alt="Logo Midlanner" style="width: 30px;height: 30px;">
    <a href="Toplanner.html">Toplanner</a>
    </div>
    <div class="Connecter">
    <a href="Connecter.html">Connecter</a>
    </div>
    <div class="Nous-contacter">
    <a href="Nous-contacter.html">Model3D</a>
    </div>
    <div class="Nos-réseaux">
    <a href="Nos-réseaux.html">Cartes</a>
    </div>
        <div class="API">
    <a href="api.html">Autres</a>
    </div>
            <div class="Favoris">
    <a href="panier.php">favoris</a>
    </div>
    </div>
        </article>
        </header>
        <main>


        </main>
        <footer>
            <div class="ABCDE">
            </div>
            
        </footer>
        <script src="main.js">
    </script>
</body>
</html>



<!DOCTYPE html>
<html>
<head>
	<title>Mes favorie</title>
</head>
<body>
	<h1>Bienvenue sur vos favoris</h1>
	<h2>Vos favoris :</h2>

	<form method="GET" action="favoris.php">
		<label>Trier par : </label>
			<select name="tri" onchange="this.form.submit()">
				<option value="nom" <?php echo $tri === 'nom' ?  'selected' : '';?>>Nom</option>
				<option value="prix" <?php echo $tri === 'prix' ?  'selected' : '';?>>Prix</option>
			</select>

			<input type="text" name="search" placeholder="Votre recherche">
			<button type="submit">Rechercher</button>
	</form>

	<ul>
	<?php
		foreach($produits as $produit) {
			echo "<li>";
			echo $produit['nom'] . ' - ' . $produit['prix'] . ' € / Stock : ' . $produit['stock'] . "<br>";
			echo $produit['description'];
			echo "<a href='delete.php?id=".$produit['id']."' onclick=\"return confirm('Supprimer ce produit ?')\"> Supprimer </a>";
			echo "<a href='update.php?id=".$produit['id']."'> Modifier </a>";
			echo "</li>";
		}
	?>
	</ul>

	<a href="create.php">Ajouter un nouveau produit</a>

</body>
</html>
