<div class="bg-white shadow-md text-amber-600 px-16 flex justify-between items-center h-17">
    <div class="flex flex-col">
        <div class="flex items-center">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 4l9 6.5M4.5 10.5V19a1.5 1.5 0 001.5 1.5H9v-5.25a1.5 1.5 0 011.5-1.5h3A1.5 1.5 0 0115 15.75V20.5h3a1.5 1.5 0 001.5-1.5v-8.75" />
            </svg>
            <a href="index.php" class="text-3xl font-bold">ApnaGhar</a>
        </div>
        <p class="text-xs text-amber-600 font-[cursive] italic">From our hands to your ApnaGhar</p>
    </div>
    <div class="flex gap-5 text-md font-semibold items-center justify-center">
        <div class="flex flex-col gap-none items-center">
            <div class="flex items-center">
                <button id="dropdownHoverButton" data-dropdown-toggle="dropdownHover" data-dropdown-trigger="hover" class=" border-b-2 border-b-transparent hover:border-b-2 hover:border-b-amber-800 text-amber-600 font-medium text-sm text-center inline-flex items-center" type="button">Hi <?= explode(" ", $user['name'])[0] ?>
                    <svg class="w-2.5 h-2.5 ms-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 4 4 4-4" />
                    </svg>
                </button>
            </div>

            <!-- Dropdown menu -->
            <div id="dropdownHover" class="z-10 hidden bg-white divide-y divide-gray-100 rounded-lg shadow-sm w-44 dark:bg-gray-700">
                <ul class="py-2 text-sm text-gray-700 dark:text-gray-200" aria-labelledby="dropdownHoverButton">
                    <li>
                        <a href="" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">Profile</a>
                    </li>
                    <li>
                        <a href="wishlist.php" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">Wishlist</a>
                    </li>
                    <li>
                        <a href="cart.php" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">Cart</a>
                    </li>
                    <li>
                        <a href="my_orders.php" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">My Orders</a>
                    </li>
                    <li>
                        <a href="logout.php" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>