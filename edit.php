<?php include 'connect.php'; ?>

<?php
$id = $_GET['id'];


$result = $conn->query("SELECT * FROM expenses WHERE id=$id");
$row = $result->fetch_assoc();


if (isset($_POST['update'])) {
    $amount = $_POST['amount'];
    $category = $_POST['category'];
    $date = $_POST['date'];

    $sql = "UPDATE expenses 
            SET amount='$amount', category='$category', date='$date'
            WHERE id=$id";

    $conn->query($sql);

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Expense</title>
    <style>
body {
    margin: 0;
    height: 100vh;              
    display: flex;
    justify-content: center;    
    align-items: center;        
    font-family: Arial;
}
.box {
    padding: 25px;
    border: 1px solid black;
    text-align: center;
}
</style>
</head>
<body>

<div class="box">
    <h2>Edit Expense</h2>

    <form method="POST">
        Amount: <input type="number" step="0.01" name="amount" value="<?php echo $row['amount']; ?>"><br><br>
        Category: <input type="text" name="category" value="<?php echo $row['category']; ?>"><br><br>
        Date: <input type="date" name="date" value="<?php echo $row['date']; ?>"><br><br>

        <input type="submit" name="update" value="Update">
    </form>
</div>


</body>
</html>
