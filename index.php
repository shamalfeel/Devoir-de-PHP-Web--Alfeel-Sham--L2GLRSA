 <?php
use Alfeelsham\Wallet\Config\Route;


require_once __DIR__."/vendor/autoload.php";

$uri=($_SERVER['REQUEST_URI']);

Route::resolve($uri);
