<?php
include_once "validate_values.html";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $pointErr = $genderErr = $nameErr = "";
    $semester1 = $semester2 = null;
    $average = $gender = $year = $name = $rank = "";

    if (empty(trim($_POST["name"] ?? ""))) {
        $nameErr = "Vui lòng nhập tên của bạn";
    } else {
        $name = checking_input($_POST["name"]);
    }
    
    if (($_POST["sem1"] ?? "") === "" || ($_POST["sem2"] ?? "") === "") {
        $pointErr = "Vui lòng nhập điểm số";
    } else if (!is_numeric($_POST["sem1"]) || !is_numeric($_POST["sem2"])) {
        $pointErr = "Vui lòng nhập đúng định dạng";
    } else {
        $semester1 = (float)checking_input($_POST["sem1"]);
        $semester2 = (float)checking_input($_POST["sem2"]);

        if ($semester1 < 0 || $semester1 > 10 || $semester2 < 0 || $semester2 > 10) {
            $pointErr = "Giá trị của điểm cả hai học kỳ nằm trong 0 - 10. Vui lòng nhập lại điểm số";
        }
    }

    if (empty($_POST["gender"] ?? "")) {
        $genderErr = "Vui lòng chọn giới tính";
    } else {
        $gender = checking_input($_POST["gender"]);
    }

    $year = checking_input($_POST["year"] ?? "");

    if ($nameErr === "" && $pointErr === "" && $genderErr === "") {
        $average = ($semester1 + $semester2) / 2;

        switch (true) {
            case ($average >= 9):
                $rank = "Xuất sắc";
                break;
            case ($average >= 8):
                $rank = "Giỏi";
                break;
            case ($average >= 7):
                $rank = "Khá";
                break;
            case ($average >= 5):
                $rank = "Trung bình";
                break;
            default:
                $rank = "Yếu";
                break;
        }
        echo "<h1> Kết quả học tập </h1>";
        echo "<p> Họ và tên: $name </p>";
        echo "<p> Năm: $year </p>";
        echo "<p> Giới tính: $gender </p>";
        echo "<p> Điểm học kỳ 1: $semester1 </p>";
        echo "<p> Điểm học kỳ 2: $semester2 </p>";
        echo "<p> Điểm trung bình: $average </p>";
        echo "<p> Xếp loại: $rank </p>";
    } else {
        echo "<div style='color: red;'>";
        echo "<p>$nameErr</p>";
        echo "<p>$pointErr</p>";
        echo "<p>$genderErr</p>";
        echo "</div>";
    }
}

function checking_input($check)
{
    $check = trim($check);
    $check = stripcslashes($check);
    $check = htmlspecialchars($check);
    return $check;
}
