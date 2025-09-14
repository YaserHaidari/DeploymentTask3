<form method="GET">
  Enter your name: <input type="text" name="username" required />
  <input type="submit" value="Submit" />
</form>

<?php
if (isset($_GET['username'])) {
    $name = htmlspecialchars($_GET['username']);
    echo "<p>Hello, $name! Welcome to my Azure PHP app.</p>";
}
?>
