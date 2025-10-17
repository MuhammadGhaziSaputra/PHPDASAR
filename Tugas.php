<?php
$deret1 = [4, 6, 9, 13, 18];
for ($i = 1; $i < count($deret1); $i++) {
    $selisih[] = $deret1[$i] - $deret1[$i - 1];
}
$deret1[] = end($deret1) + 6;
$deret1[] = end($deret1) + 7;
$deret2 = [2, 2, 3, 3, 4];
$deret2[] = 4;
$deret2[] = 5;
$deret3 = [];
for ($i = 0; $i < 7; $i++) {
    if ($i % 2 == 0) { 
        $deret3[] = ($i / 2) + 1;
    } else { 
        $deret3[] = 9 + ($i - 1) / 2;
    }
}

echo implode(" ", $deret1) . "<br>";
echo implode(" ", $deret2) . "<br>";
echo implode(" ", $deret3);
?>

