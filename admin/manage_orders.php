<?php
include "../config.php";
redirectIfNotLogin();
?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Orders | Admin | ApnaGhar</title>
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

    <div class="flex-4 px-5 py-4 bg-slate-100 min-h-[88.8vh]">
      <div class="mt-5 bg-white px-3 py-5 rounded-md shadow-md">
        <h1 class="mb-4 text-amber-600 text-3xl font-semibold font-[sans]">Recents Orders</h1>
        <table class="w-full">
          <thead>
            <tr>
              <th class="text-left bg-slate-100 p-1 text-slate-600">Order Id</th>
              <th class="text-left bg-slate-100 p-1 text-slate-600">Customer</th>
              <th class="text-left bg-slate-100 p-1 text-slate-600">Total Amount</th>
              <th class="text-left bg-slate-100 p-1 text-slate-600">Delivery Status</th>
              <th class="text-left bg-slate-100 p-1 text-slate-600">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $callingOrders = mysqli_query($connect, "SELECT * FROM orders JOIN users WHERE orders.user_id = users.id ");
            while ($orders = mysqli_fetch_array($callingOrders)):
            ?>
              <tr>
                <td class="text-left px-1 py-2 text-slate-600 border-b border-slate-300"><?= $orders['order_id']; ?></td>
                <td class="text-left px-1 py-2 text-slate-600 border-b border-slate-300"><?= $orders['name']; ?></td>
                <td class="text-left px-1 py-2 text-slate-600 border-b border-slate-300"><?= $orders['order_amount']; ?></td>
                <td class="text-left px-1 py-2 text-slate-600 border-b border-slate-300"><?= $orders['order_status']; ?></td>
                <td class="text-left px-1 py-2 text-slate-600 border-b border-slate-300">
                  <a href="view_order_details.php?order_id=<?= $orders['order_id']; ?>" class="bg-slate-300 px-4 py-0.5">View</a>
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