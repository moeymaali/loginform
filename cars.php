<?php
$database = new PDO(
    'mysql:host=127.0.0.1;dbname=susu_horizon;charset=utf8mb4',
    'root',
    ''
);

$cars = $database->query(
    'SELECT name, price_per_day, image_path FROM cars ORDER BY id'
)->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Car Rental | Susu Horizon Travel</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <main class="car-rental">
        <a href="home.html">← Back to Home</a>
        <h1>Rent a Car in Dubai</h1>

        <div class="car-grid">
            <?php foreach ($cars as $car): ?>
                <article class="car-card">
                    <img src="<?= htmlspecialchars($car['image_path']) ?>"
                         alt="<?= htmlspecialchars($car['name']) ?>">
                    <h2><?= htmlspecialchars($car['name']) ?></h2>
                    <p class="car-price">
                        €<?= number_format((float) $car['price_per_day'], 2) ?>
                        <span>/ day</span>
                    </p>
                </article>
            <?php endforeach; ?>
        </div>
    </main>
</body>
</html>