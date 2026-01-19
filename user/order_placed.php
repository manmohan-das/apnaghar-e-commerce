<?php
include "../config.php";

redirectIfNotLogin("user", "../login.php");

$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body>

    <div class="shadow w-full mb-1">
        <?php include "header.php"; ?>
    </div>

    <?php
    $orderId = $_GET['order_id'];
    $caling = mysqli_query($connect, "SELECT * FROM order_address WHERE order_id = '$orderId' ");
    $count = mysqli_num_rows($caling);

    if ($orderId == "") {
        msg("no orders");
        redirect("cart.php");
    }
    if ($count == 0):
        msg("address not saved! please save address first.");
        redirect("order_address.php?order_id=$orderId ");
    else:
    ?>
        <div class="min-h-[88vh] flex justify-center items-center bg-slate-100">
            <div class="flex bg-white p-10 shadow-md flex-col rounded-lg">
                <h1 class="text-4xl text-orange-500 font-semibold">Order Placed successfully</h1>
                <div class="flex justify-between mt-10">
                    <a href="index.php" class="bg-gradient-to-r from-orange-400 to-orange-600 text-white px-3 py-1 rounded-full font-semibold">Continue shopling</a>
                    <a href="my_orders.php" class="bg-gradient-to-r from-orange-400 to-orange-600 text-white px-3 py-1 rounded-full font-semibold">My Orders</a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</body>

</html>