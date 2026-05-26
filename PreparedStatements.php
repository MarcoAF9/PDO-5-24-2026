<?php
// Query Method
include ('Introduction-to-pdo.php');
$stmt = $db->query("SELECT * FROM TablName WHERE firstname = ?");
$stmt2 = $db->query("SELECT * FROM TablName WHERE firstname LIKE ?");
$stmt3 = $db->query("SELECT * FROM TablName WHERE id = ? && firstname = ?");

$stmt4 = $db->query("SELECT * FROM TablName WHERE firstname = ?");

$name = 'Brian';

$stmt5 = $db->query("SELECT * FROM TablName WHERE firstname = ?");
$names = array('Andy','Brian','Godfrey');

$stmt->bindValue(1,'Andy');
$stmt2->bindValue(1,'%e%');
$stmt3->bindValue(1,'3'); // for id we can do the same as 4 $id=3 and then bindValue(1'num of the "where"',$id)
$stmt3->bindValue(1,'Coin');

$stmt4->bindParam(1,$name);

$stmt->execute();
$stmt2->execute();
$stmt3->execute();
$stmt4->execute();
while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
//**if we didn't Wrote this 'PDO::FETCH_ASSOC we will see a duplicate data'**;
//** or we can use FETCH_NUM to show numeric index **/
    var_dump($row);
echo $row['EX1'].$row['1'].$row['EX2'].'<br>';
}
while($row = $stmt2->fetch(PDO::FETCH_ASSOC)){
echo htmlentities($row['firstname'])." ". htmlentities($row['lastname'])."<br>";
}
foreach($names as $nam){
    $stmt5->bindParam(1,$nam);
    $stmt5->execute();
    while($row = $stmt5->fetch(PDO::FETCH_ASSOC)){
    echo htmlentities($row['firstname'])." ". htmlentities($row['lastname'])."<br>";
    }
}
?>