<?php
include "../config.php";
redirectIfNotLogin();
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders | Admin | ApnaGhar</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body>

    <div class="shadow flex">
        <?php include "header.php"; ?>
    </div>

    <div class="flex pt-4 bg-slate-100">
        <div class="flex-1 px-5 bg-white -mt-3 h-auto">
            <?php include "sidebar.php"; ?>
        </div>

        <div class="flex-4 px-5 bg-slate-100 flex-col pb-5 min-h-[88.8vh]">
            <?php
            $orderId = $_GET['order_id'];
            ?>

            <div class="flex gap-5">
                <div class="mt-5 bg-white px-3 py-5 rounded-md w-1/2 shadow-md">
                    <?php
                    // $callingOrders = mysqli_query($connect, "SELECT orders.order_id, orders.order_amount,orders.order_status, 
                    //     COUNT(order_items.product_id) AS total_items, order_address.* FROM orders JOIN order_items ON 
                    //     orders.order_id = order_items.order_id JOIN order_address ON 
                    //     orders.order_id = order_address.order_id WHERE orders.order_id = '$orderId' ");
                    $callingOrders = mysqli_query($connect, "
SELECT 
    orders.order_id,
    orders.order_amount,
    orders.order_status,
    COUNT(order_items.product_id) AS total_items,
    MAX(order_address.name)     AS name,
    MAX(order_address.contact) AS contact,
    MAX(order_address.address) AS address,
    MAX(order_address.city)    AS city,
    MAX(order_address.state)   AS state,
    MAX(order_address.pincode) AS pincode
FROM orders
JOIN order_items ON orders.order_id = order_items.order_id
JOIN order_address ON orders.order_id = order_address.order_id
WHERE orders.order_id = '$orderId'
GROUP BY orders.order_id, orders.order_amount, orders.order_status
");



                    $orderData = mysqli_fetch_array($callingOrders);
                    ?>
                    <h1 class="mb-4 text-amber-600 text-3xl font-semibold font-[sans]">Order Details</h1>
                    <table class="w-full">
                        <thead>
                            <tr>
                                <th class="text-right pr-16 border p-1 text-slate-600 border-slate-300">Order Number</th>
                                <td class="w-1/2 text-left pl-4 py-2 text-slate-600 border border-slate-300"><?= $orderData['order_id'] ?? "---" ?></td>
                            </tr>
                            <tr>
                                <th class="text-right pr-16 border p-1 text-slate-600 border-slate-300">Customer Name</th>
                                <td class="w-1/2 text-left pl-4 py-2 text-slate-600 border border-slate-300"><?= $orderData['name'] ?? "---" ?></td>
                            </tr>
                            <tr>
                                <th class="text-right pr-16 border p-1 text-slate-600 border-slate-300">Total Amount</th>
                                <td class="w-1/2 text-left pl-4 py-2 text-slate-600 border border-slate-300"><?= $orderData['order_amount'] ?? "---" ?></td>
                            </tr>
                            <tr>
                                <th class="text-right pr-16 border p-1 text-slate-600 border-slate-300">Number of Products</th>
                                <td class="w-1/2 text-left pl-4 py-2 text-slate-600 border border-slate-300"><?= $orderData['total_items'] ?></td>
                            </tr>
                            <tr>
                                <th class="text-right pr-16 border p-1 text-slate-600 border-slate-300">Delivery Status</th>
                                <td class="w-1/2 text-left pl-4 py-2 text-slate-600 border border-slate-300">
                                    <div class="flex">
                                        <p class="flex flex-1"><?= $orderData['order_status'] ?></p>
                                        <form action="" method="post" class="flex flex-1 mr-2 justify-center text-sm">
                                            <?php
                                            $inputType = "";
                                            if ($orderData['order_status'] == "Delivered") {
                                                $inputType = "hidden";
                                            } else {
                                                $inputType = "submit";
                                            }
                                            ?>
                                            <input type=<?= $inputType; ?> value="Mark Delivered" name="change_status" class="bg-slate-200 px-2">
                                        </form>
                                    </div>
                                </td>
                                <?php
                                if (isset($_POST['change_status'])) {
                                    $query = mysqli_query($connect, "UPDATE orders SET order_status = 'Delivered' WHERE order_id = '$orderId' ");

                                    if ($query) {
                                        msg("Delivery status changed.");
                                        // redirect("view_order_details?order_id= '$orderId' ");
                                        echo "<script>window.location.href = window.location.href;</script>";
                                    } else {
                                        msg("failed to change delivery status");
                                    }
                                }
                                ?>
                            </tr>

                        </thead>
                    </table>
                </div>

                <div class="mt-5 bg-white px-3 py-5 rounded-md w-1/2 shadow-md">
                    <?php
                    $callingOrderAddress = mysqli_query($connect, "SELECT * FROM order_address WHERE order_id = '$orderId' ");
                    $orderAddress = mysqli_fetch_array($callingOrderAddress);
                    ?>
                    <h1 class="mb-4 text-amber-600 text-3xl font-semibold font-[sans]">Delivery Address Details</h1>
                    <table class="w-full">
                        <thead>
                            <tr>
                                <th class="text-right pr-16 border p-1 text-slate-600 border-slate-300">Customer Name</th>
                                <td class="w-1/2 text-left pl-4 py-2 text-slate-600 border border-slate-300"><?= $orderAddress['name'] ?? "---" ?></td>
                            </tr>
                            <tr>
                                <th class="text-right pr-16 border p-1 text-slate-600 border-slate-300">Contact NO</th>
                                <td class="w-1/2 text-left pl-4 py-2 text-slate-600 border border-slate-300"><?= $orderAddress['contact'] ?? "---" ?></td>
                            </tr>
                            <tr>
                                <th class="text-right pr-16 border p-1 text-slate-600 border-slate-300">Address</th>
                                <td class="w-1/2 text-left pl-4 py-2 text-slate-600 border border-slate-300"><?= $orderAddress['address'] ?? "---" ?></td>
                            </tr>
                            <tr>
                                <th class="text-right pr-16 border p-1 text-slate-600 border-slate-300">City (State)</th>
                                <td class="w-1/2 text-left pl-4 py-2 text-slate-600 border border-slate-300">
                                    <?= $orderAddress['city'] ? "{$orderAddress['city']} ({$orderAddress['state']})" : "---" ?>
                                </td>
                            </tr>
                            <tr>
                                <th class="text-right pr-16 border p-1 text-slate-600 border-slate-300">Pincode</th>
                                <td class="w-1/2 text-left pl-4 py-2 text-slate-600 border border-slate-300"><?= $orderAddress['pincode'] ?? "---" ?></td>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>

            <div class="mt-5 bg-white px-3 py-5 rounded-md shadow-md">
                <?php
                $callingOrders = mysqli_query($connect, "SELECT products.id, products.name, products.discount_price, order_items.price,
                order_items.quantity FROM orders JOIN order_items ON orders.order_id = order_items.order_id JOIN products ON 
                order_items.product_id = products.id WHERE orders.order_id = '$orderId'  ");
                $count = mysqli_num_rows($callingOrders);
                ?>
                <h1 class="mb-4 text-amber-600 text-3xl font-semibold font-[sans]">Ordered Products (<?= $count ?>)</h1>
                <table class="w-full">
                    <thead>
                        <tr>
                            <th class="text-left bg-slate-100 p-1 text-slate-600">Product Id</th>
                            <th class="text-left bg-slate-100 p-1 text-slate-600">Product Name</th>
                            <th class="text-left bg-slate-100 p-1 text-slate-600">Quantity</th>
                            <th class="text-left bg-slate-100 p-1 text-slate-600">Buying Price</th>
                            <th class="text-left bg-slate-100 p-1 text-slate-600">Current Price</th>
                            <th class="text-left bg-slate-100 p-1 text-slate-600">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        while ($productsData = mysqli_fetch_array($callingOrders)) :
                            $buyingPrice = $productsData['price'] / $productsData['quantity'];
                        ?>
                            <tr>
                                <td class="text-left px-1 py-2 text-slate-600 border-b border-slate-300"><?= $productsData['id']; ?></td>
                                <td class="text-left px-1 py-2 text-slate-600 border-b border-slate-300"><?= $productsData['name']; ?></td>
                                <td class=" px-1 py-2 text-slate-600 border-b border-slate-300"><?= $productsData['quantity']; ?></td>
                                <td class=" px-1 py-2 text-slate-600 border-b border-slate-300"><?= $buyingPrice; ?></td>
                                <td class=" px-1 py-2 text-slate-600 border-b border-slate-300"><?= $productsData['discount_price']; ?></td>
                                <td class=" px-1 py-2 text-slate-600 border-b border-slate-300">
                                    <a href="view_product.php?id=<?= $productsData['id']; ?>" class="bg-slate-200 px-3 py-0.5 font-semibold">View Product</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>

</html>