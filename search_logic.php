<?php
include 'db.php';

$q = $_GET['q'];


if ($q !== "") {
    $res = $conn->query("SELECT * FROM products WHERE name LIKE '%$q%'");
    
    if ($res->num_rows > 0) {
        echo "<table border='1' style='margin-top: 20px;'>
                <tr>
                    <th>NAME</th>
                    <th>PROFIT</th>
                </tr>";
        
        while($row = $res->fetch_assoc()) {
            $profit = $row['selling_price'] - $row['buying_price'];
            echo "<tr>
                    <td>" . $row['name'] . "</td>
                    <td>" . $profit . "</td>
                    <td><a href='edit.php?id=".$row['id']."'>edit</a> <a href='delete.php?id=".$row['id']."'>delete</a></td>
                  </tr>";
        }
        echo "</table>";
    } else {
        echo "No results found.";
    }
}
?>