<?php
// Hàm tìm giá trị lớn nhất
function findMax($arr) {
    return max($arr);
}

// Hàm tìm giá trị nhỏ nhất
function findMin($arr) {
    return min($arr);
}

// Hàm tính tổng các phần tử
function sumArray($arr) {
    return array_sum($arr);
}

// Hàm kiểm tra phần tử có trong mảng
function checkExists($arr, $num) {
    return in_array($num, $arr);
}

// Hàm sắp xếp mảng tăng dần
function sortArrayAsc($arr) {
    sort($arr);
    return $arr;
}
?>
