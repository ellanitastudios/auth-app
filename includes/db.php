<?php
$dsn = "mysql:host=localhost;dbname=auth_db";
try{ 
$pdo = new PDO($dsn,'root','');
}catch(PDOException $e){
    echo $e->getMessage();
}
?>