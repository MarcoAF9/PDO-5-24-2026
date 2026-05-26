<?php
include('Introduction-to-pdo.php');

$stmt = $db->prepare("INSERT INTO name (firstname, lastname, postcode) VALUES (?,?,?)");
//OR
//** $stmt = $db->prepare("INSERT INTO name (firstname, lastname, postcode) VALUES (:firstname, :lastname, :postcode)");
$stmt->bindValue(1,'Indira');
$stmt->bindValue(2,'Iguana');
$stmt->bindValue(3,'IG1 1G');
//OR
//** $stmt->bindValue(':firstname','Indira');
//** $stmt->bindValue(':lastname','Iguana');
//** $stmt->bindValue(":postcode",'IG1 1G');
$stmt->execute();

?>