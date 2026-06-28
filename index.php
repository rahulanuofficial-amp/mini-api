<?php
session_start();
date_default_timezone_set("Asia/Kolkata");

/* Variables */
$productData = [];
$greetMessage = "";
$error = "";
$apiStatus = "Active";
$currentTime = date("d M Y | h:i:s A");
$search = isset($_GET['search']) ? trim($_GET['search']) : "";

/* POST Method + Validation + Session */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (empty($_POST['name'])) {
        $error = "Name is required!";
    } else {
        $name = htmlspecialchars(trim($_POST['name']));
        $_SESSION['username'] = $name;
    }
}

/* Session Read */
if (isset($_SESSION['username'])) {
    $greetMessage = "Welcome " . $_SESSION['username'] . "! Explore Mobile Products Dashboard.";
}

/* API Call */
try {
    $response = file_get_contents("http://localhost/mini-api/api/list.php");

    if ($response === false) {
        throw new Exception("Could not reach Product API");
    }

    $data = json_decode($response, true);

    if (!$data || !isset($data['products'])) {
        throw new Exception("Invalid API Response");
    }

    $productData = $data['products'];

} catch (Exception $e) {
    $error = $e->getMessage();
}

/* Search Filter using GET */
if (!empty($search)) {
    $filteredProducts = [];

    foreach ($productData as $item) {
        if (
            stripos($item['name'], $search) !== false ||
            stripos($item['brand'], $search) !== false
        ) {
            $filteredProducts[] = $item;
        }
    }

    $productData = $filteredProducts;
}

/* Product Count */
$totalProducts = count($productData);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Smart Mobile Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Smart Mobile Dashboard</h1>
    <p>Smart Mobile Data & API Management System</p>
</header>

<div class="container">

    <!-- Email: rahulanuofficial@gmail.com -->

    <div class="card">
        <h2>Greeting Dashboard</h2>

        <form method="POST">
            <input type="text" name="name" placeholder="Enter your name">
            <button type="submit">Submit</button>
        </form>

        <?php if (!empty($error)) { ?>
            <div class="error-box">
                <?php echo $error; ?>
            </div>
        <?php } ?>

        <?php if (!empty($greetMessage)) { ?>
            <div class="greet-box">
                <?php echo $greetMessage; ?>
            </div>
        <?php } ?>

        <div class="time-box">
            Current Time: <?php echo $currentTime; ?>
        </div>

        <div class="status-box">
            API Status: <?php echo $apiStatus; ?>
        </div>
    </div>

    <div class="card">
        <h2>Mobile Products API</h2>

        <form method="GET">
            <input type="text" name="search" placeholder="Search product or brand">
            <button type="submit">Search</button>
        </form>

        <div class="product-count">
            Total Products Found: <?php echo $totalProducts; ?>
        </div>

        <div class="product-grid">
            <?php foreach ($productData as $item) { ?>
                <div class="product-card">
                    <h3><?php echo $item['name']; ?></h3>
                    <p>Brand: <?php echo $item['brand']; ?></p>
                    <div class="price">₹<?php echo $item['price']; ?></div>
                </div>
            <?php } ?>
        </div>
    </div>

</div>

<footer>
    © 2026 Smart Mobile Dashboard. All Rights Reserved | Created by Rahul Kumar
</footer>

</body>
</html>
