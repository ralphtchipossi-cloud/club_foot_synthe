<?php
require_once 'config.php';

$stmt = $pdo->query("SELECT * FROM categories ORDER BY ordre");
$categories = $stmt->fetchAll();

$matchsParCategorie = [];
foreach ($categories as $cat) {
    $stmt = $pdo->prepare("SELECT * FROM matchs WHERE categorie_id = ? ORDER BY date_match DESC LIMIT 5");
    $stmt->execute([$cat['id']]);
    $matchsParCategorie[$cat['id']] = $stmt->fetchAll();
}

$stmt = $pdo->query("SELECT * FROM coupe_monde ORDER BY points DESC");
$coupeMonde = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FC Grand Synthe - Foot Traditionnel</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <div class="logo">
        <img src="logo.png" alt="Logo FC Grand Synthe" onerror="this.src='https://via.placeholder.com/80x80?text=Logo'">
        <h1>FC Grand Synthe</h1>
    </div>
    <nav>
        <a href="index.php" class="active">Foot Traditionnel</a>
        <a href="../esport/index.php">Esport</a>
        <a href="../contact.php">Contact</a>
    </nav>
</header>

<main>
    <section class="coupe-monde">
        <h2>🏆 Coupe du Monde 2026</h2>
        <div class="classement">
            <table>
                <thead>
                    <tr><th>Équipe</th><th>Points</th><th>Phase</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($coupeMonde as $equipe): ?>
                    <tr>
                        <td><?= htmlspecialchars($equipe['equipe']) ?></td>
                        <td><?= $equipe['points'] ?></td>
                        <td><?= htmlspecialchars($equipe['phase']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <?php foreach ($categories as $cat): ?>
    <section class="categorie" id="cat-<?= $cat['id'] ?>">
        <h2><?= htmlspecialchars($cat['nom']) ?></h2>
        
        <div class="matchs">
            <h3>📅 Derniers résultats</h3>
            <?php if (count($matchsParCategorie[$cat['id']]) > 0): ?>
                <ul>
                <?php foreach ($matchsParCategorie[$cat['id']] as $match): ?>
                    <li>
                        <?= date('d/m/Y', strtotime($match['date_match'])) ?> : 
                        <?= htmlspecialchars($match['equipe_dom']) ?> 
                        <strong><?= $match['score_dom'] ?> - <?= $match['score_ext'] ?></strong> 
                        <?= htmlspecialchars($match['equipe_ext']) ?>
                        <?php if ($match['lieu']): ?> (<?= htmlspecialchars($match['lieu']) ?>)<?php endif; ?>
                    </li>
                <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p>Aucun résultat pour le moment.</p>
            <?php endif; ?>
        </div>

        <?php if ($cat['nom'] == 'Babyfoot'): ?>
        <div class="tournoi">
            <h3>⚽ Tournoi babyfoot</h3>
            <p>Prochain tournoi : <strong>Samedi 30 mai 2026</strong></p>
            <button class="btn-inscription" data-categorie="babyfoot">S'inscrire</button>
        </div>
        <?php endif; ?>
    </section>
    <?php endforeach; ?>
</main>

<footer>
    <p>© 2026 FC Grand Synthe - Tous droits réservés</p>
</footer>

<script src="script.js"></script>
</body>
</html>