<?php

$input = file_get_contents("php://input");

$dati = json_decode($input, true);

$nome = $dati["nome"];
$cognome = $dati["cognome"];
$eta = $dati["eta"];

$flag = true ? $eta > 15 : false;

$risposta = [
    "nome" => $nome,
    "cognome" => $cognome,
    "eta" => $eta,
    "flag" => $flag
];

header("Content-Type: application/json");

echo json_encode($risposta);
