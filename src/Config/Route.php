<?php
namespace Alfeelsham\Wallet\Config;


use Alfeelsham\Wallet\View\ErreurController;
use Alfeelsham\Wallet\Controller\TransactionController;
use Alfeelsham\Wallet\Controller\WalletController;

final class Route{
    
    private function __construct()
    {
        //
    }
    private static array $routes = [

    "wallet/form" => [
        "controller" => WalletController::class,
        "action" => "form"
    ],

    "wallet/create" => [
        "controller" => WalletController::class,
        "action" => "create"
    ],

    "wallet/depot" => [
        "controller" => WalletController::class,
        "action" => "depot"
    ],

    "wallet/retrait" => [
        "controller" => WalletController::class,
        "action" => "retrait"
    ],

    "wallet/list" => [
        "controller" => WalletController::class,
        "action" => "list"
    ],

    "transaction/list" => [
        "controller" => TransactionController::class,
        "action" => "list"
    ]

];
    public static function resolve(string $uri): void{
    $uriparts = explode('/', $uri);
    
    $lastwo = array_slice($uriparts, -2);
    
    $route = implode('/', $lastwo);
   
    if (isset(self::$routes[$route])) {

        $controllerClass = self::$routes[$route]["controller"];
        $action = self::$routes[$route]["action"];

        $controller = $controllerClass::getInstance();

        $controller->$action();

    }
    else if  ($route=="/"){
        WalletController::getInstance()->index();
    }
     else {

        ErreurController::render();}
}
}
    
  