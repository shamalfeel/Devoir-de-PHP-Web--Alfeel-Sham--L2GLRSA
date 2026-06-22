<?php

namespace Alfeelsham\Wallet\Service;

use Alfeelsham\Wallet\Config\AbstractService;
use Alfeelsham\Wallet\Entity\Transaction;
use Alfeelsham\Wallet\Repository\TransactionRepository;

class TransactionService extends AbstractService
{
    private static ?TransactionService $instance = null;

    public static function getInstance(): TransactionService
    {
        if (self::$instance == null) {
            self::$instance = new TransactionService();
        }

        return self::$instance;
    }

    private function __construct()
    {
        parent::__construct();

        $this->repositoryname = TransactionRepository::class;
        $this->repository = TransactionRepository::getInstance();
    }

    public function selectTransactionByCode(string $code): ?Transaction
    {
        return TransactionRepository::getInstance()->selectByCode($code);
    }
}