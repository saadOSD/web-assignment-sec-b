<?php
include 'db_config.php';
$id = $_GET['id'];
$row = $conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();

if(isset($_POST['update_btn'])){
    
}
?>
<form method="POST">
    <b>EDIT PRODUCT</b><br>
    Name: <input type="text" name="name" value="<?php echo $row['name']; ?>"><br>
    <button name="update_btn">SAVE</button>
</form>