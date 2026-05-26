<?php
// Query Method
include ('Introduction-to-pdo.php');
$stmt = $db->query("SELECT * FROM TablName");
while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
//**if we didn't Wrote this 'PDO::FETCH_ASSOC we will see a duplicate data'**;
//** or we can use FETCH_NUM to show numeric index **/
    var_dump($row);
echo $row['EX1'].$row['1'].$row['EX2'].'<br>';
}
?>