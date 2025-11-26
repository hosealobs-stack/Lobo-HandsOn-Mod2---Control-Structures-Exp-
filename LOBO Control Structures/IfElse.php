<?php
$stock = 5;

if ($stock > 0) {
}else{
    $message = 'Sold out!';
}

?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
<h1>Santa Clause's Favorites</h1>
<h2>Milk and Cookies</h2>
<p><?= $message ?></p>
</body>
</html>

