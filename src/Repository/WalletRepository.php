<?php

namespace Alfeelsham\Wallet\Repository;
use Alfeelsham\Wallet\Config\AbstractRepository;
use Alfeelsham\Wallet\Entity\Wallet;

class WalletRepository extends AbstractRepository
{
    private static ?WalletRepository $instance = null;

    public static function getInstance(): WalletRepository
    {
        if (self::$instance == null) {
            self::$instance = new WalletRepository();
        }

        return self::$instance;
    }

    private function __construct()
    {
        parent::__construct();
        $this->tableName = "wallets";
        $this->className = Wallet::class;
    }

    public function insert(Wallet $wallet): int
    {
        try {

            $pdo = parent::getConnection();

            $cursor = $pdo->prepare(
                "INSERT INTO {$this->tableName}
                (nom,prenom,telephone,code,solde)
                VALUES
                (:nom,:prenom,:telephone,:code,:solde)"
            );

            $cursor->execute([
                ":nom" => $wallet->getNom(),
                ":prenom" => $wallet->getPrenom(),
                ":telephone" => $wallet->getTelephone(),
                ":code" => $wallet->getCode(),
                ":solde" => $wallet->getSolde()
            ]);

            parent::closeConnection();

            return $cursor->rowCount();

        } catch (\Throwable $th) {
            return 0;
        }
    }

    public function selectByTelephone(string $telephone): ?Wallet
    {
        $pdo = parent::getConnection();

        $cursor = $pdo->prepare(
            "SELECT * FROM {$this->tableName}
            WHERE telephone=:telephone"
        );

        $cursor->execute([
            ":telephone" => $telephone
        ]);

        $wallet = $cursor->fetchObject($this->className);

        parent::closeConnection();

        return $wallet == false ? null : $wallet;
    }

    public function selectByCode(string $code): ?Wallet
    {
        $pdo = parent::getConnection();

        $cursor = $pdo->prepare(
            "SELECT * FROM {$this->tableName}
            WHERE code=:code"
        );

        $cursor->execute([
            ":code" => $code
        ]);

        $wallet = $cursor->fetchObject($this->className);

        parent::closeConnection();

        return $wallet == false ? null : $wallet;
    }
}