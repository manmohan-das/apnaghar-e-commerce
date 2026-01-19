 <div class="mt-1 flex bg-linear-to-b from-gray-100 to-gray-50 h-[530px] justify-center">
     <div class="w-full flex-col flex px-24 items-center mt-10">
         <span class="bg-gradient-to-r from-amber-400 to-amber-700 bg-clip-text text-transparent text-[150px]">ApnaGhar</span>
         <p class="text-amber-800 text-2xl font-[cursive] -mt-2 px-28 text-center">Where every piece of furniture feels like it was made just for you — crafted with care, and designed to bring warmth home.</p>

         <form method="get" action="search_result.php"  class="w-[500px] flex items-center justify-center mt-7">
             <input type="search" name="searchKeyword" id="" class=" border w-[500px] border-blue-500 py-2 rounded-l-full px-5 outline-none focus:border focus:border-blue-800">
             <input type="submit" value="Go" name="" class="bg-blue-500 px-3 py-2 text-white text-[17px] font-semibold rounded-r-full  border-blue-500 hover:cursor-pointer">
         </form>

         <form action="" method="post" class="flex flex-1 mr-2 justify-center text-sm">
             <?php
                // $inputType = "";
                // if ($orderData['order_status'] == "Delivered") {
                //     $inputType = "hidden";
                // } else {
                //     $inputType = "submit";
                // }
                ?>
             <!-- <input type=<?= $inputType; ?> value="Mark Delivered" name="change_status" class="bg-slate-200 px-2"> -->
         </form>
     </div>
     </td>
     <?php
        if (isset($_POST['change_status'])) {
            $query = mysqli_query($connect, "UPDATE orders SET order_status = 'Delivered' WHERE order_id = '$orderId' ");

            if ($query) {
                msg("Delivery status changed.");
                // redirect("view_order_details?order_id= '$orderId' ");
                echo "<script>window.location.href = window.location.href;</script>";
            } else {
                msg("failed to change delivery status");
            }
        }
        ?>
 </div>

 </div>

 <!-- From our hands to your ApnaGhar. Furniture that feels like home. Make Your Home Truly Yours -->