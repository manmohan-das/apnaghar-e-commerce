<?php 
    include "../config.php";
    redirectIfNotLogin();
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products | Admin | ApnaGhar</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body>

    <div class="shadow flex">
        <?php include "header.php"; ?>
    </div>

    <div class="flex pt-4 bg-slate-100 ">
        <div class="flex-1 h-auto px-5 bg-white -mt-3">
            <?php include "sidebar.php"; ?>
        </div>

        <div class="flex-4 px-5 pb-8 bg-slate-100">
            <!-- <h1 class="text-indigo-700 text-3xl font-bold">Welcome Admin</h1> -->

            <div class="flex justify-between items-center">
                <h1 class="mt-5 text-amber-600 text-3xl font-semibold font-[sans]">Products List</h1>
                <a href="add_product.php" class="bg-amber-600 px-4 py-2 text-white font-semibold rounded-lg hover:bg-orange-600">Add product</a>
            </div>
            <hr class="w-[150px] mb-2 text-amber-600 h-2">
            <div class="flex p-5 rounded-lg bg-white shadow-lg">
                <table class=" rounded-lg flex-1">
                    <thead>
                        <tr class="bg-slate-100">
                            <th class="border py-1">Id</th>
                            <th class="border py-1 w-[300px]">Name</th>
                            <th class="border py-1">Category</th>
                            <th class="border py-1">Price</th>
                            <th class="border py-1">Discounted Price</th>
                            <th class="border py-1">Material</th>
                            <th class="border py-1">Stock</th>
                            <th class="border py-1">Image</th>
                            <th class="border py-1">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $callingProducts = mysqli_query($connect, "SELECT * FROM category JOIN products ON category.id = products.category where products.status = 1 ");
                        while ($products = mysqli_fetch_array($callingProducts)):
                        ?>
                            <tr class="text-center mt-1">
                                <td class="border flex-1 py-0.5"><?= $products['id']; ?></td>
                                <td class="border flex-1 py-0.5  w-[300px]"><?= $products['name']; ?></td>
                                <td class="border flex-1 py-0.5"><?= $products['category_name']; ?></td>
                                <td class="border flex-1 py-0.5"><?= $products['price']; ?></td>
                                <td class="border flex-1 py-0.5"><?= $products['discount_price']; ?></td>
                                <td class="border flex-1 py-0.5"><?= $products['material']; ?></td>
                                <td class="border flex-1 py-0.5"><?= $products['stock']; ?></td>
                                <td class="border-b py-0.5 flex justify-center">
                                    <img src="../images/<?= $products['image']; ?>" alt="" class="h-[50px] w-[50px] p-1">
                                </td>
                                <td class="border py-0 5">
                                    <a href="delete_product.php?id=<?=$products['id'];?>" class="bg-red-500 text-white px-4 py-1 rounded-md">X</a>
                                    <a href="edit_product.php?id=<?=$products['id'];?>" class="bg-yellow-500 text-white px-2 py-1 rounded-md">Edit</a>
                                    <a href="view_product.php?id=<?=$products['id'];?>" class="bg-blue-500 text-white px-2 py-1 rounded-md">View</a>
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



