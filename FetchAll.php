<?php
// Query Method
include ('Introduction-to-pdo.php');
$stmt = $db->query("SELECT * FROM TablName");
// $results = $stmt->fetchAll();
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach($results as $row){
    //we can chang numbers to column name
$firstname = htmlentities($row['firstname']);
$lastname = htmlentities($row[2]);
$postcode = htmlentities($row[3]);
echo $firstname.$lastname.$postcode.'<br>';
}
//**fetch all using more memory than fetch**\\;
?>