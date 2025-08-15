<?php
$bai = isset($_GET['bai']) ? (int)$_GET['bai'] : 1;
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Bài Tập PHP</title>
</head>
<body>

<?php
if ($bai == 1) {
    echo "<h2>Bài 1</h2>";
    echo "<b>Hello</b>, World!";
}

elseif ($bai == 2) {
    echo "<h2>Bài 2</h2>";
    $total_books = 100;
    $books_per_page = 10;
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $start = ($page - 1) * $books_per_page + 1;
    $end = min($start + $books_per_page - 1, $total_books);

    echo "<table border='1' cellpadding='5' cellspacing='0' style='margin:auto;'>";
    echo "<tr><th>STT</th><th>Tên sách</th><th>Nội dung sách</th></tr>";
    for ($i = $start; $i <= $end; $i++) {
        echo "<tr><td>$i</td><td>Tensach$i</td><td>Noidung$i</td></tr>";
    }
    echo "</table>";

    $total_pages = ceil($total_books / $books_per_page);
    echo "<br>Trang: ";
    for ($i = 1; $i <= $total_pages; $i++) {
        echo "<a href='?bai=2&page=$i'>$i</a> ";
    }
}

elseif ($bai == 3) {
    ?>
    <h2 style="text-align:center;">PHÉP TÍNH TRÊN HAI SỐ</h2>
    <form action="ketquapheptinh.php" method="post" style="width:300px;margin:auto;">
        <p>
            <label>Chọn phép tính:</label><br>
            <input type="radio" name="pheptinh" value="Cộng" checked> Cộng
            <input type="radio" name="pheptinh" value="Trừ"> Trừ
            <input type="radio" name="pheptinh" value="Nhân"> Nhân
            <input type="radio" name="pheptinh" value="Chia"> Chia
        </p>
        <p>
            <label>Số thứ nhất:</label><br>
            <input type="number" name="so1" required>
        </p>
        <p>
            <label>Số thứ hai:</label><br>
            <input type="number" name="so2" required>
        </p>
        <p>
            <input type="submit" value="Tính">
        </p>
    </form>
    <?php
}

elseif ($bai == 4) {
    require 'array_functions.php';
    $result = "";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $numbers = array_map('intval', explode(",", $_POST['numbers']));
        $checkNum = intval($_POST['check_num']);

        $max = findMax($numbers);
        $min = findMin($numbers);
        $sum = sumArray($numbers);
        $sorted = sortArrayAsc($numbers);
        $exists = checkExists($numbers, $checkNum);

        ob_start();
        echo "<p><b>Mảng ban đầu:</b> " . implode(", ", $numbers) . "</p>";
        echo "<p><b>Giá trị lớn nhất trong mảng:</b> $max</p>";
        echo "<p><b>Giá trị nhỏ nhất trong mảng:</b> $min</p>";
        echo "<p><b>Tổng các phần tử trong mảng:</b> $sum</p>";
        echo "<p><b>Mảng sau khi sắp xếp:</b> " . implode(", ", $sorted) . "</p>";
        echo "<p>" . ($exists ? "$checkNum có trong mảng" : "$checkNum không có trong mảng") . "</p>";
        $result = ob_get_clean();
    }

    echo '<h2>Array Functions</h2>
    <form method="POST" action="?bai=4">
        <label>Nhập các số cách nhau bởi dấu phẩy:</label><br>
        <input type="text" name="numbers" placeholder="Ví dụ: 5,2,9,1,7,3" required><br><br>
        
        <label>Nhập số cần kiểm tra:</label><br>
        <input type="number" name="check_num" required><br><br>

        <button type="submit">Xử lý</button>
    </form>';

    if ($result) {
        echo '<div class="result-box">' . $result . '</div>';
    }
}
?>

<hr>
<a href='?bai=1'>Bài 1</a> | 
<a href='?bai=2'>Bài 2</a> | 
<a href='?bai=3'>Bài 3</a> | 
<a href='?bai=4'>Bài 4</a>

</body>
</html>
