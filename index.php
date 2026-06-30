<?php
require "config/response.php";

send_json([
    "success" => true,
    "message" => "UMKM Marketplace API Running 🚀",
    "endpoints" => [
        "POST /auth/register.php",
        "POST /auth/login.php",
        "POST /auth/logout.php",
        "POST /auth/update_profile.php",
        "GET  /product/get_products.php?q=&category_id=",
        "GET  /product/get_product.php?id=",
        "GET  /product/get_categories.php",
        "GET  /cart/get_cart.php?user_id=",
        "POST /cart/add_cart.php",
        "POST /cart/update_cart.php",
        "POST /cart/remove_cart.php",
        "POST /checkout/checkout.php",
        "GET  /checkout/get_orders.php?user_id=",
        "POST /upload/upload_photo.php (multipart/form-data)"
    ]
]);
