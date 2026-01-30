<?php 
include 'db_config.php';
$result = $conn->query("SELECT * FROM products WHERE display='Yes'"); 
?>
<table border="1">
    <tr><th>NAME</th><th>PROFIT</th><th></th><th></th></tr>
    <?php while($row = $result->fetch_assoc()) { 
        $profit = $row['selling_price'] - $row['buying_price']; 
    ?>
    <tr>
        <td><?php echo $row['name']; ?></td>
        <td><?php echo $profit; ?></td>
        <td><a href="edit.php?id=<?php echo $row['id']; ?>">edit</a></td>
        <td><a href="delete.php?id=<?php echo $row['id']; ?>">delete</a></td>
    </tr>
    <?php } ?>
</table>