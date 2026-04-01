<?php

echo "=== SATU KONDISI POSITIF ===\n";
$alarm = "bunyi";

if ($alarm == "bunyi") {
    echo "Aku akan terbangun.\n\n";
}

echo "=== SATU KONDISI NEGATIF ===\n";
$ngantuk = false;

if (!$ngantuk) {
    echo "Aku tidak akan tidur siang.\n\n";
}

echo "=== DUA KONDISI ===\n";
$alarm = "bunyi";

if ($alarm == "bunyi") {
    echo "Aku akan mematikannya dan bangun.\n\n";
} else {
    echo "Aku akan terus tidur.\n\n";
}

echo "=== LEBIH DARI 2 KONDISI (6 kondisi) ===\n";
$alarm = "bunyi";
$waktu = 5;

if ($alarm == "bunyi" && $waktu == 4) {
    echo "Matikan alarm dan tidur kembali.\n\n";
} elseif ($alarm == "bunyi" && $waktu == 5) {
    echo "Bangun dan sholat subuh.\n\n";
} elseif ($alarm == "bunyi" && $waktu == 6) {
    echo "Mandi dan siap sekolah.\n\n";
} elseif ($alarm != "bunyi" && $waktu == "sudah bangun") {
    echo "Cek jam dulu.\n\n";
} elseif ($alarm != "bunyi" && $waktu == "mengantuk") {
    echo "Tidur kembali.\n\n";
} else {
    echo "Cek HP dulu.\n\n";
}

echo "=== BERSARANG (NESTED) ===\n";
$jenis = "sekolah";
$tidur = "belum cukup";

if ($jenis == "sekolah") {

    if ($tidur == "belum cukup") {
        echo "Paksain bangun sambil cuci muka.\n\n";
    } elseif ($tidur == "cukup") {
        echo "Langsung bangun dan bersiap.\n\n";
    } else {
        echo "Kondisi tidur tidak dikenali.\n\n";
    }

} elseif ($jenis == "siang") {

    if ($tidur == "mengantuk") {
        echo "Setel alarm 10 menit lagi.\n\n";
    } elseif ($tidur == "tidak mengantuk") {
        echo "Langsung bangun.\n\n";
    } else {
        echo "Kondisi tidur tidak dikenali.\n\n";
    }

} else {
    echo "Jenis alarm tidak dikenali.\n\n";
}

echo "=== SYARAT DAN (AND) ===\n";
$alarm = "bunyi";
$baterai = "ada";

if ($alarm == "bunyi" && $baterai == "ada") {
    echo "Matikan alarm lalu bangun.\n\n";
} elseif ($alarm != "bunyi" && $baterai == "habis") {
    echo "Kemungkinan kesiangan, HP mati.\n\n";
} elseif ($alarm != "bunyi" && $baterai == "ada") {
    echo "Cek apakah alarm sudah diset.\n\n";
} else {
    echo "Kondisi disesuaikan situasi.\n\n";
}

echo "=== SYARAT ATAU (OR) ===\n";
$alarm = "tidak bunyi";
$suara = "sepi";

if ($alarm == "bunyi" || $suara == "berisik") {
    echo "Aku akan terbangun.\n\n";
} elseif ($alarm != "bunyi" || $suara == "sepi") {
    echo "Aku akan terus tidur dengan nyaman.\n\n";
} else {
    echo "Kondisi tidur disesuaikan.\n\n";
}

?>