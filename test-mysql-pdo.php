<?php
$thm = $_GET['thm'] ?? 1;
$nb = intval($_GET['nb']) ?? 10;

//étape1 connexion à la BD MySQL
//mini étape 0 : définir définir le DSN (Data Source Name)
$cnx = new mysqli('db', 'teetim', 'teetim', 'teetim');
$dsn = "mysql:host=db;dbname=teetim;charset=utf8mb4";//chaine spécifique à MySQL
$cnx = new PDO($dsn, 'teetim', 'teetim', [
    PDO::ATTR_ERRMODE=> PDO::ERRMODE_SILENT,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ
]);

//Étape 2 écrire et préparer une requête ****paramétrée**** SQL
$sql = "SELECT nom, prix, ventes FROM produit WHERE thm_id=? LIMIT $nb";
$reqParametree = $cnx->prepare($sql);
   

//Étape 3 : soumettre la requête SQL au serveur MySQL
$resultat = $reqParametree->execute([$thm]);
$enregistrements = $reqParametree->fetchAll(PDO::FETCH_OBJ);
//Déboguer


?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test intégration PHP/MySQL</title>
</head>
<body>
    <h2>10 produits par thème </h2>
    
        <?php foreach ($enregistrements as $ligne) : ?>
        <div>
            <span><?= $ligne->nom; ?> </span> /
            <span><?= $ligne->prix; ?>  </span> /
            <span><?= $ligne->ventes; ?>  </span> 
        </div>
        <?php endforeach; ?>

</body>
</html>