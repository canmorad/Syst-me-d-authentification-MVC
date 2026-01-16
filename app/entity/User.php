<?php
require_once 'C:\wamp64\www\Digital_Garden_Avancee\entity\Theme.php';
class User
{
    private $id;
    private $nomComplet;
    private $nomUtilisateur;
    private $motDePasse;
    private $roles = [];
    private $statut;
    private $dateInscription;

    public function __construct($nomUtilisateur, $motDePasse)
    {
        $this->nomUtilisateur = $nomUtilisateur;
        $this->motDePasse = $motDePasse;
    }

    public function setRoles($roles)
    {
        $this->roles = $roles;
    }

    public function getRoles()
    {
        return $this->roles;
    }

    public function getNomComplet()
    {
        return $this->nomComplet;
    }

    public function getId()
    {
        return $this->id;
    }

    public function getNomUtilisateur()
    {
        return $this->nomUtilisateur;
    }

    public function getMotDePasse()
    {
        return $this->motDePasse;
    }

    public function getStatut()
    {
        return $this->statut;
    }

    public function getDateInscription()
    {
        return $this->dateInscription;
    }

    public function setStatut($statut)
    {
        $this->statut = $statut;
    }

    public function setId($id)
    {
        $this->id = $id;
    }

    public function setMotDePasse($motDePasse)
    {
        $this->motDePasse = $motDePasse;
    }
    public function setNomComplet($nomComplet)
    {
        $this->nomComplet = $nomComplet;
    }

    public function setNomUtilisateur($nomUtilisateur)
    {
        $this->nomUtilisateur = $nomUtilisateur;
    }
}
