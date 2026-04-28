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
</div>

<h2>Add Expense</h2>

<form method="POST">
    Amount: <input type="number" step="01" name="amount" required><br><br>
    Category: <input type="text" name="category" required><br><br>
    Date: <input type="date" name="date" required><br><br>
    <input type="submit" name="submit" value="Add">
</form>

<hr>

<?php

if (isset($_POST['submit'])) {
    $amount = $_POST['amount'];
    $category = $_POST['category'];
    $date = $_POST['date'];

    $sql = "INSERT INTO expenses (amount, category, date)
            VALUES ('$amount', '$category', '$date')";

    $conn->query($sql);
}
?>

<div class="table-container">

<h2>All Expenses</h2>

<table border="1">

<tr>
    <th>ID</th>
    <th>Amount</th>
    <th>Category</th>
    <th>Date</th>
    <th>Action</th>
</tr>

<?php

$result = $conn->query("SELECT * FROM expenses");

while ($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['amount']}</td>
        <td>{$row['category']}</td>
        <td>{$row['date']}</td>
        <td>
            <a href='edit.php?id={$row['id']}'>Edit</a> | 
            <a href='delete.php?id={$row['id']}'>Delete</a>
        </td>
    </tr>";
}
?>

</table>
</div>

</body>
</html>
