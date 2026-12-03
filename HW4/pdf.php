<?php

include 'db.php';
require 'vendor/autoload.php';

$result = $conn->query("SELECT * FROM employee1");

$pdf = new TCPDF();

$pdf->AddPage();

$pdf->SetFont('times', 'I', 12);

$html = '
<table border="1" cellpadding="5" cellspacing="0" width="100%" style="text-align:center;">

<tr style="background-color:aqua; color:blue; font-weight:bold;">
<td>ID</td>
<td>Name</td>
<td>Department</td>
<td>Designation</td>
<td>Salary</td>
<td>Joining Date</td>
<td>Email</td>
</tr>';

while ($row = $result->fetch_assoc()) {

    $html .= '<tr>
    <td>'.$row["employee_id"].'</td>
    <td>'.$row["employee_name"].'</td>
    <td>'.$row["department"].'</td>
    <td>'.$row["designation"].'</td>
    <td>'.$row["salary"].'</td>
    <td>'.$row["joining_date"].'</td>
    <td>'.$row["email"].'</td>
    </tr>';

}

$html .= '</table>';

$pdf->writeHTML($html, true, false, true, false, '');

$pdf->Output("employee.pdf", "D");

?>
