<?php
include('connect.php');
$stmt = $conn->prepare("SELECT * FROM products WHERE product_category='clothes' LIMIT 4");
$stmt->execute();
$clothes_products = $stmt->get_result();

if ($clothes_products->num_rows > 0) {
    // Rows are returned, display the featured products
    
}
else {
    // No rows are returned, handle the case where there are no featured products
    echo "No featured products found.";

}
?>