<?php
require_once __DIR__ . '/../tasks.php';

class TaskManager
{
    private string $fichier;
    private array $taches = [];

    public function __construct(string $fichier)
    {
        $this->fichier = $fichier;

        $this->chargerDepuisFichier();
    }

  
    private function chargerDepuisFichier(): void
    {
        if (!file_exists($this->fichier)) {
            return; 
        }

        $contenuJSON = file_get_contents($this->fichier);

        $tableau = json_decode($contenuJSON, true);

        $tableau = $tableau ?? [];

        $this->taches = [];

        foreach ($tableau as $donneesTache) {
            $this->taches[] = Task::fromArray($donneesTache);
        }
    }

    private function sauvegarderDansFichier(): void
    {
        $tableau = [];

        foreach ($this->taches as $tache) {
            $tableau[] = $tache->toArray();
        }

        $contenuJSON = json_encode($tableau, JSON_PRETTY_PRINT);

        file_put_contents($this->fichier, $contenuJSON);
    }
    private function genererNouvelId(): int
    {
        if (empty($this->taches)) {
            return 1; // La première tâche aura l'id 1
        }

        $maxId = 0; // On commence à 0

        foreach ($this->taches as $tache) {
            if ($tache->getId() > $maxId) {
                $maxId = $tache->getId(); // On garde l'id le plus grand trouvé
            }
        }

        return $maxId + 1; // Le nouvel id est le max + 1
    }

    public function ajouterTache(string $titre): void
    {
        $titre = trim($titre);

        if (empty($titre)) {
            throw new Exception("Le titre de la tâche ne peut pas être vide.");
        }

        $nouvelId = $this->genererNouvelId();

        $nouvelleTache = new Task($nouvelId, $titre);

        $this->taches[] = $nouvelleTache;

        $this->sauvegarderDansFichier();
    }


    public function getTaches(): array
    {
        return $this->taches;
    }

    public function supprimerTache(int $id): void
    {
        foreach ($this->taches as $cle => $tache) {
            if ($tache->getId() === $id) {
                unset($this->taches[$cle]);
                $this->sauvegarderDansFichier();

                return; 
            }
        }
    }

    // MÉTHODE PUBLIQUE : terminerTache()
    public function terminerTache(int $id): void
    {
        foreach ($this->taches as $tache) {
            if ($tache->getId() === $id) {
                $tache->setStatut('terminé');

                $this->sauvegarderDansFichier();

                return; 
            }
        }
    }
}
