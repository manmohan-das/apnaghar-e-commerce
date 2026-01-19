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

    <div class="p-5 bg-slate-100 h-[90.5vh] overflow-y-auto flex gap-12 px-16">
        <!-- Cart section -->
        <div class="flex flex-2 flex-col bg-white p-4 shadow-md h-[84.8vh] overflow-y-auto">
            <h1 class="text-2xl font-bold text-amber-500 font-[sans] border-b border-orange-200">Shipping and Billing address</h1>

            <?php
            $userId = $user['id'];
            $orderId = $_GET['order_id'];
            $addressSavedSuccess = "";

            // Error variables
            $nameError = "";
            $contactError = "";
            $emailError = "";
            $addressError = "";
            $cityError = "";
            $stateError = "";
            $pincodeError = "";
            $passwordError = "";
            $error = false;

            if (isset($_POST['save_address'])) {
                $name = $_POST['name'];
                $contact = $_POST['contact'];
                $email = $_POST['email'];
                $address = $_POST['address'];
                $city = $_POST['city'];
                $state = $_POST['state'];
                $pincode = $_POST['pincode'];

                //Validation
                if ($name == "") {
                    $nameError = "<p class='text-red-600 text-sm font-semibold'>Name is required</p>";
                    $error = true;
                } elseif (!preg_match("/^[A-Za-z ]{3,}$/", $name)) {
                    $nameError = "<p class='text-red-600 text-sm font-semibold'>Name is invalid</p>";
                    $error = true;
                } elseif (strlen($name) < 3) {
                    $nameError = "<p class='text-red-600 text-sm font-semibold'>Required atleast 3 characters</p>";
                }

                if ($contact == "") {
                    $contactError = "<p class='text-red-600 text-sm font-semibold'>Contact number is required</p>";
                    $error = true;
                } elseif (!preg_match("/^[6-9]{1}[0-9]{9}$/", $contact)) {
                    $contactError = "<p class='text-red-600 text-sm font-semibold'>Contact number is invalid(starts only with 6,7,8,9)</p>";
                    $error = true;
                } elseif (strlen($contact) < 10) {
                    $contactError = "<p class='text-red-600 text-sm font-semibold'>Required 10 digits</p>";
                }

                if ($email == "") {
                    $emailError = "<p class='text-red-600 text-sm font-semibold'>Email id is required</p>";
                    $error = true;
                } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $emailError = "<p class='text-red-600 text-sm font-semibold'>Email id is invalid</p>";
                    $error = true;
                // } elseif ($count > 0) {
                //     $emailError = "<p class='text-red-600 text-sm font-semibold'>Email already exists. Use another</p>";
                }


                if ($address == "") {
                    $addressError = "<p class='text-red-600 text-sm font-semibold'>Address is required</p>";
                    $error = true;
                } elseif (!preg_match("/^[A-Za-z,0-9 ]{3,}$/", $address)) {
                    $addressError = "<p class='text-red-600 text-sm font-semibold'>Address is invalid</p>";
                    $error = true;
                }

                if ($city == "") {
                    $cityError = "<p class='text-red-600 text-sm font-semibold'>City is required</p>";
                    $error = true;
                } elseif (!preg_match("/^[A-Za-z ]{3,}$/", $city)) {
                    $cityError = "<p class='text-red-600 text-sm font-semibold'>City name is invalid</p>";
                    $error = true;
                }

                if ($state == "") {
                    $stateError = "<p class='text-red-600 text-sm font-semibold'>State is required</p>";
                    $error = true;
                } elseif (!preg_match("/^[A-Za-z ]{3,}$/", $state)) {
                    $stateError = "<p class='text-red-600 text-sm font-semibold'>State name is invalid</p>";
                    $error = true;
                }

                if (empty($pincode)) {
                    $pincodeError = "<p class='text-red-600 text-sm font-semibold'>Pincode is required</p>";
                    $error = true;
                } elseif (!preg_match("/^[1-8]{1}[0-9]{5}$/", $pincode)) {
                    $pincodeError  = "<p class='text-red-600 text-sm font-semibold'>State name is invalid</p>";
                    $error = true;
                } elseif (strlen($pincode) < 6) {
                    $pincodeError = "<p class='text-red-600 text-sm font-semibold'>Pincode must be of 6 digits</p>";
                    $error = true;
                }

                if (!$error) {
                    $query = mysqli_query($connect, "INSERT INTO order_address (user_id,order_id,name,contact,email,address,city,state,pincode) 
                    VALUE ('$userId','$orderId','$name','$contact','$email','$address','$city','$state','$pincode') ");

                    if ($query) {
                        $addressSavedSuccess = "<p class='text-green-500 text-2xl font-semibold mt-2'>Address Saved Successfully.</p>";
                    }
                }
            }
            ?>
            <form action="" method="post" class="mt-8 px-5 gap-7 flex flex-col ">
                <div class="flex justify-between">
                    <label for="name">Full Name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="<?= (isset($_POST['name'])) ? $_POST['name'] : $user['name'] ?>" class="border w-[70%] py-0.5 px-3 border-slate-300">
                    <?= $nameError; ?>
                </div>
                <div class="flex justify-between">
                    <label for="email">Email <span class="text-red-500">*</span></label>
                    <input type="text" name="email" value="<?= $user['email'] ?>" class="border w-[70%] py-0.5 px-3 border-slate-300">
                    <?= $emailError; ?>
                </div>
                <div class="flex justify-between">
                    <label for="contact">Mobile No <span class="text-red-500">*</span></label>
                    <input type="text" name="contact" value="<?= $user['contact'] ?>" class="border w-[70%] py-0.5 px-3 border-slate-300">
                    <?= $contactError; ?>
                </div>
                <div class="flex justify-between">
                    <label for="pincode">Pincode<span class="text-red-500">*</span></label>
                    <input type="text" name="pincode" value="<?= $user['pincode'] ?>" class="border w-[70%] py-0.5 px-3 border-slate-300">
                    <?= $pincodeError; ?>
                </div>
                <div class="flex justify-between">
                    <label for="address">Local Address<span class="text-red-500">*</span></label>
                    <input type="text" name="address" value="<?= $user['address'] ?>" class="border w-[70%] py-0.5 px-3 border-slate-300">
                    <?= $addressError; ?>
                </div>
                <div class="flex justify-between">
                    <label for="city">City <span class="text-red-500">*</span></label>
                    <input type="text" name="city" value="<?= $user['city'] ?>" class="border w-[70%] py-0.5 px-3 border-slate-300">
                    <?= $cityError; ?>
                </div>
                <div class="flex justify-between">
                    <label for="state">State <span class="text-red-500">*</span></label>
                    <input type="text" name="state" value="<?= $user['state'] ?>" class="border w-[70%] py-0.5 px-3 border-slate-300">
                    <?= $stateError; ?>
                </div>
                <div class="flex flex-col items-end">
                    <input type="submit" name="save_address" value="Save Adress" class="border w-[30%] py-1 hover:cursor-pointer px-3 border-slate-300 bg-orange-400 text-white font-semibold">
                    <?= $addressSavedSuccess ? $addressSavedSuccess : "" ?>
                </div>
            </form>

        </div>

        <!-- bill section -->
        <div class="flex-1 flex-col ">
            <?php
            $totalPrice = 0;
            $priceafterDiscount = 0;
            $callingOrder = mysqli_query($connect, "SELECT * FROM order_items JOIN products on products.id = order_items.product_id WHERE order_id ='$orderId' ");
            $count = mysqli_num_rows($callingOrder);
            // $order = mysqli_fetch_array($callingOrder);

            while ($order = mysqli_fetch_array($callingOrder)):
                $totalPrice += $order['price'] * $order['quantity'];
                $priceafterDiscount += $order['discount_price'] * $order['quantity'];
            endwhile;
            ?>
            <div class="flex flex-col py-4 bg-white px-4 relative h-[300px] shadow-md ">
                <h1 class="text-lg py-2 border-b border-slate-300">Price details</h1>

                <h1 class="flex items-center justify-between text-lg py-2 border-b border-slate-300">
                    <span> MRP : </span>
                    <span>₹<?= $totalPrice; ?></span>
                </h1>

                <h1 class="flex items-center justify-between text-lg py-2 border-b border-slate-300">
                    <span>Discount : </span>
                    <span class="text-green-500">- ₹<?= $discount = $totalPrice - $priceafterDiscount; ?></span>
                </h1>
                <h1 class="flex items-center justify-between text-lg py-2 border-b border-slate-300">
                    <span>Total Payable : </span>
                    <span>₹<?= $priceafterDiscount; ?></span>
                </h1>
                <p class="text-green-500 mt-5 text-lg">Congratulations! You've just saved ₹<?= $discount ?> on your order.</p>
            </div>
            <div class="w-full flex-1">
                <form action="" method="post">
                    <!-- <a href="?order_id=<?= $orderId ?>" class="block w-full bg-orange-600 mt-5 text-white font-semibold text-center py-2 rounded-full">Place Order</a> -->
                    <input type="hidden" name="order_id" value="<?= $orderId ?>">
                    <input type="submit" name="place_order" value="Place Order" class="block w-full bg-orange-600 mt-5 text-white font-semibold text-center py-2 rounded-full">
                </form>
            </div>
        </div>

    </div>
    <?php include "../footer.php"; ?>

    <?php
    if (isset($_POST['place_order'])) {
        $orderId = $_POST['order_id'];

        $callingAddress = mysqli_query($connect, "SELECT * FROM order_address WHERE order_id = '$orderId' ");
        $address = mysqli_fetch_array($callingAddress);
        $addressId = "";
        $count = mysqli_num_rows($callingAddress);

        if ($count == 0) {
            msg("save the address first");
        } else {
            $addressId = $address['address_id'];
            $query = mysqli_query($connect, "UPDATE orders SET address_id = '$addressId' WHERE order_id = '$orderId'");

            if ($query) {
                $deleteCartItems = mysqli_query($connect, "DELETE FROM cart WHERE user_id = '$userId' ");
                redirect("order_placed.php?order_id=$orderId ");
            }
        }
    }
    ?>
</body>

</html>