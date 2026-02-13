<form method="POST" action="">
    <input type="text" name="username">
    <button type="submit">Send</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    echo "POST: " . $_POST["username"];
}
?>
