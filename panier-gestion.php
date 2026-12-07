<?php
//activer la session
session_start();
//Gérer toute l'interactivité du panier
$action = $_GET['action'] ?? false;

include('lib/sql.lib.php');
include('lib/panier.lib.php');

$cnx = connexion();
$idPanier = $_SESSION['idPanier'];

switch($action){
    case 'ajouter':
        //instructions....
        $pid = $_GET['pid'] ?? false;
        if($pid){
            ajouterArticle($cnx, $idPanier, $pid);
        }
        
        break;
    case 'moodifier':
        
        break;

    case 'supprimer':

        break;
    default:
    
}



//Retourner l'utilisateur vers la page panier.php
//redirection d'URL
header("Location: panier.php");
?>