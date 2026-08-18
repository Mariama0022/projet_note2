<?php

class Classe
{
    private $id;
    private $etablissement;
    private $nom;

    public function __construct($id = null, $etablissement = null, $nom = null)
    {
        $this->id = $id;
        $this->etablissement = $etablissement;
        $this->nom = $nom;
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

    public function getEtablissement()
    {
        return $this->etablissement;
    }

    public function setEtablissement($etablissement)
    {
        $this->etablissement = $etablissement;
        return $this;
    }

    public function getNom()
    {
        return $this->nom;
    }

    public function setNom($nom)
    {
        $this->nom = $nom;
        return $this;
    }
}