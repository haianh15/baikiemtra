<?php
function veChuNhatRong($dong, $cot) {
    echo "<pre>"; 
    for ($i = 1; $i <= $dong; $i++) {
        for ($j = 1; $j <= $cot; $j++) {
            if ($i == 1 || $i == $dong || $j == 1 || $j == $cot) {
                echo "* ";
            } else {
                echo "  ";
            }
        }
        echo "\n"; 
    }
    echo "</pre>";
}

// Gọi hàm
veChuNhatRong(5, 7);
?>
