<?php

include "dbconnection.php";

function msg($message)
{
    echo "<script>alert('$message')</script>";
}


function redirect($page)
{
    echo "<script>window.open('$page','_self')</script>";
}


function countData($table)
{
    global $connect;
    $count = mysqli_num_rows(mysqli_query($connect, "SELECT * FROM $table"));
    return $count;
};


function addToOrder($product_id, $userId,$redirectPage="index.php")
{
    global $connect;
    $getproduct = mysqli_query($connect, "SELECT * FROM products WHERE id = '$product_id' ");
    $product = mysqli_fetch_array($getproduct);

    if ($product) {
        $checkOrder = mysqli_query($connect, "SELECT * FROM cart WHERE product_id = '$product_id' AND user_id = '$userId' ");
        $count = mysqli_num_rows($checkOrder);
        if ($count > 0) {
            $updateQty = mysqli_query($connect, "UPDATE cart SET qty = qty + 1 WHERE product_id = '$product_id' AND user_id = '$userId' ");
        } else {
            $insertOrder = mysqli_query($connect, " INSERT INTO cart (product_id,user_id) VALUE ('$product_id','$userId') ");
        }
        redirect($redirectPage);
    } else {
        msg("Dish not found");
    }
}

session_start();
function redirectIfNotLogin($session = "admin", $redirectPage = "login.php")
{
    if (!isset($_SESSION[$session])) {
        redirect($redirectPage);
    }
}


function increase_qty($increase)
{
    global $connect;
    $get_increase = mysqli_query($connect, "SELECT * FROM cart WHERE product_id = '$increase' ");
    $increase_item = mysqli_fetch_array($get_increase);

    if ($increase_item) {
        mysqli_query($connect, "UPDATE cart SET qty = qty+1 WHERE product_id = '$increase' ");
    }
    redirect("cart.php");
}


function decrease_qty($descrease)
{
    global $connect;
    $get_descrease = mysqli_query($connect, "SELECT * FROM cart WHERE product_id = '$descrease' ");
    $descrease_item = mysqli_fetch_array($get_descrease);

    if ($descrease_item['qty'] > 1) {
        mysqli_query($connect, "UPDATE cart SET qty = qty-1 WHERE product_id = '$descrease' ");
    } else {
        mysqli_query($connect, "DELETE FROM cart WHERE product_id = '$descrease' ");
    }
    redirect("cart.php");
}


function removeProductFromCart($cartId)
{
    global $connect;
    mysqli_query($connect, "DELETE FROM cart WHERE cart_id = '$cartId' ");
    redirect("cart.php");
}


function addToWishlist($id,$userId,$refreshPage)
{
    global $connect;
    mysqli_query($connect, "INSERT INTO wishlist (product_id,user_id) VALUE ('$id','$userId') ");
    redirect($refreshPage);
}


function saveForLater($id,$userId,$refreshPage)
{
    global $connect;
    mysqli_query($connect, "INSERT INTO wishlist (product_id,user_id) VALUE ('$id','$userId') ");
    mysqli_query($connect, "DELETE FROM cart WHERE product_id = '$id' ");
    redirect($refreshPage);
}


function addToCart($id,$userId)
{
    global $connect;
    mysqli_query($connect, "INSERT INTO cart (product_id,user_id,qty) VALUE ('$id','$userId','1') ");
    // mysqli_query($connect, "DELETE FROM wishlist WHERE product_id = '$id' ");
    redirect("wishlist.php");
}


function removeProductFromWishlist($productId)
{
    global $connect;
    mysqli_query($connect, "DELETE FROM wishlist WHERE product_id = '$productId' ");
    redirect("wishlist.php");
}
