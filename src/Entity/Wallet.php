<?php
namespace Alfeelsham\Wallet\Entity;
use Alfeelsham\Wallet\Entity\Transaction;
class Wallet
{
    private string $nom;
    private string $prenom;
    private string $telephone;
    private string $code;
    private float $solde;
    private array $transactions = [];

    public function __construct(
        string $nom,
        string $prenom,
        string $telephone,
        string $code,
        float $solde = 0
    ) {
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->telephone = $telephone;
        $this->code = $code;
        $this->solde = $solde;
    }

    // Getters

    public function getNom(): string
    {
        return $this->nom;
    }

    public function getPrenom(): string
    {
        return $this->prenom;
    }

    public function getTelephone(): string
    {
        return $this->telephone;
    }

    public function getCode(): string
    {
        return $this->code;
    }

    public function getSolde(): float
    {
        return $this->solde;
    }

    // Setters

    public function setNom(string $nom): void
    {
        $this->nom = $nom;
    }

    public function setPrenom(string $prenom): void
    {
        $this->prenom = $prenom;
    }

    public function setTelephone(string $telephone): void
    {
        $this->telephone = $telephone;
    }

    public function setCode(string $code): void
    {
        $this->code = $code;
    }

    public function setSolde(float $solde): void
    {
        $this->solde = $solde;
    }

    

    public function deposer(float $montant): void
    {
        $this->solde += $montant;
    }

    public function retirer(float $montant): void
    {
        $this->solde -= $montant;
    }

    public function ajouterUneTransaction(Transaction $transaction): void
{
    $this->transactions[] = $transaction;
}

    public function getTransactions(): array
    {
        return $this->transactions;
    }
    public function __toString(): string
{
    return "nom='" . $this->nom . "', " .
           "prenom='" . $this->prenom . "', " .
           "telephone='" . $this->telephone . "', " .
           "code='" . $this->code . "', " .
           "solde=" . $this->solde ;
           
}
}