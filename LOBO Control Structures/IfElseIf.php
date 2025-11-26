<?php
$stock = 10;
$ordered = 5;
$unit = 30;

if ($stock > 0) {
    if ($ordered > 0) {
        $message = 'Coming soon';
    } else {
        $message = 'In stock';
    }
} else {
    $message = 'Sold out';
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="css/styles.css">
    <title>Holiday Thrift Store</title>
</head>
<body>
    <h1>Santa Clause's Favorites</h1>

    <h2>Milk and Cookies</h2>
    <p><?php echo $message; ?></p>
    <p><?php echo $unit; ?></p>

    <h2>Ginger Bread</h2>
    <p><?php echo $message; ?></p>
    <p><?php echo $unit; ?></p>

    <h2>Hot Choco Marshmallows</h2>
    <p><?php echo $message; ?></p>
    <p><?php echo $unit; ?></p>

    <h2>Candy Cane</h2>
    <p><?php echo $message; ?></p>
    <p><?php echo $unit; ?></p>
</body>
</html>