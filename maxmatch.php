<?php

// memecah kalimat yang ditulis tanpa spasi menjadi kata-kata dengan algoritma maxmatch
//
// 1. kalimat bahasa indonesia tanpa spasi sulit dipisah batas katanya
// 2. gunakan max match pilih kata terpanjang dari kamus yang cocok di awal kalimat ulangi untuk sisanya
//

$teks = "merekabermainbola";

function split(string $s) {
$valid_words = ['aku','kamu','dia','kami','kita','mereka','anak','orang','guru','murid','ibu','ayah','makan','minum','tidur','belajar','bermain','bekerja','membaca','menulis','sekolah','rumah','kantor','pasar','taman','bola','buku','meja','kursi','mobil','motor','pagi','siang','sore','malam','pergi','datang','pulang'];
    foreach ($valid_words as $w) {
        if (str_contains($s, $w)) {
        }
    }
}

split($teks);
