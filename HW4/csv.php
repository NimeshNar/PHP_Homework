
<?php

include "db.php";

header("Content-Type: text/csv");
header("Content-Disposition: attachment; filename=employee.csv");

$output = fopen("php://output", "w");

fputcsv($output, array("ID", "NAME", "DEPARTMENT", "DESIGNATION", "SALARY", "JOINING DATE", "EMAIL"));

$result = $conn->query("SELECT * FROM employee1");

while ($row = $result->fetch_assoc()) {

    fputcsv($output, $row);

}

fclose($output);

?>

