<?php
include('Introduction-to-pdo.php');

$stmt = $db->prepare("UPDATE names SET POSTCODE = :postcode WHERE firstname = :firstname");

$stmt->bindValue(':firstname','Jenny');
$stmt->bindValue(":postcode",'UI89 7TY');
$stmt->execute();

?>