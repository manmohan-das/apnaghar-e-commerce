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
    <title>Home | ApnaGhar</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body>

    <div class="shadow w-full">
        <?php include "header.php"; ?>
    </div>
    <div class="flex flex-1">
        <?php include "../banner.php";?>
    </div>
    
    <div class="flex flex-col text-center py-10 px-10 pt-4">
        <h1 class="text-4xl font-[sans]">Top Picks</h1>
        <h1>Immersive Collection for your Dream House</h1>
        <div class="grid grid-cols-4 gap-5 pt-5">
            <?php
            $callingCategory = mysqli_query($connect, "SELECT * FROM category");
            while ($category = mysqli_fetch_array($callingCategory)) :
            ?>
                <a href="category_product.php?category_id=<?= $category['id'] ?>" class="flex flex-col items-center">
                    <img src="../images/<?= $category['image'] ?>" alt="" class="h-[180px] w-[220px] object-contain bg-transparent">
                    <h1 class="-ml-5"><?= $category['category_name'] ?></h1>
                </a>
            <?php endwhile; ?>
        </div>
    </div>

    <div class="p-10 bg-gray-50">
        <h1 class="text-3xl font-bold text-amber-500 font-[sans]">Latest Collection</h1>
        <hr class="w-[220px] border-b-2 mb-7 border-orange-700">
        <!-- Card holder -->
        <div class="grid grid-cols-4 gap-10 ">

            <?php
            $userId = $_SESSION['user']['id'];

            $callingProducts = mysqli_query($connect, "SELECT * FROM products WHERE status = 1 ");
            while ($products = mysqli_fetch_array($callingProducts)):
                $product_id = $products['id'];
                $callingWishlist = mysqli_query($connect, "SELECT * FROM wishlist WHERE user_id = '$userId' and product_id='$product_id'");

                $isWishlisted = false;

                if (mysqli_num_rows($callingWishlist)) {
                    $isWishlisted = true;
                }
            ?>
                <!-- Cards -->
                <div class="flex flex-col bg-white shadow-md p-2 rounded-lg hover:scale-103 hover:shadow-lg z-10 gap-1 relative">
                    <a href="product_details.php?product_id=<?= $product_id;?>" >
                    <!-- <a href=""> -->
                        <img src="../images/<?= $products['image']; ?>" alt="" class="rounded-t-md cover h-[270px]">
                    </a>
                    <a href="?addToWishlist=<?= $products['id']; ?>" class="absolute top-4 right-4">
                        <?php
                        if ($isWishlisted) : ?>
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="red" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 
                                        5.42 4.42 3 7.5 3c1.74 0 3.41 0.81 4.5 
                                        2.09C13.09 3.81 14.76 3 16.5 3 19.58 
                                        3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 
                                        11.54L12 21.35z" />
                            </svg>
                        <?php else : ?>
                            <svg width="28" height="28" viewBox="0 0 22 20.455">
                                <g transform="translate(0 -5.713)">
                                    <path d="M21.964,7.925c-.321-3.535-2.823-6.1-5.954-6.1a5.918,5.918,0,0,0-5.07,2.922A5.7,5.7,0,0,0,
                                        5.99,1.826C2.86,1.826.358,4.39.037,7.925a6.289,6.289,0,0,0,.187,2.318A9.942,9.942,0,0,0,3.27,
                                        15.326l7.665,6.955,7.8-6.955a9.943,9.943,0,0,0,3.046-5.083,6.3,6.3,0,0,0,.187-2.317Zm-1.011,
                                        2.124A9.092,9.092,0,0,1,18.164,14.7l-7.225,6.446L3.839,14.7a9.1,9.1,0,0,1-2.791-4.65A5.5,5.5,0,0,1,
                                        .872,8.06l.006-.043C1.153,4.92,3.3,2.672,5.99,2.672a4.96,4.96,0,0,1,4.557,3.18l.39.924.39-.924A5.112,
                                        5.112,0,0,1,16.01,2.673c2.687,0,4.837,2.248,5.118,5.385A5.489,5.489,0,0,1,20.953,10.049Z" transform="translate(0 3.887)" fill="white"></path>
                                </g>
                            </svg>
                        <?php endif; ?>
                    </a>
                    <span class="flex flex-col h-[60px] mb-4">
                        <h1 class="text-md"><?= $products['name']; ?></h1>
                        <h1 class="text-[10px] text-slate-400">{<?= $products['color']; ?>} {<?= $products['material']; ?>}</h1>
                    </span>
                    <div class="flex gap-4 items-center justify-between">
                        <!-- <h1 class="text-sm">Available Stock : <?= $products['stock']; ?></h1> -->
                        <span class="flex gap-2 items-end">
                            <h1 class="text-xl font-semibold">₹<?= $products['discount_price']; ?></h1>
                            <h3 class="line-through text-md text-slate-400">₹<?= $products['price']; ?></h3>
                        </span>
                        <span class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                fill="currentColor"
                                viewBox="0 0 24 24"
                                stroke-width="1.5"
                                stroke="currentColor"
                                class="size-5 text-green-600">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                            </svg>
                            <p class="text-green-500"><?= number_format((100 - ($products['discount_price'] / $products['price']) * 100), 2) ?>%</p>
                        </span>
                    </div>
                    <a href="?add_to_cart=<?= $products['id']; ?>" class="bg-orange-500 py-1 rounded-lg text-white font-semibold text-center mt-2">Add to cart</a>
                </div>
            <?php endwhile; ?>

        </div>
    </div>

    <?php

    if (isset($_GET['add_to_cart'])) {
        $id = $_GET['add_to_cart'];
        addToOrder($id, $userId);
    }


    if (isset($_GET['addToWishlist'])) {
        $id = $_GET['addToWishlist'];
        addToWishlist($id, $userId, "index.php");
    }

    ?>

    <?php include "../footer.php"; ?>

    <!-- <script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script> -->
</body>

</html>