<?php include "../config.php"; 

    // $password = md5("12345678");
    // $query = mysqli_query($connect,"insert into admin (email,password) value('manmohan@gmail.com','$password') ")

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin login | ApnaGhar</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body >

    <div class="text-amber-600 bgb-white py-2 px-16 flex justify-between items-center w-full w-full shadow-md h-16">
        <div class="flex flex-col">
            <a href="index.php" class="text-3xl font-bold my-1">ApnaGhar Admin</a>
            <!-- <p class="text-xs text-white font-[cursive] italic -mt-2">From our hands to your ApnaGhar</p> -->
        </div>
    </div>
    <div class="flex flex-col h-[89vh] w-full justify-center items-center bg-slate-100 mt-1">
        <div class="bg-white shadow-lg px-10 py-5 w-1/3">
            <h1 class="text-orange-600 text-3xl font-bold">Admin Login</h1>
            <hr class="text-orange-700 mt-2 mb-4">
            <form action="" method="post" class="flex flex-col gap-4">
                <div class="flex flex-col">
                    <label for="email" class="">Email</label>
                    <input type="text" name="email" id="" placeholder="example@email" class="bg-slate-100 px-2 py-1">
                </div>
                <div class="flex flex-col">
                    <label for="password" class="">Password</label>
                    <input type="password" name="password" id="" placeholder="********" class="bg-slate-100 px-2 py-1">
                </div>
                <div class="flex flex-col">
                    <input type="submit" name="login" id=""  class="bg-slate-100 text-lg font-semibold px-2 py-1 my-5  hover:cursor-pointer">
                </div>
            </form>
            <?php
                if(isset($_POST['login'])){
                    $email = $_POST['email'];
                    $password = $_POST['password'];

                    $query = mysqli_query($connect,"SELECT * FROM admin WHERE email = '$email' ");

                    $count = mysqli_num_rows($query);
                    $data = mysqli_fetch_array($query);

                    if($count > 0 ){
                        if($data['password'] == md5($password)){
                            $_SESSION['admin'] = $email;
                            redirect("index.php");
                        }
                        else{
                            echo "<p class='text-red-500 text-lg font-semibold'>Invalid Credential</p>";
                        }
                    }
                    else{
                        echo "<p class='text-red-500 text-lg font-semibold'>Invalid Email or Username</p>";
                    }
                }
            ?>
        </div>
    </div>


</body>

</html>