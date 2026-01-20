<?php
$c = $f = $k = $r = 0;

function celcius($nilai) {
    global $c, $f, $k, $r;
    $c = $nilai;
    $f = ($c * 9/5) + 32;
    $k = $c + 273.15;
    $r = $c * 4/5;
}

function fahrenheit($nilai) {
    global $c, $f, $k, $r;
    $f = $nilai;
    $c = ($f - 32) * 5/9;
    $k = $c + 273.15;
    $r = $c * 4/5;
}

function kelvin($nilai) {
    global $c, $f, $k, $r;
    $k = $nilai;
    $c = $k - 273.15;
    $f = ($c * 9/5) + 32;
    $r = $c * 4/5;
}

function reamur($nilai) {
    global $c, $f, $k, $r;
    $r = $nilai;
    $c = $r * 5/4;
    $f = ($c * 9/5) + 32;
    $k = $c + 273.15;
}

if (isset($_GET['submit_c']) && $_GET['c'] !== "") {
    celcius($_GET['c']);
}

if (isset($_GET['submit_f']) && $_GET['f'] !== "") {
    fahrenheit($_GET['f']);
}

if (isset($_GET['submit_k']) && $_GET['k'] !== "") {
    kelvin($_GET['k']);
}

if (isset($_GET['submit_r']) && $_GET['r'] !== "") {
    reamur($_GET['r']);
}
?>
