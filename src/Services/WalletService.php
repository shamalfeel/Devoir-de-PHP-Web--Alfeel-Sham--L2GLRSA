<?php

namespace Alfeelsham\Wallet\Service;

use Alfeelsham\Wallet\Config\AbstractService;
use Alfeelsham\Wallet\Entity\Wallet;
use Alfeelsham\Wallet\Repository\WalletRepository;

class WalletService extends AbstractService
{
    private static ?WalletService $instance = null;

    public static function getInstance(): WalletService
    {
        if (self::$instance == null) {
            self::$instance = new WalletService();
        }

        return self::$instance;
    }

    private function __construct()
    {
        parent::__construct();

        $this->repositoryname = WalletRepository::class;
        $this->repository = WalletRepository::getInstance();
    }

    public function selectWalletByCode(string $code): ?Wallet
    {
        return WalletRepository::getInstance()
            ->selectByCode($code);
    }

    public function selectWalletByTelephone(string $telephone): ?Wallet
    {
        return WalletRepository::getInstance()->selectByTelephone($telephone);
    }
}