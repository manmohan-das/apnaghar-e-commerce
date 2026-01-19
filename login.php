<?php
include "config.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Login</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body>
    <div class="shadow w-full mb-1">
        <?php include "header.php"; ?>
    </div>
    <div class="flex h-[90vh] w-full bg-gray-100 justify-center items-center ">
        <div class="flex flex-col w-1/3">
            <?php
            $loginError = "";
            if (isset($_POST['login'])) {
                $email = $_POST['email'];
                $password = $_POST['password'];

                $callingUser = mysqli_query($connect, "SELECT * FROM users WHERE email = '$email' OR contact = '$email' ");
                $userData = mysqli_fetch_array($callingUser);
                $count = mysqli_num_rows($callingUser);

                if ($count > 0) {
                    if ($userData['password'] == md5($password)) {
                        $_SESSION['user'] = $userData;
                        redirect("user/index.php");
                    } else {
                        $loginError =  "<p class='text-red-600 text-md font-semibold '>Invalid Credential!</p>";
                    }
                } else {
                    $loginError = "<p class='text-red-600 text-md font-semibold'>Invalid Email or Contact!</p>";
                }
            }
            ?>
            <form action="" method="post" class="w-full border border-orange-300 bg-white shadow-lg px-5 py-3 rounded-lg flex flex-col gap-5">
                <h1 class="text-2xl font-semibold text-orange-500 mb-5 border-b border-orange-500">User Login</h1>
                <div class="flex flex-col">
                    <label for="email">Email/mobile</label>
                    <input type="text" name="email" id="" class="border border-orange-400 py-1 px-2 rounded-md focus:outline-none focus:border-orange-700">
                </div>
                <div class="flex flex-col">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="" class="border border-orange-400 py-1 px-2 rounded-md focus:outline-none focus:border-orange-700">
                </div>
                <div class="flex flex-col gap-1 px-3 py-1 bg-orange-600 rounded-lg mt-3 hover:bg-orange-700 hover:cursor-pointer">
                    <input type="submit" name="login" value="Login" id="" class="text-white font-semibold text-lg w-full">
                </div>
                <?= $loginError; ?></p>
                <div class="flex justify-center gap-3 mb-2">
                    <p class="text-orange-600 font-semibold text-md">Don't have account?</p>
                    <a href="create_account.php" class="text-orange-600 font-semibold text-md border-b border-b-transparent hover:border-b hover:border-b-orange-700">Register here</a>
                </div>
            </form>


        </div>
    </div>

    <?php include "footer.php"; ?>

</body>

</html>