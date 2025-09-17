<?php include("database.php"); ?>

<!DOCTYPE html>
<html>
<head>
    <title>Product Management</title>
</head>
<body>

<h2>Add Product</h2>
<form method="post" action="">
    Name: <input type="text" name="name" required><br><br>
    Buying Price: <input type="number" name="buying_price" required><br><br>
    Selling Price: <input type="number" name="selling_price" required><br><br>
    <input type="checkbox" name="display" value="Yes"> Display<br><br>
    <input type="submit" name="save" value="Save">
</form>

<?php
if (isset($_POST['save'])) {
    $name = $_POST['name'];
    $buying = $_POST['buying_price'];
    $selling = $_POST['selling_price'];
    $display = isset($_POST['display']) ? "Yes" : "No";

    $sql = "INSERT INTO products (name, buying_price, selling_price, display)
            VALUES ('$name', '$buying', '$selling', '$display')";
    if ($conn->query($sql) === TRUE) {
        echo "Product added successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<hr>
<h2>SEARCH</h2>
<form method="post" action="">
    <input type="text" name="search" placeholder="Enter product name">
    <input type="submit" name="find" value="Search By Name">
</form>

<hr>
<h2>Product List</h2>
<table border="1" cellpadding="8">
    <tr>
        <th>NAME</th>
        <th>PROFIT</th>
        <th>Action</th>
    </tr>

<?php
if (isset($_POST['find'])) {
    $search = $_POST['search'];
    $result = $conn->query("SELECT * FROM products WHERE name LIKE '%$search%' AND display='Yes'");
} else {
    $result = $conn->query("SELECT * FROM products WHERE display='Yes'");
}

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $profit = $row['selling_price'] - $row['buying_price'];
        echo "<tr>
                <td>{$row['name']}</td>
                <td>$profit</td>
                <td>
                    <a href='edit.php?id={$row['id']}'>edit</a> | 
                    <a href='delete.php?id={$row['id']}'>delete</a>
                </td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='3'>No products found</td></tr>";
}
?>
</table>

</body>
</html>
