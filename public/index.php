<?php
$resultat = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['montant']) && is_numeric($_POST['montant'])) {
    $montant = (float) $_POST['montant'];
    $resultat = $montant * 0.10;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Calcul de remise (10 %)</title>
</head>
<body>
    <h1>Calculateur de remise de 10 %</h1>

    <form method="post" action="">
        <label for="montant">Montant (€) :</label>
        <input type="number" step="0.01" id="montant" name="montant" required>
        <button type="submit">Calculer</button>
    </form>

    <?php if ($resultat !== null) : ?>
        <p>Remise de 10 % : <strong><?= htmlspecialchars((string) $resultat) ?> €</strong></p>
    <?php endif; ?>
</body>
</html>
