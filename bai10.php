<?php
function tinhTrungBinh($arr) {
    if (count($arr) == 0) return 0; // tránh chia cho 0
    $tong = array_sum($arr);
    $tb = $tong / count($arr);
    return $tb;
}

// Gọi hàm
$mang = [2, 4, 6, 8, 10];
echo "Mảng: " . implode(", ", $mang) . "<br>";
echo "Trung bình cộng = " . tinhTrungBinh($mang);
?>
