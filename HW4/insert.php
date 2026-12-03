
<?php

include "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $employee_name = $_POST['employee_name'];
    $department = $_POST['department'];
    $designation = $_POST['designation'];
    $salary = $_POST['salary'];
    $joining_date = $_POST['joining_date'];
    $email = $_POST['email'];

    $sql = $conn->prepare("insert into employee1(employee_name, department, designation, salary, joining_date, email) values(?,?,?,?,?,?)");

    $sql->bind_param("sssdss", $employee_name, $department, $designation, $salary, $joining_date, $email);

    if ($sql->execute()) {
        echo "Employee Inserted Successfully";
    }
}

?>


<!DOCTYPE html>
<html>
<head>
    <title>Insert Employee</title>
</head>

<body>

<h2>Employee Details</h2>

<form method="POST">

    Employee Name:
    <input type="text" name="employee_name" required>
    <br><br>

    Department:
    <input type="text" name="department" required>
    <br><br>

    Designation:
    <input type="text" name="designation" required>
    <br><br>

    Salary:
    <input type="number" name="salary" required>
    <br><br>

    Joining Date:
    <input type="date" name="joining_date" required>
    <br><br>

    Email:
    <input type="email" name="email" required>
    <br><br>

    <input type="submit" name="submit" value="Insert">

</form>

</body>
</html>
