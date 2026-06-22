<?php 
namespace Alfeelsham\Wallet\Config;
abstract class AbstractRepository{
    protected string $tableName;
     protected string $className;
    private  \PDO|null $pdo=null;
    protected function __construct()
    {

    }

    public  function getConnection():\PDO
    {
        try{
           self::$pdo = new \PDO("pgsql:host=localhost;port=5432;dbname=Project2", "postgres", "sham7741");
           
         }catch(\Exception $e){
            echo "Erreur de connection : ";
            echo $e->getMessage();
        }
         return $this->pdo;
    }

    public  function closeConnection():void
    {
        $this->pdo=null;
    }

    public  function selectAll():array
    {
        $pdo = $this->getConnection();
        $cursor = $pdo->query("select * from {$this->tableName}");
        $users=$cursor->fetchAll(\PDO::FETCH_CLASS,$this->className);
       
        $this->closeConnection();
         return  $users;
    }
   

}