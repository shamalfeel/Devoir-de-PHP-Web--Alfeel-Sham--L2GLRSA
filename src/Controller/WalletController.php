<?php

namespace Alfeelsham\Wallet\Controller;

use Alfeelsham\Wallet\Config\AbstractController;
use Alfeelsham\Wallet\Entity\Wallet;
use Alfeelsham\Wallet\Services\WalletService;
use Alfeelsham\Wallet\Config\Validator;
class WalletController extends AbstractController
{
    private static ?WalletController $instance = null;

    private function __construct()
    {
       
        parent::__construct();
    }

    public static function getInstance(): WalletController
    {
        if (self::$instance == null) {
            self::$instance = new WalletController();
        }

        return self::$instance;
    }

    public function create(): void
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            $errors = Validator::validate(
            $_POST,
            [
                'nom' => ['required'],
                'prenom' => ['required'],
                'telephone' => ['required', 'unique'],
                'code' => ['required', 'unique'],
                'solde' => ['required']
            ],
            WalletService::class
        );

        if(count($errors) > 0){

            $this->render("wallet/index",[
                "errors"=>$errors,
                "old"=>$_POST
            ]);

            exit;
        }

        $wallet = new Wallet();

        $wallet->setNom(trim($_POST['nom']));
        $wallet->setPrenom(trim($_POST['prenom']));
        $wallet->setTelephone(trim($_POST['telephone']));
        $wallet->setCode(trim($_POST['code']));
        $wallet->setSolde((float)$_POST['solde']);

        WalletService::getInstance()->ajouter($wallet);

        header("Location: /wallet/index");
        exit;
    }
        }
    

    public function depot(): void
{
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $errors = Validator::validate(
            $_POST,
            [
                'telephone' => ['required', 'exists'],
                'montant' => ['required', 'positive']
            ],
            WalletService::class
        );

        if (count($errors) > 0) {

            $this->render("wallet/index", [
                "errors" => $errors,
                "old" => $_POST
            ]);

            exit;
        }

        $telephone = trim($_POST['telephone']);
        $montant = (float) $_POST['montant'];

        WalletService::getInstance()
            ->faireDepot($telephone, $montant);

        header("Location: /wallet/index");
        exit;
    }
}

    public function retrait(): void
{
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $errors = Validator::validate(
            $_POST,
            [
                'telephone' => ['required', 'exists'],
                'montant' => ['required', 'positive']
            ],
            WalletService::class
        );

        $telephone = trim($_POST['telephone']);
        $montant = (float) $_POST['montant'];

        if (count($errors) == 0) {

            $wallet = WalletService::getInstance()
                ->getByTelephone($telephone);

            $frais = $montant * 0.01;

            if ($frais > 5000) {
                $frais = 5000;
            }

            $total = $montant + $frais;

            if ($wallet->getSolde() < $total) {
                $errors["montant"] =
                    "Solde insuffisant";
            }
        }

        if (count($errors) > 0) {

            $this->render("wallet/index", [
                "errors" => $errors,
                "old" => $_POST
            ]);

            exit;
        }

        WalletService::getInstance()
            ->faireRetrait($telephone, $montant);

        header("Location: /wallet/index");
        exit;
    }
}

    public function form(): void
    {
        $this->render("wallet/form");
    }

    public function list(): void
    {
        $wallets = WalletService::getInstance()->afficher();

        $this->render("wallet/list", [
            "wallets" => $wallets
        ]);
    }
    public function index(): void
    {
        $this->render("wallet/index");
    }
}