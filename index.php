<?php

$samochody = [
    [
        'marka' => 'BMW',
        'model' => '320d',
        'rok_produkcji' => 2018,
        'cena' => 85000,
        'przebieg' => 120000,
        'paliwo' => 'diesel',
        'moc' => 190,
    ],
    [
        'marka' => 'Audi',
        'model' => 'A4',
        'rok_produkcji' => 2020,
        'cena' => 110000,
        'przebieg' => 80000,
        'paliwo' => 'benzyna',
        'moc' => 150,
    ],
    [
        'marka' => 'Toyota',
        'model' => 'Corolla',
        'rok_produkcji' => 2022,
        'cena' => 98000,
        'przebieg' => 42000,
        'paliwo' => 'hybryda',
        'moc' => 140,
    ],
    [
        'marka' => 'Volkswagen',
        'model' => 'Golf',
        'rok_produkcji' => 2015,
        'cena' => 44000,
        'przebieg' => 185000,
        'paliwo' => 'benzyna',
        'moc' => 125,
    ],
    [
        'marka' => 'Skoda',
        'model' => 'Octavia',
        'rok_produkcji' => 2019,
        'cena' => 69000,
        'przebieg' => 134000,
        'paliwo' => 'diesel',
        'moc' => 150,
    ],
    [
        'marka' => 'Mercedes-Benz',
        'model' => 'C200',
        'rok_produkcji' => 2023,
        'cena' => 165000,
        'przebieg' => 28000,
        'paliwo' => 'benzyna',
        'moc' => 204,
    ],
    [
        'marka' => 'Ford',
        'model' => 'Focus',
        'rok_produkcji' => 2008,
        'cena' => 14500,
        'przebieg' => 245000,
        'paliwo' => 'benzyna',
        'moc' => 100,
    ],
    [
        'marka' => 'Mazda',
        'model' => 'MX-5',
        'rok_produkcji' => 2005,
        'cena' => 32000,
        'przebieg' => 162000,
        'paliwo' => 'benzyna',
        'moc' => 160,
    ],
    [
        'marka' => 'Hyundai',
        'model' => 'i30',
        'rok_produkcji' => 2021,
        'cena' => 76000,
        'przebieg' => 54000,
        'paliwo' => 'benzyna',
        'moc' => 120,
    ],
    [
        'marka' => 'Volvo',
        'model' => 'XC60',
        'rok_produkcji' => 2017,
        'cena' => 118000,
        'przebieg' => 95000,
        'paliwo' => 'diesel',
        'moc' => 190,
    ],
];

usort($samochody, function ($a, $b) {
    return $a['cena'] <=> $b['cena'];
});

function obliczWiek($rokProdukcji)
{
    $aktualnyRok = (int) date('Y');
    return max(0, $aktualnyRok - (int) $rokProdukcji);
}

function okreslKategorieWieku($wiek)
{
    if ($wiek <= 3) {
        return 'samochód prawie nowy';
    } elseif ($wiek <= 7) {
        return 'samochód kilkuletni';
    } elseif ($wiek <= 15) {
        return 'samochód używany';
    } else {
        return 'samochód zabytkowy lub starszy';
    }
}

function najdrozszySamochod($samochody)
{
    if (empty($samochody)) {
        return null;
    }

    $najdrozszy = $samochody[0];
    foreach ($samochody as $auto) {
        if ($auto['cena'] > $najdrozszy['cena']) {
            $najdrozszy = $auto;
        }
    }
    return $najdrozszy;
}

function najtanszySamochod($samochody)
{
    if (empty($samochody)) {
        return null;
    }

    $najtanszy = $samochody[0];
    foreach ($samochody as $auto) {
        if ($auto['cena'] < $najtanszy['cena']) {
            $najtanszy = $auto;
        }
    }
    return $najtanszy;
}

function obliczSredniaCene($samochody)
{
    if (empty($samochody)) {
        return 0;
    }

    $suma = 0;
    foreach ($samochody as $auto) {
        $suma += $auto['cena'];
    }
    return round($suma / count($samochody));
}

function wyszukajSamochody($samochody, $maksymalnaCena)
{
    echo "================================\n";
    echo "   WYSZUKIWANIE (DO " . $maksymalnaCena . " ZŁ)\n";
    echo "================================\n";

    $znalezione = false;
    foreach ($samochody as $auto) {
        if ($auto['cena'] <= $maksymalnaCena) {
            $znalezione = true;
            echo $auto['marka'] . " " . $auto['model'] . " - " . $auto['cena'] . " zł (" . $auto['rok_produkcji'] . ")\n";
        }
    }

    if (!$znalezione) {
        echo "Nie znaleziono żadnego samochodu spełniającego kryteria.\n";
    }
    echo "\n";
}

echo "================================\n";
echo "       KOMIS SAMOCHODOWY\n";
echo "================================\n\n";

$pierwszy = true;
foreach ($samochody as $auto) {
    if (!$pierwszy) {
        echo "--------------------------------\n\n";
    }
    $pierwszy = false;

    $wiek = obliczWiek($auto['rok_produkcji']);
    $kategoria = okreslKategorieWieku($wiek);

    echo $auto['marka'] . " " . $auto['model'] . "\n";
    echo "Rok produkcji: " . $auto['rok_produkcji'] . "\n";
    echo "Cena: " . $auto['cena'] . " zł\n";
    echo "Przebieg: " . $auto['przebieg'] . " km\n";
    echo "Paliwo: " . $auto['paliwo'] . "\n";
    echo "Moc: " . $auto['moc'] . " KM\n";
    echo "Wiek: " . $wiek . " lat\n";
    echo "Kategoria: " . $kategoria . "\n\n";
}

wyszukajSamochody($samochody, 80000);

$liczbaSamochodow = count($samochody);
$sredniaCena = obliczSredniaCene($samochody);
$najdrozszy = najdrozszySamochod($samochody);
$najtanszy = najtanszySamochod($samochody);

$liczbaDiesli = 0;
$liczbaPo2020 = 0;
$ponizej100k = 0;

foreach ($samochody as $auto) {
    if (strtolower($auto['paliwo']) === 'diesel') {
        $liczbaDiesli++;
    }
    if ($auto['rok_produkcji'] > 2020) {
        $liczbaPo2020++;
    }
    if ($auto['przebieg'] < 100000) {
        $ponizej100k++;
    }
}

$nazwaNajdrozszego = $najdrozszy ? $najdrozszy['marka'] . " " . $najdrozszy['model'] : "brak";
$nazwaNajtanszego = $najtanszy ? $najtanszy['marka'] . " " . $najtanszy['model'] : "brak";

echo "================================\n";
echo "          STATYSTYKI\n";
echo "================================\n";
echo "Liczba samochodów: " . $liczbaSamochodow . "\n";
echo "Średnia cena: " . $sredniaCena . " zł\n";
echo "Najdroższy: " . $nazwaNajdrozszego . "\n";
echo "Najtańszy: " . $nazwaNajtanszego . "\n";
echo "Samochody diesel: " . $liczbaDiesli . "\n";
echo "Samochody po 2020 roku: " . $liczbaPo2020 . "\n";
echo "Przebieg poniżej 100000 km: " . $ponizej100k . "\n";
echo "================================\n";
