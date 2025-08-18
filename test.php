

<?php
include "confms.php";
$sql  = "SELECT c_name FROM customer";
$sql .= " WHERE id = " . $productId;

$result = $db->query($sql);
$row = $result->fetch();

$productPrice = $row["c_name"];
?>