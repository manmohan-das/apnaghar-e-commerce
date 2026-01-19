<?php
include "../config.php";
redirectIfNotLogin();
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Products | Admin | ApnaGhar</title>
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

        <div class="flex-4 px-5 pt-0 bg-slate-100 min-h-[88.8vh] pb-3">
            <!-- <h1 class="text-indigo-700 text-3xl font-bold">Welcome Admin</h1> -->

            <div class="flex justify-between items-center">
                <h1 class="mt-5 text-amber-600 text-3xl font-semibold font-[sans]">Products Details</h1>
                <a href="manage_products.php" class="bg-slate-300 text-white text-lg px-5 py-1.5 rounded-lg">Back</a>
            </div>
            <hr class="w-[210px] mb-2 text-amber-600 h-2">
            <div class="flex p-5 rounded-lg bg-white">
                <table class=" rounded-lg flex-1">
                    <thead>
                        <?php
                        $id = $_GET['id'];
                        $callingProducts = mysqli_query($connect, "SELECT * FROM category JOIN products ON category.id = products.category where products.id = '$id' ");
                        while ($products = mysqli_fetch_array($callingProducts)):
                        ?>
                            <tr class="bg-slate-100">
                                <th class="border py-1">Id</th>
                                <td class="border flex-1 py-0.5 pl-2"><?= $products['id']; ?></td>
                            </tr>
                            <tr>
                                <th class="border py-1 w-[300px]">Name</th>
                                <td class="border flex-1 py-0.5  w-[300px] pl-2"><?= $products['name']; ?></td>
                            </tr>
                            <tr>
                                <th class="border py-1">Category</th>
                                <td class="border flex-1 py-0.5 pl-2"><?= $products['category_name']; ?></td>
                            </tr>
                            <tr>
                                <th class="border py-1">Price</th>
                                <td class="border flex-1 py-0.5 pl-2"><?= $products['price']; ?></td>
                            </tr>
                            <tr>
                                <th class="border py-1">Discounted Price</th>
                                <td class="border flex-1 py-0.5 pl-2"><?= $products['discount_price']; ?></td>
                            </tr>
                            <tr>
                                <th class="border py-1">Material</th>
                                <td class="border flex-1 py-0.5 pl-2"><?= $products['material']; ?></td>
                            </tr>
                            <tr>
                                <th class="border py-1">Image</th>
                                <td class="p-1 border pl-2">
                                    <img src="../images/<?= $products['image']; ?>" alt="" class="h-[50px] w-[50px]">
                                </td>
                            </tr>
                            <!-- <tr>
                                <th class="border py-1">Action</th>
                                <td class="border py-0 5">
                                    <a href="delete_product.php?id=<?= $products['id']; ?>" class="bg-red-500 text-white px-4 py-1 rounded-md">X</a>
                                    <a href="edit_product.php?id=<?= $products['id']; ?>" class="bg-yellow-500 text-white px-2 py-1 rounded-md">Edit</a>
                                    <a href="" class="bg-blue-500 text-white px-2 py-1 rounded-md">View</a>
                                </td>
                            </tr> -->
                        <?php endwhile; ?>
                    </thead>
                </table>
            </div>
            <div class="flex justify-between items-center">
                <h1 class="mt-10 text-amber-600 text-3xl font-semibold font-[sans]">Products Images</h1>
                <a href="add_images.php?product_id=<?= $id; ?>" class="bg-amber-600 text-white font-semibold text-lg px-3 py-1 rounded mt-8">Add Product Images</a>
            </div>
            <hr class="w-[210px] mb-2 text-amber-600 h-2">
            <div class="grid grid-cols-4 gap-5 p-3 rounded-lg">
                <?php
                $callingProductImages = mysqli_query($connect, "SELECT * FROM product_images WHERE product_id = '$id' ");
                $count = mysqli_num_rows($callingProductImages);

                if ($count == 0) :
                ?>
                    <p class="text-3xl text-red-400">No Images Available</p>
                    <?php else :
                    while (($productImages = mysqli_fetch_array($callingProductImages))): ?>
                        <img src="../images/<?= $productImages['image']; ?>" class="h-[200px] w-[200px] bg-white p-1 rounded-md">
                    <?php endwhile; ?>
                <?php endif; ?>

            </div>
        </div>
    </div>
</body>

</html>