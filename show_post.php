<?php
echo "<h2>POST Data Received</h2>";
echo "<pre>";
print_r($_POST);
echo "</pre>";

if (isset($_POST['username']) && isset($_POST['password'])) {
    echo "<p>Username: " . htmlspecialchars($_POST['username']) . "</p>";
    echo "<p>Password: " . htmlspecialchars($_POST['password']) . "</p>";
}
?>