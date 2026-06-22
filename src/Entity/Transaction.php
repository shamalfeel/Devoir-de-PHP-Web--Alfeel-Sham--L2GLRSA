<?php
namespace  Alfeelsham\Wallet\Entity;
use DateTime;
use Alfeelsham\Wallet\Entity\TypeTransaction;
class Transaction
{
    private string $code;
    private float $montant;
    private DateTime $dateHeure;
    private TypeTransaction $type;

    public function __construct(string $code,float $montant,DateTime $dateHeure,TypeTransaction $type) {
        $this->code = $code;
        $this->montant = $montant;
        $this->dateHeure = $dateHeure;
        $this->type = $type;
    }

    //Getters

    public function getCode(): string
    {
        return $this->code;
    }

    public function getMontant(): float
    {
        return $this->montant;
    }

    public function getDateHeure(): DateTime
    {
        return $this->dateHeure;
    }

    public function getType(): TypeTransaction
    {
        return $this->type;
    }

    // Setters

    public function setCode(string $code): void
    {
        $this->code = $code;
    }

    public function setMontant(float $montant): void
    {
        $this->montant = $montant;
    }

    public function setDateHeure(DateTime $dateHeure): void
    {
        $this->dateHeure = $dateHeure;
    }

    public function setType(string $type): void
    {
        $this->type = $type;
    }

    public function __toString(): string
{
    return "code='" . $this->code . "', " .
           "montant=" . $this->montant . ", " .
           "dateHeure=" . $this->dateHeure->format('Y-m-d H:i:s') . ", " .
           "type=" . $this->type->value ;

}
}