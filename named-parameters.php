<?php
// Query Method
include ('Introduction-to-pdo.php');
$stmt = $db->query("SELECT * FROM TablName WHERE firstname = :firstname");
$names = array('Andy','Brian','Godfrey');

foreach($names as $name){
    $stmt->bindParam(':firstname',$name,PDO::PARAM_STR);
    $stmt->execute();
    while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
    echo htmlentities($row['firstname'])." ". htmlentities($row['lastname'])."<br>";
    }
}
?>