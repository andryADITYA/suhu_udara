<!DOCTYPE html>
<html>

<head>
    <title>Analisis Suhu Udara</title>
</head>

<body>
    <h2>Analisis Suhu Udara</h2>

    <?php
    $suhuUdara = [29, 35, 38, 31, 34, 36, 39, 33, 34, 40, 35, 32, 37, 34, 31, 36, 33, 39, 30, 33, 41];

    $rataRata = array_sum($suhuUdara) / count($suhuUdara);

    sort($suhuUdara);
    $suhuRendah = array_slice(array_unique($suhuUdara), 0, 5);

    rsort($suhuUdara);
    $suhuTinggi = array_slice(array_unique($suhuUdara), 0, 5);
    sort($suhuTinggi);

    echo "Rata-rata suhu adalah " . round($rataRata, 1) . "<br>";
    echo "5 suhu paling rendah adalah " . implode(", ", $suhuRendah) . "<br>";
    echo "5 suhu paling tinggi adalah " . implode(", ", $suhuTinggi);
    ?>
</body>

</html>