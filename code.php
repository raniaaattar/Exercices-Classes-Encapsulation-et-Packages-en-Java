<?php

$str = file_get_contents("php://input");
$data=json_decode($str,true);
$pdo=new PDO("mysql:host=localhost;dbname=gi2","root","root");
$req=$pdo->prepare("insert into users(date,nom,prenom,login,pass")values(nom(),?,?,?,?)");
$req->execute(array($data["nom"],$data["prenom"],$data["login"],$data["pass"]));

?>