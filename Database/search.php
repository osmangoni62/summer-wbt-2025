<?php
include("database.php");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Search Product</title>
</head>
<body>

<h2>SEARCH</h2>


<form method="post" action="">
    <input type="text" name="search" placeholder="Enter product name" required>
    <input type="submit" name="find" value="Search By Name ">
</form>

<br>

<?php
if (isset($_POST['find'])) {
    $search = $_POST['search'];

    
    $sql = "SELECT * FROM products 
            WHERE name LIKE '%$search%' AND display='Yes'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo "<table border='1' cellpadding='8'>
                <tr>
                    <th>NAME</th>
                    <th>PROFIT</th>
                    <th>Action</th>
                </tr>";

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

        echo "</table>";
    } else {
        echo "No matching products found.";
    }
}
?>

<br>
<a href="index.php">Back to Product List</a>

</body>
</html>
