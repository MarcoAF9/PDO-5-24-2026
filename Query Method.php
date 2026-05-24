<?php
// Query Method
include ('Introduction-to-pdo.php');
foreach($db->query("SELECT * FROM TablName") as $row){
    //we can add table name or index of it
echo $row['EX1'].$row['1'].$row['EX2'].'<br>';
}
?>