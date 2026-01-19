<?php
include "../config.php";
redirectIfNotLogin();
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product | Admin | ApnaGhar</title>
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

        <?php

        $nameError = "";
        $priceError = "";
        $discount_priceError = "";
        $colorError = "";
        $categoryError = "";
        $dimensionError = "";
        $materialError = "";
        $descriptionError = "";
        $imageError = "";

        $id = $_GET['id'];
        $callingProducts = mysqli_query($connect, "SELECT * FROM products WHERE id='$id' ");
        $product = mysqli_fetch_array($callingProducts);

        $oldImage = "../images/{$product['image']}";

        if (isset($_POST['edit_product'])) {
            $name = $_POST['name'];
            $price = $_POST['price'];
            $discount_price = $_POST['discount_price'];
            $color = $_POST['color'];
            $category = $_POST['category'];
            $dimension = $_POST['dimension'];
            $material = $_POST['material'];
            $description = $_POST['description'];

            $image = $_FILES['image']['name'];
            $tmp_image = $_FILES['image']['tmp_name'];
            // If no new image is uploaded, use the old image
            if (empty($image)) {
                $image = $product['image'];
            } else {
                move_uploaded_file($tmp_image, "../images/$image");
            }

            // $uploadableImage = "$image";
            // if( empty($_POST['image'])){
            //     $uploadableImage = $oldImage;
            // }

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
            if (empty($image) && empty($product['image'])) {
                $imageError = "<p class='text-red-600 text-sm font-semibold'>Image is required</p>";
            }

            // price Validation
            if (empty($price)) {
                $priceError = "<p class='text-red-600 text-sm font-semibold'>Price is required</p>";
            } elseif (!preg_match("/^[0-9 ]+$/", $price)) {
                $priceError = "<p class='text-red-600 text-sm font-semibold'>Price is invalid</p>";
            }

            // discount Validation
            if (empty($discount_price)) {
                $discount_priceError = "<p class='text-red-600 text-sm font-semibold'>Discounted price is required</p>";
            } elseif (!preg_match("/^[0-9 ]+$/", $discount_price)) {
                $discount_priceError = "<p class='text-red-600 text-sm font-semibold'>Discounted price is invalid</p>";
            }

            // color Validation
            if (empty($color)) {
                $colorError = "<p class='text-red-600 text-sm font-semibold'>Color is required</p>";
            } elseif (!preg_match("/^[A-Za-z ]+$/", $color)) {
                $colorError = "<p class='text-red-600 text-sm font-semibold'>Color is invalid</p>";
            } elseif (strlen($color) < 3) {
                $colorError = "<p class='text-red-600 text-sm font-semibold'>Required atleast 3 characters</p>";
            }

            // Category Validation
            if (empty($category)) {
                $categoryError = "<p class='text-red-600 text-sm font-semibold'>Category is required</p>";
            }

            // dimension Validation
            if (empty($dimension)) {
                $dimensionError = "<p class='text-red-600 text-sm font-semibold'>Dimension is required</p>";
            } elseif (!preg_match("/^[A-Za-z0-9*. ]+$/", $dimension)) {
                $dimensionError = "<p class='text-red-600 text-sm font-semibold'>Dimension is invalid</p>";
            }
            // elseif (strlen($dimension) < 4) {
            //     $dimensionError = "<p class='text-red-600 text-sm font-semibold'>Required atleast 4 characters</p>";
            // }

            // Material Validation
            if (empty($material)) {
                $materialError = "<p class='text-red-600 text-sm font-semibold'>Material is required</p>";
            } elseif (!preg_match("/^[A-Za-z, ]+$/", $material)) {
                $materialError = "<p class='text-red-600 text-sm font-semibold'>Material is invalid</p>";
            } elseif (strlen($material) < 4) {
                $materialError = "<p class='text-red-600 text-sm font-semibold'>Required atleast 4 characters</p>";
                $stockError = "<p class='text-red-600 text-sm font-semibold'>Stock is invalid</p>";
            }

            // Description Validation
            if (empty($description)) {
                $descriptionError = "<p class='text-red-600 text-sm font-semibold'>Description is required</p>";
            } elseif (strlen($description) < 20) {
                $descriptionError = "<p class='text-red-600 text-sm font-semibold'>Required atleast 20 characters</p>";
            }

            // Insertion
            if (!$nameError && !$priceError && !$discount_priceError && !$colorError && !$categoryError && !$dimensionError && !$materialError && !$descriptionError) {
                $query = mysqli_query($connect, "UPDATE products SET name='$name',price='$price',discount_price='$discount_price',
                color='$color',category='$category',dimension='$dimension',material='$material',description='$description',
                image='$image' WHERE id = '$id' ");

                if ($query) {
                    redirect("manage_products.php");
                } else {
                    msg("failed to add product");
                }
            }
        }
        ?>

        <div class="flex-4 mx-5 pb-5">
            <h1 class="mt-5 text-amber-600 text-3xl font-semibold font-[sans] mb-3">Add New Product</h1>
            <div class="flex flex-col border-2 border-orange-600 rounded-lg px-5 py-3 bg-white">

                <form action="" method="post" enctype="multipart/form-data" class="mt-3 border-orange-800 rounded-lg flex flex-col gap-3">
                    <p class="text-orange-500 font-bold">Fill all required field</p>
                    <hr class="-mt-3 w-[150px] text-orange-600">
                    <div class="flex flex-col gap-1 px-3 py-1">
                        <label for="name">Product Name</label>
                        <input type="text" name="name" value="<?= isset($_POST['name']) ? $_POST['name'] : $product['name']; ?>" id="" class="border border-orange-400 py-1 px-2 rounded-md focus:outline-none focus:border-orange-700">
                        <?= $nameError; ?>
                    </div>
                    <div class="flex">
                        <span class="flex flex-3 flex-col gap-1">
                            <div class="flex flex-col gap-1 px-3 py-1">
                                <label for="image">Image</label>
                                <input type="file" name="image" id="image" value="<?= isset($_FILES['image']) ? $_FILES['image'] : $product['image']; ?>" class="border border-orange-400 py-1 px-2 rounded-md focus:outline-none focus:border-orange-700">
                                <?= $imageError; ?>
                            </div>
                            <div class="flex flex-col gap-1 px-3 py-1">
                                <label for="price">Price</label>
                                <input type="number" name="price" value="<?= isset($_POST['price']) ? $_POST['price'] : $product['price']; ?>" id="" class="border border-orange-400 py-1 px-2 rounded-md focus:outline-none focus:border-orange-700">
                                <?= $priceError; ?>
                            </div>
                            <div class="flex flex-col gap-1 px-3 py-1">
                                <label for="discount_price">Discounted Price</label>
                                <input type="number" name="discount_price" value="<?= isset($_POST['discount_price']) ? $_POST['discount_price'] : $product['discount_price']; ?>" id="" class="border border-orange-400 py-1 px-2 rounded-md focus:outline-none focus:border-orange-700">
                                <?= $discount_priceError; ?>
                            </div>
                        </span>
                        <span class="flex-1 flex items-center justify-center">
                            <img src="../images/<?= isset($_FILES['image']) ? $_FILES['image'] : $product['image']; ?>" alt="" class="h-[200px] w-[200px] mt-4 rounded-lg focus:outline-none focus:border-orange-700">
                        </span>
                    </div>
                    <div class="flex flex-col gap-1 px-3 py-1">
                        <label for="color">colors</label>
                        <input type="text" name="color" value="<?= isset($_POST['color']) ? $_POST['color'] : $product['color']; ?>" id="" class="border border-orange-400 py-1 px-2 rounded-md focus:outline-none focus:border-orange-700">
                        <?= $colorError; ?>
                    </div>
                    <div class="flex flex-col gap-1 px-3 py-1">
                        <label for="category">Category</label>
                        <select name="category" class="border border-orange-400 py-1 px-2 rounded-m focus:outline-none focus:border-orange-700d">
                            <option value="<?= isset($_POST['category']) ? $_POST['category'] : $product['category']; ?>">Select category</option>
                            <option>Chair</option>
                            <option>Table</option>
                            <option>Bed</option>
                            <option>Sofa</option>
                        </select>
                        <?= $categoryError; ?>
                    </div>
                    <div class="flex flex-col gap-1 px-3 py-1">
                        <label for="dimensions">Dimensions</label>
                        <input type="text" name="dimension" value="<?= isset($_POST['dimension']) ? $_POST['dimension'] : $product['dimension']; ?>" id="" class="border border-orange-400 py-1 px-2 rounded-md focus:outline-none focus:border-orange-700">
                        <?= $dimensionError; ?>
                    </div>
                    <div class="flex flex-col gap-1 px-3 py-1">
                        <label for="material">Material</label>
                        <input type="text" name="material" value="<?= isset($_POST['material']) ? $_POST['material'] : $product['material']; ?>" id="" class="border border-orange-400 py-1 px-2 rounded-md focus:outline-none focus:border-orange-700">
                        <?= $materialError; ?>
                    </div>
                    <div class="flex flex-col gap-1 px-3 py-1">
                        <label for="description">Description</label>
                        <textarea name="description" rows="4" id="" class="border border-orange-400 py-1 px-2 rounded-md focus:outline-none focus:border-orange-700"><?= isset($_POST['description']) ? $_POST['description'] : $product['description']; ?></textarea>
                        <?= $descriptionError; ?>
                    </div>
                    <div class="flex gap-1 px-3 py-1">
                        <div class="flex flex-3 gap-1 px-3 py-1 bg-orange-600 rounded-lg mt-3 hover:bg-orange-700 hover:cursor-pointer">
                            <input type="submit" name="edit_product" value="Edit product" class="text-white font-semibold text-lg w-full">
                        </div>
                        <div class="flex flex-1 gap-1 px-3 py-1 bg-slate-300 rounded-lg mx-3 mt-3 hover:bg-slate-700 hover:cursor-pointer text-center">
                            <!-- <input type="submit" name="edit_cancel" value="Cancel" class="text-slate-700 font-semibold text-lg w-full hover:text-slate-300"> -->
                            <a href="manage_products.php" class="text-slate-700 font-semibold text-lg w-full hover:text-slate-300">Cancel</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

</body>

</html>