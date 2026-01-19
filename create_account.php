<?php include "config.php"; ?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register yourself | ApnaGhar</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body>

    <div class="shadow w-full mb-1">
        <?php include "header.php"; ?>
    </div>

    <div class="flex pt-4 bg-slate-100 flex-1 justify-center ">
        <div class="flex flex-col mx-5 pb-3 w-2/5  mb-10">
            <h1 class="mt-5 text-amber-600 text-3xl font-semibold font-[sans] mb-3">New User Registration</h1>
            <!-- <hr class="w-[100px] text-orange-600"> -->
            <div class="flex flex-col border-2 border-orange-600 rounded-lg px-5 py-3 bg-white">
                <?php
                $nameError = "";
                $contactError = "";
                $emailError = "";
                $addressError = "";
                $cityError = "";
                $stateError = "";
                $pincodeError = "";
                $passwordError = "";
                $error = false;

                if (isset($_POST['add_user'])) {
                    $name = $_POST['name'];
                    $contact = $_POST['contact'];
                    $email = $_POST['email'];
                    $address = $_POST['address'];
                    $city = $_POST['city'];
                    $state = $_POST['state'];
                    $pincode = $_POST['pincode'];
                    $password = $_POST['password'];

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
                    } elseif (!strlen($contact) == 10) {
                        $nameError = "<p class='text-red-600 text-sm font-semibold'>Required 10 digits</p>";
                    }

                    $query = mysqli_query($connect, "SELECT * FROM users where email = '$email' ");
                    $count = mysqli_num_rows($query);
                    if ($email == "") {
                        $emailError = "<p class='text-red-600 text-sm font-semibold'>Email id is required</p>";
                        $error = true;
                    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        $emailError = "<p class='text-red-600 text-sm font-semibold'>Email id is invalid</p>";
                        $error = true;
                    } elseif ($count > 0) {
                        $emailError = "<p class='text-red-600 text-sm font-semibold'>Email already exists. Use another</p>";
                    }


                    if ($address == "") {
                        $addressError = "<p class='text-red-600 text-sm font-semibold'>Address is required</p>";
                        $error = true;
                    } elseif (!preg_match("/^[A-Za-z ]{3,}[0-9]{0,}$/", $address)) {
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

                    if (empty($password)) {
                        $passwordError = "<p class='text-red-600 text-sm font-semibold'>Password is required</p>";
                        $error = true;
                    } elseif (strlen($password) < 8) {
                        $passwordError = "<p class='text-red-600 text-sm font-semibold'>Password must be of atleast 8 characters</p>";
                        $error = true;
                    }

                    if (!$error) {
                        $password = md5($password);
                        $query = mysqli_query($connect, "INSERT INTO users (name,contact,email,address,city,state,pincode,password) 
                        value('$name','$contact','$email','$address','$city','$state','$pincode','$password')");

                        if ($query) {
                            redirect("login.php");
                        } else {
                            msg("failed to register! please try again.");
                        }
                    }
                }

                ?>

                <form action="" method="post" enctype="multipart/form-data" class="mt-3 border-orange-800 rounded-lg grid gap-3 grid-cols-2">
                    <div class="col-span-2">
                        <p class="text-orange-500 font-bold">Fill all required field</p>
                        <hr class=" w-[150px] text-orange-600">
                    </div>
                    <div class="flex flex-col gap-1 px-3 py-1 cols-span-1">
                        <label for="name">Name</label>
                        <input type="text" name="name" value="<?= (isset($_POST['name'])) ? $_POST['name'] : "" ?>" id="" class="border border-orange-400 py-1 px-2 rounded-md focus:outline-none focus:border-orange-700">
                        <?= $nameError; ?>
                    </div>
                    <div class="flex flex-col gap-1 px-3 py-1 col-span-1">
                        <label for="contact">Contact No</label>
                        <input type="text" name="contact" value="<?= (isset($_POST['contact'])) ? $_POST['contact'] : "" ?>" id="" class="border border-orange-400 py-1 px-2 rounded-md focus:outline-none focus:border-orange-700">
                        <?= $contactError; ?>
                    </div>
                    <div class="flex flex-col gap-1 px-3 py-1 col-span-2">
                        <label for="email">Email id</label>
                        <input type="email" name="email" value="<?= (isset($_POST['email'])) ? $_POST['email'] : "" ?>" id="" class="border border-orange-400 py-1 px-2 rounded-md focus:outline-none focus:border-orange-700">
                        <?= $emailError; ?>
                    </div>
                    <div class="flex flex-col gap-1 px-3 py-1 col-span-2">
                        <label for="address">Address</label>
                        <input type="text" name="address" value="<?= (isset($_POST['address'])) ? $_POST['address'] : "" ?>" id="" class="border border-orange-400 py-1 px-2 rounded-md focus:outline-none focus:border-orange-700">
                        <?= $addressError; ?>
                    </div>
                    <div class="flex flex-col gap-1 px-3 py-1">
                        <label for="city">City</label>
                        <input type="text" name="city" value="<?= (isset($_POST['city'])) ? $_POST['city'] : "" ?>" id="" class="border border-orange-400 py-1 px-2 rounded-md focus:outline-none focus:border-orange-700">
                        <?= $cityError; ?>
                    </div>
                    <div class="flex flex-col gap-1 px-3 py-1">
                        <label for="state">State</label>
                        <input type="text" name="state" value="<?= (isset($_POST['state'])) ? $_POST['state'] : "" ?>" id="" class="border border-orange-400 py-1 px-2 rounded-md focus:outline-none focus:border-orange-700">
                        <?= $stateError; ?>
                    </div>
                    <div class="flex flex-col gap-1 px-3 py-1">
                        <label for="pincode">Pincode</label>
                        <input type="text" name="pincode" value="<?= (isset($_POST['pincode'])) ? $_POST['pincode'] : "" ?>" id="" class="border border-orange-400 py-1 px-2 rounded-md focus:outline-none focus:border-orange-700">
                        <?= $pincodeError; ?>
                    </div>
                    <div class="flex flex-col gap-1 px-3 py-1">
                        <label for="password">Password</label>
                        <input type="password" name="password" value="" id="" class="border border-orange-400 py-1 px-2 rounded-md focus:outline-none focus:border-orange-700">
                        <?= $passwordError; ?>
                    </div>
                    <div class="flex flex-col gap-1 px-3 py-1 bg-orange-600 rounded-lg mx-3 mt-3 hover:bg-orange-700 hover:cursor-pointer col-span-2">
                        <input type="submit" name="add_user" value="Register" class="text-white font-semibold text-lg w-full">
                    </div>
                </form>
                <div class="flex mt-5 px-3 justify-center gap-3">
                    <p class="text-orange-600 font-semibold text-md">Already have an account ?</p>
                    <a href="login.php" class="text-orange-600 font-semibold text-md border-b border-transparent hover:border-b hover:border-orange-700">Login here</a>
                </div>
            </div>

        </div>
    </div>
    <?php include "footer.php"; ?>

</body>

</html>