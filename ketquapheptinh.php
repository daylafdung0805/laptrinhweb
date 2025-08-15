<?php
// Lấy dữ liệu từ form
$pheptinh = $_POST['pheptinh'] ?? '';
$so1 = isset($_POST['so1']) ? (float)$_POST['so1'] : 0;
$so2 = isset($_POST['so2']) ? (float)$_POST['so2'] : 0;
$ketqua = '';

switch ($pheptinh) {
    case 'Cộng':
        $ketqua = $so1 + $so2;
        break;
    case 'Trừ':
        $ketqua = $so1 - $so2;
        break;
    case 'Nhân':
        $ketqua = $so1 * $so2;
        break;
    case 'Chia':
        if ($so2 != 0) {
            $ketqua = $so1 / $so2;
        } else {
            $ketqua = 'Không thể chia cho 0';
        }
        break;
    default:
        $ketqua = 'Phép tính không hợp lệ';
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Kết quả phép tính</title>
</head>
<body>
    <h2>Kết quả phép tính</h2>
    <p><b>Phép tính:</b> <?= htmlspecialchars($pheptinh) ?></p>
    <p><b>Số thứ nhất:</b> <?= $so1 ?></p>
    <p><b>Số thứ hai:</b> <?= $so2 ?></p>
    <p><b>Kết quả:</b> <?= $ketqua ?></p>

    <hr>
    <a href="index.php?bai=3"> Quay lại</a>

</body>
</html>
