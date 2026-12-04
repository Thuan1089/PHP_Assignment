<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style-1.css">

    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.10.2/css/all.css">
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600&display=swap" rel="stylesheet">
    <div id="fb-root"></div>
    <script async defer crossorigin="anonymous"
        src="https://connect.facebook.net/vi_VN/sdk.js#xfbml=1&version=v7.0"></script>
    <script>
        $('.carousel').carousel({
            interval: 200

        })
    </script>
</head>

<body>
    <div class="container-fluid mt-5 mb-5">
        <div class="container product">
            <div class="h3 mb-5">Sản phẩm bán chạy</div>
            <div class="row" id="banchay">
                <?php
                $product = [
                    [
                        "id" => "SP1",
                        "name" => "Áo dài thêu họa tiết vtc ",
                        "img" => "../img/s11.jpg",
                        "price" => 122000,
                    ],
                    [
                        "id" => "SP2",
                        "name" => "Áo dài truyền thống",
                        "img" => "../img/s12.jpg",
                        "price" => 400000,
                    ],
                    [
                        "id" => "SP3",
                        "name" => "Áo dài",
                        "img" => "../img/s13.jpg",
                        "price" => 350000,
                    ],
                    [
                        "id" => "SP4",
                        "name" => "Áo dài hiện đại",
                        "img" => "../img/s14.jpg",
                        "price" => 564000,
                    ],
                    [
                        "id" => "SP5",
                        "name" => "Váy baggy",
                        "img" => "../img/s21.jpg",
                        "price" => 654000,
                    ],
                    [
                        "id" => "SP6",
                        "name" => "Váy chấm bi trắng",
                        "img" => "../img/s22.jpg",
                        "price" => 123000,
                    ],
                    [
                        "id" => "SP7",
                        "name" => "Váy xanh",
                        "img" => "../img/s23.jpg",
                        "price" => 345000,
                    ],
                    [
                        "id" => "SP8",
                        "name" => "Váy màu cam",
                        "img" => "../img/s24.jpg",
                        "price" => 258000,
                    ],
                ];

                foreach ($product as $item) {
                    echo "<div class='product'>";
                    echo "<img src='" . $item['img'] . "' alt='" . $item['name'] . "'>";
                    echo "<h3>" . $item['name'] . "</h3>";
                    echo "<p>Giá: " . number_format($item['price'], 0, ',', '.') . " VND</p>";
                    echo "</div>";
                }
                ?>
            </div>
        </div>

    </div>
</body>

</html>