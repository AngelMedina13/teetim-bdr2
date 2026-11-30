<?php

/** 
 * @var stdClass $_ Raccourci pour la section texte de cette page. 
 * @var string $langue Code de langue en 2 lettres. 
 */

// Librairie du catalogue de produits.
include('lib/catalogue.lib.php');

// Définir la variable $page pour indiquer la page affichée.
$page = 'teeshirts';

// Inclure la partie de haut de la page.
include('lib/sql.lib.php');
include('parties-communes/entete.php');

/******* GESTION DU TRI ************/
$tri = $_GET['tri'] ?? 'aleatoire';

//remarquez l'utilisation de l'opérateur de COALESCENCE DES VALEURS NULLE (??)
$filtre = $_GET['filtre'] ?? 'tous';


$cnx = connexion();
$themes = obtenirThemes($cnx);
$produits = obtenirProduits($cnx, $filtre, $tri);

// Formatteur des montants d'argent
$formatteurMontants = new NumberFormatter($langue, NumberFormatter::CURRENCY);
?>
<main class="page-produits page-teeshirts">
	<article class="amorce">
		<h1><?= $_->titrePage ?></h1>
		<form class="controle">
			<div class="filtre">
				<label for="filtre">Filtrer par thème : </label>
				<select name="filtre" id="filtre">
					<option value="tous">Tous les produits</option>

					<!-- Gabarit pour le choix d'un thème -->

					<?php foreach ($themes as $unTheme) : ?>
						<option <?= ($unTheme->id == $filtre) ? "selected" : ""; ?>
							 value="<?= $unTheme->id; ?>">
							<?= $unTheme->nom; ?>
						</option>
					<?php endforeach; ?>

				</select>
			</div>
			<div class="tri">
				<label for="tri">Trier par : </label>
				<select name="tri" id="tri">
					<option <?= ($tri == 'RAND()') ? ' selected ' : ''; ?> value="RAND()">Aléatoire</option>
					<option <?= ($tri == 'ventesDESC') ? ' selected ' : ''; ?> value="ventesDESC">Meilleur vendeur</option>
					<option <?= ($tri == 'prixASC') ? ' selected ' : ''; ?> value="prixASC">Prix / ascendant</option>
					<option <?= ($tri == 'prixDESC') ? ' selected ' : ''; ?> value="prixDESC">Prix / descendant</option>

					<!-- Les trois options suivantes sont désactivées pour le moment -->

					<!-- 
					<option <?= ($tri == 'nomASC') ? ' selected ' : ''; ?> value="nomASC">Alpha / ascendant</option>
					<option <?= ($tri == 'nomDESC') ? ' selected ' : ''; ?> value="nomDESC">Alpha / descendant</option>
					<option <?= ($tri == 'dacDESC') ? ' selected ' : ''; ?> value="dacDESC">Nouveauté</option> 
					-->

				</select>
			</div>
		</form>
	</article>
	<article class="principal">
		<!-- Gabarit -->
		<?php foreach ($produits as $prd) :
				$image = ($prd->fichier_image!="") ? $prd->fichier_image : "blanc.png";
				if(!file_exists("images/produits/teeshirts/$image")){
					$image = "noir.png";
				} 
		?>


			<div class="produit">
				<span class="image">
					<img
						src="images/produits/teeshirts/<?= $image; ?>"
						alt="<?= $prd->nom; ?>">
				</span>
				<span class="nom"><?= $prd->nom; ?></span>
				<span class="prix">
					<?= $formatteurMontants->formatCurrency($prd->prix, 'CAD'); ?>
				</span>
			</div>
		<?php endforeach; ?>
	</article>
</main>
<?php include('parties-communes/pied2page.php'); ?>