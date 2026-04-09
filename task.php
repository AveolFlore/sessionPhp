<?php

require_once __DIR__ . '/Services/TaskManager.php';

$cheminFichier = __DIR__ . '/darta/tasks.json';

if (!is_dir(__DIR__ . '/darta')) {
    mkdir(__DIR__ . '/darta', 0755, true);
}

$manager = new TaskManager($cheminFichier);

$erreur = null;

$succes = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['action']) && $_POST['action'] === 'ajouter') {
        $titre = $_POST['titre'] ?? '';

        try {
            $manager->ajouterTache($titre);
            $succes = "Tâche ajoutée avec succès !";

        } catch (Exception $e) {
            $erreur = $e->getMessage();
        }
    }


    if (isset($_POST['action']) && $_POST['action'] === 'terminer') {

        $id = (int)($_POST['id'] ?? 0);

        if ($id > 0) {
            $manager->terminerTache($id);
            $succes = "Tâche marquée comme terminée !";
        }
    }


    if (isset($_POST['action']) && $_POST['action'] === 'supprimer') {

        $id = (int)($_POST['id'] ?? 0);

        if ($id > 0) {
            $manager->supprimerTache($id);
            $succes = "Tâche supprimée.";
        }
    }
}

$taches = $manager->getTaches();

$nombreTaches = count($taches);

?>
<!DOCTYPE html>

<html lang="fr">

<head>
www
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Adapte l'affichage aux écrans mobiles -->

    <title>📋 TodoList PHP</title>
<link rel="stylesheet" href="./css/style.css">
   
</head>

<body>

<div class="container">

    <header>
        <h1>⬛ TodoList</h1>
        <p>Gestion de tâches en PHP orienté objet</p>
    </header>


    <?php if ($erreur): ?>
    <?php if ($erreur): ?>
        <div class="message erreur">
             <?= htmlspecialchars($erreur) ?>
            <?= htmlspecialchars($erreur) ?>" <?php echo erreur ?>
        </div>
    <?php endif; ?>

    <?php if ($succes): ?>
        <div class="message succes">
             <?= htmlspecialchars($succes) ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="" class="formulaire-ajout">
        <input type="hidden" name="action" value="ajouter">

        <input
            type="text"
            name="titre"
            placeholder="Nouvelle tâche..."
            autocomplete="off"
        >
        <button type="submit" class="btn btn-vert">+ Ajouter</button>

    </form>
    <?php
        $terminees = count(array_filter($taches, fn($t) => $t->getStatut() === 'terminé'));
        $enCours = $nombreTaches - $terminees;
    ?>

    <div class="stats">
        <span>Total : <?= $nombreTaches ?></span>
        <span>En cours : <?= $enCours ?></span>
        <span>Terminées : <?= $terminees ?></span>
    </div>

    <?php if (empty($taches)): ?>
        <div class="vide">
            <span>📋</span>
            Aucune tâche pour le moment.<br>
            Ajoutez votre première tâche ci-dessus.
        </div>

    <?php else: ?>

        <ul class="liste-taches">

            <?php foreach ($taches as $tache): ?>

                <?php
                    $estTerminee = $tache->getStatut() === 'terminé';

                    $classeLi = $estTerminee ? 'terminee' : 'en-cours';

                    $classeBadge = $estTerminee ? 'terminee' : 'en-cours';
                ?>

                <li class="tache-item <?= $classeLi ?>">

                    <div class="tache-info">
                        <div class="tache-titre">
                            <?= htmlspecialchars($tache->getTitre()) ?>
                        </div>

                        <div class="tache-meta">
                            <span class="badge <?= $classeBadge ?>">
                                <?= htmlspecialchars($tache->getStatut()) ?>
                            </span>

                            <span>#<?= $tache->getId() ?></span>

                            <span><?= htmlspecialchars($tache->getDateCreation()) ?></span>
                        </div>
                    </div>

                    <div class="tache-actions">

                        <?php if (!$estTerminee): ?>

                            <form method="POST" action="">

                                <input type="hidden" name="action" value="terminer">

                                <input type="hidden" name="id" value="<?= $tache->getId() ?>">

                                <button type="submit" class="btn btn-gris">✓ Terminer</button>

                            </form>

                        <?php endif; ?>

                        <form method="POST" action="">

                            <input type="hidden" name="action" value="supprimer">
                            <input type="hidden" name="id" value="<?= $tache->getId() ?>">

                            <button type="submit" class="btn btn-rouge">✕ Supprimer</button>

                        </form>

                    </div>

                </li>

            <?php endforeach; ?>

        </ul>

    <?php endif; ?>

</div>

</body>
</html>