<?php 
include 'db_config.php';
if (isset($_POST['save_btn'])) {
    $name = $_POST['name'];
    $b_price = $_POST['buying_price'];
    $s_price = $_POST['selling_price'];
    $display = isset($_POST['display']) ? 'Yes' : 'No';
    $conn->query("INSERT INTO products (name, buying_price, selling_price, display) VALUES ('$name', '$b_price', '$s_price', '$display')");
}
?>
<form method="POST">
    <b>ADD PRODUCT</b><br>
    Name: <input type="text" name="name"><br>
    Buying Price: <input type="number" name="buying_price"><br>
    Selling Price: <input type="number" name="selling_price"><br>
    <input type="checkbox" name="display"> Display<br>
    <button name="save_btn">SAVE</button>
</form>