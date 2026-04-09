<?php

class Task
{

    private int $id;          // L'identifiant unique (nombre entier)
    private string $titre;    // Le titre de la tâche (texte)
    private string $statut;   // "en cours" ou "terminé"
    private string $dateCreation; // La date à laquelle la tâche a été créée

    public function __construct(
        int $id,                        // Le premier argument : l'identifiant (entier obligatoire)
        string $titre,                  // Le deuxième : le titre (texte obligatoire)
        string $statut = 'en cours',    // Le troisième : statut (défaut = "en cours")
        string $dateCreation = ''       // Le quatrième : date (défaut = chaîne vide)
    ) {
        $this->id = $id;

        $this->titre = $titre;

        $this->statut = $statut;

        $this->dateCreation = $dateCreation === '' ? date('Y-m-d') : $dateCreation;
        //  ↑ si vide                             ↑ alors aujourd'hui  ↑ sinon la valeur reçue
    }

    public function getId(): int
    {
        return $this->id; // "return" = envoyer la valeur à celui qui appelle la méthode
    }

    public function getTitre(): string
    {
        return $this->titre;
    }

    public function getStatut(): string
    {
        return $this->statut;
    }

    public function getDateCreation(): string
    {
        return $this->dateCreation;
    }

    public function setStatut(string $statut): void
    {
        $this->statut = $statut; // On écrase l'ancien statut par le nouveau
    }

    public function toArray(): array
    {
        return [
            'id'           => $this->id,           // "id" est la clé, $this->id est la valeur
            'titre'        => $this->titre,
            'statut'       => $this->statut,
            'dateCreation' => $this->dateCreation,
        ];
    }

    public static function fromArray(array $data): Task
    {
        return new Task(
            $data['id'],           // On récupère l'id dans le tableau
            $data['titre'],        // On récupère le titre
            $data['statut'],       // On récupère le statut
            $data['dateCreation']  // On récupère la date
        );
    }
}
