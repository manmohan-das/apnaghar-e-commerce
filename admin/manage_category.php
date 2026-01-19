<?php 
    include "../config.php";
    redirectIfNotLogin();
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Category | Admin | ApnaGhar</title>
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

        <div class="flex-4 px-5 bg-slate-100 min-h-[88.8vh]">
            <!-- <h1 class="text-indigo-700 text-3xl font-bold">Welcome Admin</h1> -->

            <div class="flex justify-between items-center">
                <h1 class="mt-5 text-amber-600 text-3xl font-semibold font-[sans]">Category List</h1>
                <a href="add_category.php" class="bg-orange-500 px-4 py-2 text-white font-semibold rounded-lg hover:bg-orange-600">Add Category</a>
            </div>
            <hr class="w-[150px] mb-2 text-amber-600 h-2">
            <div class="flex p-5 rounded-lg bg-white shadow-md">
                <table class=" rounded-lg flex-1">
                    <thead>
                        <tr class="bg-slate-100">
                            <th class="border py-1">Id</th>
                            <th class="border py-1 w-[300px]">Category Name</th>
                            <th class="border py-1">Image</th>
                            <th class="border py-1">Status</th>
                            <th class="border py-1">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $callingCategory = mysqli_query($connect, "SELECT * FROM category");
                        while ($category = mysqli_fetch_array($callingCategory)):
                        ?>
                            <tr class="text-center mt-1 border">
                                <td class="border-x flex-1 py-0.5"><?= $category['id']; ?></td>
                                <td class=" flex-1 py-0.5 border-x"><?= $category['category_name']; ?></td>
                                <td class="  flex justify-center">
                                    <img src="../images/<?= $category['image']; ?>" alt="" class="h-[50px] w-auto">
                                </td>
                                <td class=" flex-1 py-0.5 border-x"><?= $category['status']; ?></td>
                                <td class=" py-0 5 border-x">
                                    <a href="" class="bg-red-500 text-white px-4 py-1 rounded-md">X</a>
                                    <a href="" class="bg-yellow-500 text-white px-2 py-1 rounded-md">Edit</a>
                                    <a href="" class="bg-blue-500 text-white px-2 py-1 rounded-md">View</a>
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



