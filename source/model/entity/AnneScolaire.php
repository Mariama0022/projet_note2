<?php

class AnneeScolaire
{
    private $id;
    private $annee;

    public function __construct($id = null, $annee = null)
    {
        $this->id = $id;
        $this->annee = $annee;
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

    public function getAnnee()
    {
        return $this->annee;
    }

    public function setAnnee($annee)
    {
        $this->annee = $annee;
        return $this;
    }
}