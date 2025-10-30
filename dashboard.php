<?php
session_start();
$numero = $_SESSION[ 'numero'] ?? 'Inconnu';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau De Bord </title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class ="banner">TON TABLEAU DE BORD </div>
        <img src="logo.png" alt="DemoMoney" class="logo">
        <h2> Bienvenue , <?php echo 
        htmlspecialchars($numero); ?></h2>
        <div class ="solde">💰 Solde Gagne : 10000 FCFA </div>

        <div class ="history">
            <h3>🗂🗓 Transactions </h3>
           <div class ="items"> + 10000 fcfa - Virement - 02/08/2025 </div>
           <div class ="items"> - 3500 fcfa - Paiement - 01/08/2025 </div>
        </div>
</div>
    
    </body>
</html>