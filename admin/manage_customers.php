<?php 
    include "../config.php";
    redirectIfNotLogin();
?>


<!DOCTYPE html>
<html lang="en" >

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Customers | Admin | ApnaGhar</title>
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

    <div class="flex-4 px-5 pt-4 bg-slate-100 min-h-[88.8vh]">
      <div class="mt-5 bg-white px-3 py-5 rounded-md shadow-md">
        <h1 class="mb-4 text-amber-600 text-3xl font-semibold font-[sans]">Customers</h1>
        <table class="w-full">
          <thead>
            <tr>
              <th class="text-left bg-slate-100 p-1 text-slate-600">Customer Id</th>
              <th class="text-left bg-slate-100 p-1 text-slate-600">Customer Name</th>
              <th class="text-left bg-slate-100 p-1 text-slate-600">City(State)</th>
              <th class="text-left bg-slate-100 p-1 text-slate-600">Orders</th>
            </tr>
          </thead>
          <tbody>
            <?php
              $callingUsers = mysqli_query($connect, "SELECT * FROM users");
              while($users = mysqli_fetch_array($callingUsers)):
                $id = $users['id'];
            ?>
            <tr>
              <td class="text-left px-1 py-2 text-slate-600 border-b border-slate-300"><?= $users['id']; ?></td>
              <td class="text-left px-1 py-2 text-slate-600 border-b border-slate-300"><?= $users['name']; ?></td>
              <td class="text-left px-1 py-2 text-slate-600 border-b border-slate-300"><?= $users['city']; ?>(<?= $users['state']; ?>)</td>
              <td class="text-left px-1 py-2 text-slate-600 border-b border-slate-300"><?= countData("orders WHERE user_id = '$id' "); ?></td>
            </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

</body>

</html>