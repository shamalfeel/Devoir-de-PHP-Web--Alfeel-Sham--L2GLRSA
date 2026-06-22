<?php

namespace Alfeelsham\Wallet\Controller;

use Alfeelsham\Wallet\Config\AbstractController;
use Alfeelsham\Wallet\Services\TransactionService;

class TransactionController extends AbstractController
{
    private static ?TransactionController $instance = null;

    private function __construct()
    {
        
        parent::__construct();
    }

    public static function getInstance(): TransactionController
    {
        if (self::$instance == null) {
            self::$instance = new TransactionController();
        }

        return self::$instance;
    }

    public function form(): void
    {
        $this->render("wallet/form");
    }

    public function list(): void
    {
        $transactions = TransactionService::getInstance()->afficher();

        $this->render("wallet/list", [
            "transactions" => $transactions
        ]);
    }
    public function create(): void
{//
}
}