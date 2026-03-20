<?php

class Voiture
{
    // Propriétés
    private string $marque;
    private string $modele;
    private int $annee;

    // Constructeur
    public function __construct(string $marque, string $modele, int $annee)
    {
        $this->marque = $marque;
        $this->modele = $modele;
        $this->annee = $annee;
    }

    // Méthode pour afficher les informations
    public function afficherInfos(): void
    {
        echo "Marque : {$this->marque}<br>";
        echo "Modèle : {$this->modele}<br>";
        echo "Année : {$this->annee}<br>";
    }

    // Getter et Setter pour l’année
    public function getAnnee(): int
    {
        return $this->annee;
    }

    public function setAnnee(int $annee): void
    {
        if ($annee > 1885 && $annee <= date("Y") + 1) { // validation simple
            $this->annee = $annee;
        }
    }
}

// Utilisation de la classe
$voiture1 = new Voiture("Toyota", "Corolla", 2020);
$voiture1->afficherInfos();

