<?php
include 'db_config.php';
$id = $_GET['id'];
$row = $conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();

if(isset($_POST['delete_confirm'])){
    $conn->query("DELETE FROM products WHERE id=$id");
    header("Location: display.php");
}
?>
<form method="POST">
    <b>DELETE PRODUCT</b><br>
    Name: <?php echo $row['name']; ?><br>
    <button name="delete_confirm">Delete</button>
</form>