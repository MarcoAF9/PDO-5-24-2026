<?php
//Course Link : https://www.udemy.com/course/richard-stibbards-mysql-pdo-connection/;;

//Connection

$db = new PDO('mysql:host=localhost ; dbname=nameOfDB ; charset=utf8','root','');

// Error Catching

try{
    $db = new PDO('mysql:host=localhost ; dbname=nameOfDB ; charset=utf8','root','');
    var_dump($db);
}
catch(Exception $e) {
    echo "An error has occurred".$e; 
    //or
    echo $e->getMessage();
}

?>