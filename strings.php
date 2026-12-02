
<?php

// diberikan sebuah string array operasi
// terapkan operasi secara berurutan dan kembalikan hasil
// akhirnya
//
// u mengubah string menjadi huruf besar (uppercase)
// L mengubah string menjadi huruf kecil (lowercase)
// R membalikkan string reverse
// D menduplikasi setiap karakter : "abc" -> "aabbcc" (duplication)
//
// stringTransformation(str, operasi[])


function stringTransformation($s, $arr = []) {
    foreach ($arr as $m) {
        if (!in_array($m, ['U', 'L', 'R', 'D'])) {
            printf("Operasi tidak tersedia!\n");
            continue;
        }
        if ($m == 'U') {
            printf(strtoupper($s) ."\n");
        }
        if ($m == 'L') {
            printf(strtolower($s) ."\n");
        }
        if ($m == 'R') {
            printf(strrev($s) ."\n");
        }
    }
}

stringTransformation("tes", ['X', 'U', 'L', 'R', 'D']);
