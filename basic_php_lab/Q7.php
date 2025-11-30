<form action="" method="POST">
    <label for="name">Name:</label>
    <input type="text" id="name" name="name"> <br>
    <br>
    <button type="submit">Submit</button>
</form>

<?php
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $name = $_POST['name'];
    echo "Hello, $name";
}
?>   
   



   