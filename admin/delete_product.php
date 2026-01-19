<?php


    include "../config.php";
    redirectIfNotLogin();

    $id = $_GET['id'];
    echo $id;
    $query = mysqli_query($connect, "DELETE FROM products WHERE id = '$id' ");

    if ($query) {
        msg("deleted");
        redirect("manage_products.php");
    } else {
        msg("failed to delete");
    }
?>