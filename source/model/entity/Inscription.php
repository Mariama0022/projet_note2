<?php

class Inscription
{
    private $id;
    private $eleve;
    private $annee;
    private $classe;
    private $utilisateur;

    public function __construct(
        $id = null,
        $eleve = null,
        $annee = null,
        $classe = null,
        $utilisateur = null
    ) {
        $this->id = $id;
        $this->eleve = $eleve;
        $this->annee = $annee;
        $this->classe = $classe;
        $this->utilisateur = $utilisateur;
    }

    public function getId()
    {
        return $this->id;
    }

    public function setId($id)
    {
        $this->id = $id;
        return $this;
    }

    public function getEleve()
    {
        return $this->eleve;
    }

    public function setEleve($eleve)
    {
        $this->eleve = $eleve;
        return $this;
    }

    public function getAnnee()
    {
        return $this->annee;
    }

    public function setAnnee($annee)
    {
        $this->annee = $annee;
        return $this;
    }

    public function getClasse()
    {
        return $this->classe;
    }

    public function setClasse($classe)
    {
        $this->classe = $classe;
        return $this;
    }

    public function getUtilisateur()
    {
        return $this->utilisateur;
    }

    public function setUtilisateur($utilisateur)
    {
        $this->utilisateur = $utilisateur;
        return $this;
    }
}