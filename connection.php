<?php

class Database{
    public static $connection;

    public static function setUpConnection(){
        if(!isset(Database::$connection)){
            Database ::$connection = new mysqli("localhost","root","Smali@336#Pradeepa916$420","bigmate","3306");
        }
    }


    public static function iud($q){//insert,update,delete query
        Database::setUpConnection();
        Database::$connection->query($q);
    }

    public static function search($q){//search query
        Database::setUpConnection();
        $resultset = Database::$connection->query($q);//get results of search
        return $resultset;//return search result
    }

}

?>