<?php
    // Chỉ 1 người dùng cho 1 phiên đăng nhập 
    if(session_status() === PHP_SESSION_NONE){
        session_start();
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nhập dữ liệu</title>
</head>
<body>
    <h1>Thêm sản phẩm mới</h1>

    <form action="processing.php" method="post">
        <label for="productName">Tên sản phẩm: </label>
        <input type="text" name="pdctName" id="pdctName" required>

        <label for="productPrice">Giá sản phẩm: </label>
        <input type="number" name="pdctPrice" id="pdctPrice" required>

        <button type="submit">Thêm sản phẩm</button>
    </form>

    <div class="productList">
        <ul>
            <?php
                if(isset($_SESSION["products"])){
                    foreach($_SESSION["products"] as $product){
                        echo "<li>{$product['name']} - {$product['price']} VNĐ</li>";
                    }
                } else {
                    echo "<li>Chưa có sản phẩm nào</li>";
                }
            ?>
        </ul>
    </div>
</body>
</html>