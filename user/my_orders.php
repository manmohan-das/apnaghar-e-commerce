<?php include "../config.php";
redirectIfNotLogin("user", "../login.php");

$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders | ApnaGhar</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body>

    <div class="shadow w-full mb-1">
        <?php include "header.php"; ?>
    </div>

    <div class="p-5 bg-slate-100 h-[90.5vh] overflow-y-auto flex gap-10 px-16">

        <!-- Quick Links -->
        <div class="flex-1 flex-col h-auto flex flex-col gap-5">
            <div class="flex bg-white p-4 shadow-md gap-3">
                <div class="bg-gray-300 w-[40px] rounded-full flex justify-center items-center text-white font-bold text-lg">
                    <p><?= substr($user['name'], 0, 1); ?></p>
                </div>
                <div class="flex flex-col">
                    <h1 class="font-medium"><?= $user['name']; ?></h1>
                    <p class="text-[11px]"><?= $user['email'] ?? $user['contact']; ?></p>
                </div>
            </div>
            <div class="flex flex-col py-4 bg-white px-4 relative h-[300px] shadow-md gap-5 text-lg ">
                <a href="" class="hover:bg-gray-200 hover:text-gray-500 px-4 py-1">Profile</a>
                <a href="wishlist.php" class="hover:bg-gray-200 hover:text-gray-500 px-4 py-1">Wishlist</a>
                <a href="cart.php" class="hover:bg-gray-200 hover:text-gray-500 px-4 py-1">Cart</a>
                <a href="my_orders.php" class="hover:bg-gray-200 hover:text-gray-500 px-4 py-1">Orders</a>
                <a href="logout.php" class="hover:bg-gray-200 hover:text-gray-500 px-4 py-1">Logout</a>
            </div>
        </div>

        <!-- Main card -->
        <div class="flex flex-3 flex-col bg-white p-4 shadow-md h-[84.8vh] ">
            <h1 class="text-2xl font-bold text-amber-500 font-[sans] pb-4 border-b border-black">My Orders</h1>

            <div class="flex flex-col overflow-y-auto h-full">
                <?php
                $userId = $_SESSION['user']['id'];
                $callingMyOrders = mysqli_query($connect, "SELECT * FROM orders JOIN order_items ON orders.order_id = order_items.order_id 
                JOIN products ON order_items.product_id = products.id WHERE orders.user_id = '$userId' ORDER BY orders.order_time DESC ");
                $count = mysqli_num_rows($callingMyOrders);

                if ($count) :
                    while ($myOrders = mysqli_fetch_array($callingMyOrders)):
                        $orderId = $myOrders['order_id'];
                ?>
                        <!-- order card -->
                        <div class="flex gap-5 border-b py-3 items-start">
                            <div class="flex gap-5 flex-3">
                                <div class="flex items-center mt-2">
                                    <img src="../images/<?= $myOrders['image']; ?>" alt="" class="h-[100px] w-[100px]">
                                </div>
                                <div class="flex flex-col gap-3">
                                    <div class="flex-flex-col gap-0">
                                        <h1 class="text-lg"><?= $myOrders['name']; ?></h1>
                                        <span class="flex gap-2">
                                            <p class="text-xs slate-300">{<?= $myOrders['color']; ?>}</p>
                                            <p class="text-xs slate-300">{<?= $myOrders['material']; ?>}</p>
                                        </span>
                                    </div>
                                    <div class="flex gap-5">
                                        <h1 class="text-lg font-semibold"><?= $myOrders['discount_price'] * $myOrders['quantity']; ?></h1>
                                        <h1 class="line-through text-lg text-slate-400"><?= $myOrders['price'] * $myOrders['quantity']; ?></h1>
                                        <span class="flex items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                fill="currentColor"
                                                viewBox="0 0 24 24"
                                                stroke-width="1.5"
                                                stroke="currentColor"
                                                class="size-5 text-green-600">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                                            </svg>
                                            <p class="text-green-500"><?= round(100 - (($myOrders['discount_price'] / $myOrders['price']) * 100), 2); ?>%</p>
                                        </span>
                                    </div>
                                    <h1>Quantity : <?= $myOrders['quantity']; ?></h1>
                                </div>
                            </div>
                            <div class="flex flex-col gap-1 text-sm flex-1">
                                <h1>Order Date : <?= $myOrders['order_time']; ?></h1>
                                <?php
                                $expectedDelivery = date('Y-m-d', strtotime($myOrders['order_time'] . ' +7 days'));
                                $today = date("Y-m-d");
                                $processingDay = date('Y-m-d', strtotime($myOrders['order_time'] . ' +1 days'));
                                ?>
                                <?php
                                if ($myOrders['order_status'] != "Delivered") {
                                    if ($today == $processingDay  && $myOrders['order_status'] != 'Processing') {
                                        mysqli_query($connect, "UPDATE orders SET order_status = 'Processing' WHERE order_id = $orderId  ");
                                        $myOrders['order_status'] = 'Processing';
                                    } elseif ($today > $processingDay && $today < $expectedDelivery && $myOrders['order_status'] != 'Shipped') {
                                        mysqli_query($connect, "UPDATE orders SET order_status = 'Shipped' WHERE order_id = $orderId  ");
                                        $myOrders['order_status'] = 'Shipped';
                                    } elseif ($today == $expectedDelivery && $myOrders['order_status'] != 'Out for Delivery') {
                                        mysqli_query($connect, "UPDATE orders SET order_status = 'Out for Delivery' WHERE order_id = $orderId  ");
                                        $myOrders['order_status'] = 'Out for Delivery';
                                    } elseif ($today > $expectedDelivery && $myOrders['order_status'] != 'Delivered') {
                                        mysqli_query($connect, "UPDATE orders SET order_status = 'Delivered' WHERE order_id = $orderId  ");
                                        $myOrders['order_status'] = 'Delivered';
                                    }
                                }
                                ?>
                                <?php
                                if ($myOrders['order_status'] == 'Delivered') :
                                ?>
                                    <h1 class="font-medium text-[17px] text-green-600">Delivered</h1>
                                <?php
                                elseif ($myOrders['order_status'] == 'Cancelled') :
                                ?>
                                    <h1 class="font-medium text-[17px] text-red-600">Cancelled</h1>
                                <?php else : ?>
                                    <h1 class="font-medium text-[17px]"><?= $myOrders['order_status'] ?></h1>
                                <?php endif; ?>

                                <div class="mt-10">
                                    <?php
                                    $inputType = "";
                                    if ($myOrders['order_status'] == "Delivered") {
                                        $inputType = "hidden";
                                    } else {
                                        $inputType = "submit";
                                    }
                                    ?>
                                    <!-- CANCEL BUTTON -->
                                    <form action="" method="post" onsubmit="return confirm('Are you sure you want to cancel this order?');">
                                        
                                    </form>
                                    


                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else : ?>
                    <div class="flex flex-col w-full h-2/3 items-center justify-center">
                        <!-- <svg width="100" height="100" viewBox="0 0 22 20.165">
                            <g transform="translate(0 -5.384)">
                                <path d="M2114.905,71.934a.482.482,0,0,0-.367-.183h-17.408l-.458-2.383c0-.183-.274-.367-.458-.367h-2.754a.459.459,0,1,0,0,.917h2.383l2.2,11.183a3.23,3.23,0,0,0,3.121,2.567H2111.7a.459.459,0,0,0,0-.917h-10.45a2.112,2.112,0,0,1-1.833-1.01l13.383-1.833a.394.394,0,0,0,.366-.365L2115,72.208a.452.452,0,0,0-.092-.275Zm-2.567,7.149-13.388,1.742-1.646-8.25H2113.9Zm-11.55,5.5a2.27,2.27,0,1,0,1.627.665A2.291,2.291,0,0,0,2100.788,84.583Zm0,3.666a1.375,1.375,0,1,1,1.375-1.375A1.41,1.41,0,0,1,2100.788,88.249Zm9.171-3.666a2.291,2.291,0,1,0,2.291,2.291,2.269,2.269,0,0,0-2.291-2.291Zm0,3.666a1.375,1.375,0,1,1,1.375-1.375A1.409,1.409,0,0,1,2109.959,88.249Z" transform="translate(-2093 -63.616)" fill="orange"></path>
                            </g>
                        </svg> -->
                        <img src="../images/logos/empty-order.svg" alt="" class="h-28 -mt-[300px]">
                        <h1 class="text-2xl font-semibold mt-2">You haven't ordered anything yet</h1>

                        <a href="index.php" class="text-white font-semibold bg-orange-600 hover:bg-orange-700 px-5 py-2 rounded-full mt-5">Start shopping</a>
                    </div>
                <?php endif; ?>
            </div>

        </div>

    </div>
    <?php include "../footer.php"; ?>

    <!-- <script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script> -->
</body>

</html>