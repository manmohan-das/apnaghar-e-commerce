
<?php include "../config.php"; 
redirectIfNotLogin();
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | ApnaGhar</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body>

    <div class="shadow flex">
        <?php include "header.php"; ?>
    </div>

    <div class="flex pt-4 bg-slate-100 ">
        <div class="flex-1 px-5 bg-white -mt-3 h-auto" >
            <?php include "sidebar.php"; ?>
        </div>

        <div class="flex-4 px-5 pt-4 bg-slate-100 min-h-[88.8vh]">
            <h1 class="text-indigo-700 text-3xl font-bold mb-6">Welcome Admin</h1>

            <!-- Card -->
            <!-- <h1 class=" text-amber-600 text-3xl font-semibold font-[sans]">This Month</h1>
            <hr class="w-[150px] mb-2 text-amber-600 h-2"> -->
            <div class="grid grid-cols-4 gap-5">
                <div class="flex flex-col bg-gradient-to-r from-orange-400 to-orange-600 text-white h-28 justify-center px-7 rounded-lg">
                    <h1 class="text-3xl font-bold"><?= countData("orders where order_status != 'Delivered' "); ?></h1>
                    <h1>New orders</h1>
                </div>
                <div class="flex flex-col bg-gradient-to-r from-blue-400 to-blue-600 text-white h-28 justify-center px-7 rounded-lg">
                    <h1 class="text-3xl font-bold"><?= countData("users"); ?></h1>
                    <h1>Total Customers</h1>
                </div>
                <div class="flex flex-col bg-gradient-to-r from-green-400 to-green-600 text-white h-28 justify-center px-7 rounded-lg">
                    <h1 class="text-3xl font-bold"><?= countData("products"); ?></h1>
                    <h1>Total Products</h1>
                </div>
                <div class="flex flex-col bg-gradient-to-r from-yellow-400 to-yellow-600 text-white h-28 justify-center px-7 rounded-lg">
                    <h1 class="text-3xl font-bold">
                        <?php $query = mysqli_query($connect, "select order_amount from orders WHERE order_status = 'Delivered' ");
                        $revenueData = 0;
                        while($data = mysqli_fetch_assoc($query)){
                            $revenueData += $data['order_amount'];
                        }
                        echo number_format($revenueData, 2); ?>
                    </h1>
                    <h1>Revenue</h1>
                </div>
            </div>
        </div>


    </div>

</body>

</html>