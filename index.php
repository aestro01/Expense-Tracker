<?php
session_start();

if(!isset($_SESSION['username']))
{
    header("Location: login.php");
    exit();
}
?>

<?php include 'connect.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Expense Tracker</title>
    <style>
        .table-container {
    text-align: center;
}
table {
    width: 100%;
    border-collapse: collapse;
}

th {
    color: Grey;
}
    body {
    margin: 0;
    font-family: Arial;
    text-align: center;
}

.header {
    width: 100%;
    background-color: #afaa4c;
    color: white;
    text-align: center;
    padding: 15px;
    font-size: 18px;
    font-weight: bold;
}
body {
    font-family: Arial;
    margin: 0;
}

h1{
    font-size: 32px;
}
h2 {
    color: #333;
    font-size: 24px;
}

form {
    margin-bottom: 20px;
}

input {
    padding: 5px;
    margin: 5px;
}

table {
    border-collapse: collapse;
    width: 100%;
    font-size: 18px;
}
.table-container {
    width: 70%;
    margin: 40px auto;
}

table, th, td {
    border: 1px solid black;
    padding: 12px;
    text-align: center;
}

th {
    background-color: orange;
}

a {
    color: red;
    text-decoration: none;
}
</style>
</head>
<body>
    <div class="header">
    <h1>Expense Tracker</h1>

    <a href="logout.php"
       style="position:absolute; top:20px; right:20px; color:white; text-decoration:none; background:red; padding:8px 15px; border-radius:5px;">
       Logout
    </a>
</div>

<h2>Add Expense</h2>

<form method="POST">
    Category: <input type="text" name="category" required><br><br>
    Amount: <input type="number" step="01" name="amount" required><br><br>
    Date: <input type="date" name="date" required><br><br>
    <input type="submit" name="submit" value="Add">
</form>

<hr>

<?php

if (isset($_POST['submit'])) {
    $category = $_POST['category'];
    $amount = $_POST['amount'];
    $date = $_POST['date'];

    $sql = "INSERT INTO expenses (category, amount, date)
            VALUES ('$category', '$amount', '$date')";

    $conn->query($sql);
}

$total = $conn->query("SELECT SUM(amount) AS total FROM expenses");
$rowTotal = $total->fetch_assoc();
?>

<?php
$monthly = $conn->query("
SELECT MONTH(date) AS month,
SUM(amount) AS total
FROM expenses
GROUP BY MONTH(date)
ORDER BY MONTH(date)
");
?>

<h2>Monthly Expense Report</h2>

<table border="1" style="width:70%; margin:auto;">

<tr>
    <th>Month</th>
    <th>Total Expense</th>
</tr>

<?php

$months = array(
1=>"January",
2=>"February",
3=>"March",
4=>"April",
5=>"May",
6=>"June",
7=>"July",
8=>"August",
9=>"September",
10=>"October",
11=>"November",
12=>"December"
);

while($row = $monthly->fetch_assoc())
{
    echo "<tr>
    <td>".$months[$row['month']]."</td>
    <td>৳".number_format($row['total'],2)."</td>
    </tr>";
}

?>

</table>

<br><br>

<div class="table-container">

<h2>All Expenses</h2>

<table border="1">

<tr>
    <th>ID</th>
    <th>Category</th>
    <th>Amount</th>
    <th>Date</th>
    <th>Action</th>
</tr>

<?php

$result = $conn->query("SELECT * FROM expenses");

while ($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['category']}</td>
        <td>{$row['amount']}</td>
        <td>{$row['date']}</td>
        <td>
    <a href='edit.php?id={$row['id']}'>Edit</a> |
    <a href='delete.php?id={$row['id']}' onclick=\"return confirm('Are you sure you want to delete this expense?')\">Delete</a>
</td>
    </tr>";
}
?>

</table>
</div>

</body>
</html>
