<?php
include "../config.php";
redirectIfNotLogin();
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Images | Admin | ApnaGhar</title>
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
        $success_msg = "";
        $product_id = $_GET["product_id"];

        $imageError = "";

        if (isset($_POST['add_image'])) {

            $image = $_FILES['image']['name'];
            $tmp_image = $_FILES['image']['tmp_name'];
            move_uploaded_file($tmp_image, "../images/$image");

            // image Validation
            if (empty($image)) {
                $imageError = "<p class='text-red-600 text-sm font-semibold'>Image is required</p>";
            }

            // Insertion
            if (!$imageError) {
                $query = mysqli_query($connect, "INSERT INTO product_images (product_id,image) value('$product_id','$image') ");

                if ($query) {
                    $success_msg = "<p class='text-md font-medium text-green-500'>image added successfully.</p>";
                    header("Location: add_images.php?product_id=" . $product_id);
                    exit;
                } else {
                    msg("failed to add image");
                }
            }
        }
        ?>

        <div class="flex-4 mx-5 pb-3">
            <div class="flex justify-between items-center">
                <h1 class="mt-5 text-amber-600 text-3xl font-semibold font-[sans] mb-3">Add Product Images</h1>
                <a href="manage_products.php" class="bg-slate-300 text-gray-800 px-3 py-1 rounded">Done</a>
            </div>
            <div class="flex flex-col border-2 border-orange-600 rounded-lg px-5 py-3 bg-white">

                <form action="" method="post" enctype="multipart/form-data" class="mt-3 border-orange-800 rounded-lg flex flex-col gap-3">
                    <div class="flex">
                        <span class="flex flex-3 flex-col gap-1">
                            <div class="flex flex-col gap-1 px-3 py-1">
                                <label for="image">Image</label>
                                <input type="file" name="image" id="image" value="<?= isset($_POST['image']) ? $_POST['image'] : null; ?>" class="border border-orange-400 py-1 px-2 rounded-md focus:outline-none focus:border-orange-700 outline-none">
                                <?= $imageError; ?>
                            </div>
                        </span>
                    </div>
                    <div class="flex flex-col gap-1 px-3 py-1 bg-orange-600 rounded-lg mx-3 mt-3 hover:bg-orange-700 hover:cursor-pointer">
                        <input type="submit" name="add_image" value="Add image" class="text-white font-semibold text-lg w-full">
                    </div>
                    <?= $success_msg; ?>
                </form>
            </div>
            <?php
            $callingImages = mysqli_query($connect, " SELECT * FROM product_images WHERE product_id = '$product_id' ");
            while ($productImage = mysqli_fetch_array($callingImages)) :
            ?>
                <div class="grid grid-cols-3 gap-5 mt-5">
                    <img src="../images/<?= $productImage['image'] ?>" alt="" class="h-[100px] w-[100px]">
                </div>
            <?php endwhile; ?>

        </div>
    </div>

</body>

</html>