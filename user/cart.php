<?php include "../config.php";
redirectIfNotLogin("user", "../login.php");
$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart | ApnaGhar</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body>

    <div class="shadow w-full mb-1">
        <?php include "header.php"; ?>
    </div>

    <div class="p-5  bg-slate-100 h-[92vh] overflow-y-auto flex gap-12 px-16">
        <!-- Cart section -->
        <div class="flex flex-2 flex-col bg-white p-4 shadow-md h-[84.8vh] overflow-y-auto ">
            <h1 class="text-2xl font-bold text-amber-500 font-[sans] pb-4 border-b border-black">My Cart</h1>

            <?php
            $totalPrice = 0;
            $priceafterDiscount = 0;
            $userId = $_SESSION['user']['id'];
            $callingOrder = mysqli_query($connect, "SELECT * FROM cart JOIN products ON cart.product_id = products.id WHERE user_id = '$userId' ");
            $count = mysqli_num_rows($callingOrder);

            if ($count) :

                while ($order  = mysqli_fetch_array($callingOrder)):
                    $totalPrice += $order['price'] * $order['qty'];
                    $priceafterDiscount += $order['discount_price'] * $order['qty'];
                    $product_id = $order['id'];
                    $price = $order['price'];
                    $discount_price = $order['discount_price'];
                    $qty = $order['qty'];
                    $name = $order['name'];
                    $color = $order['color'];
                    $material = $order['material'];
            ?>
                    <!-- cart card -->
                    <div class="flex gap-5 border-b py-3 items-start">
                        <div class="flex items-center mt-2">
                            <img src="../images/<?= $order['image']; ?>" alt="" class="h-[100px] w-[100px]">
                        </div>
                        <div class="flex flex-col gap-3">
                            <div class="flex-flex-col gap-0">
                                <h1 class="text-lg"><?= $order['name']; ?></h1>
                                <span class="flex gap-2">
                                    <p class="text-xs slate-300">{ <?= $order['color']; ?> }</p>
                                    <p class="text-xs slate-300">{ <?= $order['material']; ?> }</p>
                                </span>
                            </div>
                            <div class="flex gap-5">
                                <span class="flex gap-2">
                                    <p>Qty</p>
                                    <table class="w-[100px] text-center">
                                        <thead>
                                            <tr>
                                                <td class="border">
                                                    <a href="?decreaseQtyid=<?= $order['product_id'] ?>">-</a>
                                                </td>
                                                <td class="border"><?= $order['qty']; ?></td>
                                                <td class="border">
                                                    <a href="?increaseQtyid=<?= $order['product_id'] ?>">+</a>
                                                </td>
                                            </tr>
                                        </thead>
                                    </table>
                                </span>
                                <h1 class="text-lg font-semibold"><?= $order['discount_price'] * $order['qty']; ?></h1>
                                <h1 class="line-through text-lg text-slate-400"><?= $order['price'] * $order['qty']; ?></h1>
                                <span class="flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        fill="currentColor"
                                        viewBox="0 0 24 24"
                                        stroke-width="1.5"
                                        stroke="currentColor"
                                        class="size-5 text-green-600">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                                    </svg>
                                    <p class="text-green-500"><?= round(100 - (($order['discount_price'] / $order['price']) * 100), 2); ?>%</p>
                                </span>
                                <!-- <h1 class=" text-lg text-slate-900">Total for this product : <span class="font-bold"><?= $order['discount_price'] * $order['qty']; ?></span></h1> -->
                            </div class="flex">
                            <div class="flex gap-10 mt-5">
                                <a href="?saveForLater=<?= $order['product_id'];?>" class="flex gap-1 items-center">
                                    <svg width="22" height="20.455" viewBox="0 0 22 20.455">
                                        <g transform="translate(0 -5.713)">
                                            <path d="M21.964,7.925c-.321-3.535-2.823-6.1-5.954-6.1a5.918,5.918,0,0,0-5.07,2.922A5.7,5.7,0,0,0,5.99,1.826C2.86,1.826.358,4.39.037,7.925a6.289,6.289,0,0,0,.187,2.318A9.942,9.942,0,0,0,3.27,15.326l7.665,6.955,7.8-6.955a9.943,9.943,0,0,0,3.046-5.083,6.3,6.3,0,0,0,.187-2.317Zm-1.011,2.124A9.092,9.092,0,0,1,18.164,14.7l-7.225,6.446L3.839,14.7a9.1,9.1,0,0,1-2.791-4.65A5.5,5.5,0,0,1,.872,8.06l.006-.043C1.153,4.92,3.3,2.672,5.99,2.672a4.96,4.96,0,0,1,4.557,3.18l.39.924.39-.924A5.112,5.112,0,0,1,16.01,2.673c2.687,0,4.837,2.248,5.118,5.385A5.489,5.489,0,0,1,20.953,10.049Z" transform="translate(0 3.887)" fill="black"></path>
                                        </g>
                                    </svg>
                                    <p>save for later</p>
                                </a>
                                <a href="?removeProductFromCart=<?= $order['cart_id'];?>" class="flex gap-1 items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                    </svg>
                                    <p>remove</p>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else : ?>
                <div class="flex flex-col w-full h-2/3 items-center justify-center">
                    <svg width="100" height="100" viewBox="0 0 22 20.165">
                        <g transform="translate(0 -5.384)">
                            <path d="M2114.905,71.934a.482.482,0,0,0-.367-.183h-17.408l-.458-2.383c0-.183-.274-.367-.458-.367h-2.754a.459.459,0,1,0,0,.917h2.383l2.2,11.183a3.23,3.23,0,0,0,3.121,2.567H2111.7a.459.459,0,0,0,0-.917h-10.45a2.112,2.112,0,0,1-1.833-1.01l13.383-1.833a.394.394,0,0,0,.366-.365L2115,72.208a.452.452,0,0,0-.092-.275Zm-2.567,7.149-13.388,1.742-1.646-8.25H2113.9Zm-11.55,5.5a2.27,2.27,0,1,0,1.627.665A2.291,2.291,0,0,0,2100.788,84.583Zm0,3.666a1.375,1.375,0,1,1,1.375-1.375A1.41,1.41,0,0,1,2100.788,88.249Zm9.171-3.666a2.291,2.291,0,1,0,2.291,2.291,2.269,2.269,0,0,0-2.291-2.291Zm0,3.666a1.375,1.375,0,1,1,1.375-1.375A1.409,1.409,0,0,1,2109.959,88.249Z" transform="translate(-2093 -63.616)" fill="orange"></path>
                        </g>
                    </svg>
                    <h1 class="text-2xl font-semibold mt-2">Cart is empty</h1>

                    <a href="index.php" class="text-white font-semibold bg-orange-600 hover:bg-orange-700 px-5 py-2 rounded-full mt-5">Continue shopping</a>
                </div>
            <?php endif; ?>

        </div>

        <!-- bill section -->
        <div class="flex-1 flex-col ">
            <div class="flex flex-col py-4 bg-white px-4 relative h-[300px] shadow-md ">
                <h1 class="text-lg py-2 border-b border-slate-300">Price details</h1>

                <h1 class="flex items-center justify-between text-lg py-2 border-b border-slate-300">
                    <span> MRP : </span>
                    <span>₹<?= $totalPrice ?></span>
                </h1>

                <h1 class="flex items-center justify-between text-lg py-2 border-b border-slate-300">
                    <span>Discount : </span>
                    <span class="text-green-500">- ₹<?= $discount = $totalPrice - $priceafterDiscount ?></span>
                </h1>
                <h1 class="flex items-center justify-between text-lg py-2 border-b border-slate-300">
                    <span>Total Payable : </span>
                    <span>₹<?= $priceafterDiscount ?></span>
                </h1>
                <p class="text-green-500 mt-5 text-lg">Congratulations! You've just saved ₹<?= $discount ?> on your order.</p>
            </div>
            <div class="w-full flex-1">
                <a href="?user_id=<?= $userId; ?>" class="block w-full bg-orange-600 mt-5 text-white font-semibold text-center py-2 rounded-full">Place Order</a>
            </div>
        </div>

    </div>
    <?php include "../footer.php"; ?>

    <!-- <script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script> -->
</body>

</html>


<?php

if (isset($_GET['decreaseQtyid'])) {
    $id = $_GET['decreaseQtyid'];
    decrease_qty($id);
}

if (isset($_GET['increaseQtyid'])) {
    $id = $_GET['increaseQtyid'];
    increase_qty($id);
}

if (isset($_GET['removeProductFromCart'])) {
    $id = $_GET['removeProductFromCart'];
    removeProductFromCart($id);
}

if (isset($_GET['saveForLater'])) {
    $id = $_GET['saveForLater'];
    saveForLater($id, $userId, "cart.php");
}

if (isset($_GET['user_id'])) {
    $userId = $_GET['user_id'];

    $cartItems = mysqli_query($connect, "SELECT * FROM cart WHERE user_id = '$userId'");
    if (mysqli_num_rows($cartItems) == 0) {
        msg("Cart is empty.");
    }

    mysqli_query($connect, "INSERT INTO orders (user_id,order_amount) VALUES ('$userId','$priceafterDiscount')");
    $orderId = mysqli_insert_id($connect);

    while ($item = mysqli_fetch_assoc($cartItems)) {
        $productId = $item['product_id'];
        $quantity = $item['qty'];

        $priceResult = mysqli_query($connect, "SELECT discount_price FROM products WHERE id = '$productId'");
        $priceRow = mysqli_fetch_assoc($priceResult);
        if (!$priceRow) {
            msg("Product ID $productId not found.");
        }

        $price = $priceRow['discount_price'] * $quantity;

        mysqli_query($connect, "INSERT INTO order_items (order_id, product_id,user_id, quantity, price)
            VALUES ('$orderId', '$productId','$userId', '$quantity', '$price')");
    }

    // msg("Order placed successfully!");
    redirect("order_address.php?order_id=$orderId");
}

?>