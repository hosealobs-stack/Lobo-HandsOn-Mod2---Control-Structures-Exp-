<?php
$sale1 = 'Friday';
$sale2 = 'Saturday';
$sale3 = 'Wednesday';

$offer = match($sale1) {
'Friday' => '50% off Ginger Bread',
'Saturday' => '20% off Candy Cane',
default => '10% off Milk and Cookies',
};

$offers = match($sale2) {
'Friday' => '90% Milk and Cookies!',
'Saturday', 'Wednesday' => '20% off Candy Cane',
default => '10% off your entire order',
};

$offers = match($sale3) {
'Friday' => '20% off Hot choco Marshmallow!',
'Saturday' => 'No Special Offers Available!',
default => '10% off your entire order',
};
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="css/styles.css">
</head>
<body>
<h1>Santa Clause's Favorites</h1>

<h2>Offers on <?= $sale1 ?></h2>
<p><?= $offer ?></p>

<h2>Offers on <?= $sale2 ?></h2>
<p><?= $offers ?></p>

<h2>Offers on <?= $sale3 ?></h2>
<p><?= $offers ?></p>
</body>
</html>