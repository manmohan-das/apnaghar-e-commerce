<?php
include "../config.php";
redirectIfNotLogin();
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Category | Admin | ApnaGhar</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body>

    <div class="shadow flex">
        <?php include "header.php"; ?>
    </div>

    <div class="flex pt-4 bg-slate-100 ">
        <div class="flex-1 h-screen px-5 bg-white -mt-3">
            <?php include "sidebar.php"; ?>
        </div>

        <?php

        $nameError = "";
        $imageError = "";

        if (isset($_POST['add_category'])) {
            $name = $_POST['name'];

            $image = $_FILES['image']['name'];
            $tmp_image = $_FILES['image']['tmp_name'];
            move_uploaded_file($tmp_image, "../images/$image");

            // VALIDATION

            // name Validation
            if (empty($name)) {
                $nameError = "<p class='text-red-600 text-sm font-semibold'>Name is required</p>";
            } elseif (!preg_match("/^[A-Za-z0-9 ]+$/", $name)) {
                $nameError = "<p class='text-red-600 text-sm font-semibold'>Name is invalid</p>";
            } elseif (strlen($name) < 4) {
                $nameError = "<p class='text-red-600 text-sm font-semibold'>Required atleast 4 characters</p>";
            }

            // image Validation
            if (empty($image)) {
                $imageError = "<p class='text-red-600 text-sm font-semibold'>Image is required</p>";
            } 

            // Insertion
            if (!$nameError) {

                $query = mysqli_query($connect, "INSERT INTO category (category_name,image) value('$name','$image') ");

                if ($query) {
                    redirect("add_category.php");
                } else {
                    msg("failed to add category");
                }
            }
        }
        ?>

        <div class="flex-4 mx-5 pb-3">
            <h1 class="mt-5 text-amber-600 text-3xl font-semibold font-[sans] mb-3">Add New Category</h1>
            <div class="flex flex-col border-2 border-orange-600 rounded-lg px-5 py-3 bg-white">

                <form action="" method="post" enctype="multipart/form-data" class="mt-3 border-orange-800 rounded-lg flex flex-col gap-3">
                    <p class="text-orange-500 font-bold">Fill all required field</p>
                    <hr class="-mt-3 w-[150px] text-orange-600">
                    <div class="flex flex-col gap-1 px-3 py-1">
                        <label for="name">Category Name</label>
                        <input type="text" name="name" value="<?= isset($_POST['name']) ? $_POST['name'] : null; ?>" id="" class="border border-orange-400 py-1 px-2 rounded-md focus:outline-none focus:border-orange-700">
                        <?= $nameError; ?>
                    </div>
                    <div class="flex flex-col gap-1 px-3 py-1">
                        <label for="image">Image</label>
                        <input type="file" name="image" id="image" value="<?= isset($_POST['image']) ? $_POST['image'] : null; ?>" class="border border-orange-400 py-1 px-2 rounded-md focus:outline-none focus:border-orange-700 outline-none">
                        <?= $imageError; ?>
                    </div>
                    <div class="flex flex-col gap-1 px-3 py-1 bg-orange-600 rounded-lg mx-3 mt-3 hover:bg-orange-700 hover:cursor-pointer">
                        <input type="submit" name="add_category" value="Add Category" class="text-white font-semibold text-lg w-full">
                    </div>
                </form>
            </div>
        </div>
    </div>

</body>

</html>