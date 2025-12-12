<?php

/* -----------------------------------------------------------
   I. TWORZENIE TABLICY STARTOWEJ
----------------------------------------------------------- */

$dane_bazowe = [7, 3, 1, 6, 9, 5, 4, 10, 2, 2];


/* -----------------------------------------------------------
   II. FUNKCJE PODSTAWOWE
----------------------------------------------------------- */

// Zadanie 2.1 – odczyt komórki
function odczytaj_komorke($tablica, $numer_komorki) {
    return $tablica[$numer_komorki];
}

// Odczyt 5. komórki (indeks 4)
echo "Zawartość 5. komórki: " . odczytaj_komorke($dane_bazowe, 4) . "<br>";


// Zadanie 2.2 – zmiana wartości komórki
function zmien_komorke($tablica, $numer_komorki, $nowa_wartosc) {
    $tablica[$numer_komorki] = $nowa_wartosc;
    return $tablica;
}

// Zmiana 7. komórki (indeks 6) na wartość 12
$dane_bazowe = zmien_komorke($dane_bazowe, 6, 12);



/* -----------------------------------------------------------
   III. CZĘŚĆ ŚREDNIOZAAWANSOWANA
----------------------------------------------------------- */

// Zadanie 3.1 – kopiowanie tablicy
function skopiuj_tablice($zrodlo) {
    $kopia = [];
    foreach ($zrodlo as $element) {
        $kopia[] = $element;
    }
    return $kopia;
}

$tablica_kopia = skopiuj_tablice($dane_bazowe);


// Zadanie 3.2 – sumowanie indeksów
function sumuj_indeksy($tablica_a, $tablica_b) {
    $wynik = [];
    for ($i = 0; $i < count($tablica_a); $i++) {
        $wynik[$i] = $tablica_a[$i] + $tablica_b[$i];
    }
    return $wynik;
}

$tablica_sum = sumuj_indeksy($dane_bazowe, $tablica_kopia);


// Zadanie 3.3 – odwracanie kolejności
function odwroc_kolejnosc_i_przepisz($zrodlo) {
    $wynik = [];
    for ($i = count($zrodlo) - 1; $i >= 0; $i--) {
        $wynik[] = $zrodlo[$i];
    }
    return $wynik;
}

$tablica_kopia = odwroc_kolejnosc_i_przepisz($dane_bazowe);



/* -----------------------------------------------------------
   IV. CZĘŚĆ ROZSZERZONA – ANALIZA
----------------------------------------------------------- */

// Zadanie 4.1 – średnia wartość
function oblicz_srednia($tablica) {
    return array_sum($tablica) / count($tablica);
}

echo "Średnia wartości w dane_bazowe: " . oblicz_srednia($dane_bazowe) . "<br>";


// Zadanie 4.2 – maksimum
function znajdz_maksimum($tablica) {
    return max($tablica);
}

echo "Największa wartość w tablica_sum: " . znajdz_maksimum($tablica_sum) . "<br>";



/* -----------------------------------------------------------
   KOD Z WYKŁADU – wersja uproszczona
----------------------------------------------------------- */

echo "<hr><h3>Kod z wykładu:</h3>";

// Krok 1
$tab1 = [7, 3, 1, 6, 9, 5, 4, 10, 2, 2];
echo "5. komórka tab1: " . $tab1[4] . "<br>";

// Krok 2
$tab1[6] = 12;

// Krok 3
$tab2 = [];
foreach ($tab1 as $el) {
    $tab2[] = $el;
}

// Krok 4
$tab3 = [];
for ($i = 0; $i < count($tab1); $i++) {
    $tab3[$i] = $tab1[$i] + $tab2[$i];
}

// Krok 5
$tab2 = array_reverse($tab1);


// WYŚWIETLENIE WYNIKÓW (opcjonalnie)
echo "tab1: "; print_r($tab1); echo "<br>";
echo "tab2: "; print_r($tab2); echo "<br>";
echo "tab3: "; print_r($tab3); echo "<br>";

?>
