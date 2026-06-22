<?php
namespace Alfeelsham\Wallet\Repository;
use Alfeelsham\Wallet\Entity\Transaction;

use Alfeelsham\Wallet\Config\AbstractRepository;

class TransactionRepository extends AbstractRepository{
   private static ?TransactionRepository $instance=null;
  public static function getInstance():TransactionRepository
  {
    if(self::$instance==null)
    {
        self::$instance=new TransactionRepository();
    }
    return self::$instance;
  }
  private function __construct()
   {
      parent::__construct();
    $this->tableName = "transactions";
    $this->className = Transaction::class;
   }

   public function insert(Transaction $transaction): int
{
    try {
        $pdo = parent::getConnection();

        $cursor = $pdo->prepare(
            "INSERT INTO {$this->tableName}
            (code,montant,dateHeure,type)
            VALUES
            (:code,:montant,:dateHeure,:type)"
        );

        $cursor->execute([
            ":code" => $transaction->getCode(),
            ":montant" => $transaction->getMontant(),
            ":dateHeure" => $transaction->getDateHeure()->format('Y-m-d H:i:s'),
            ":type" => $transaction->getType()->value
        ]);

        parent::closeConnection();

        return $cursor->rowCount();

    } catch (\Throwable $th) {
        return 0;
    }
}

public function selectByCode(string $code): ?Transaction
{
    $pdo = parent::getConnection();

    $cursor = $pdo->prepare(
        "SELECT * FROM {$this->tableName}
         WHERE code=:code"
    );

    $cursor->execute([
        ":code" => $code
    ]);

    $transaction = $cursor->fetchObject($this->className);

    parent::closeConnection();

    return $transaction == false ? null : $transaction;
}
   

}