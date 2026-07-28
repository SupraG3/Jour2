<?php

// Récupère la ville passée en argument.
// Si aucun argument n'est donné, $city vaut null.
$city = $argv[1] ?? null;

// Ouvre le fichier CSV en lecture.
$file = fopen("students.csv", "r");

// Vérifie que le fichier a bien été ouvert.
if ($file === false) {
    exit("Impossible d'ouvrir le fichier students.csv." . PHP_EOL);
}

$count = 0;

// Ignore la première ligne (les en-têtes).
fgetcsv($file, 0, ";", '"', "\\");

// Lecture du fichier ligne par ligne.
while (($line = fgetcsv($file, 0, ";", '"', "\\")) !== false) {

    // Si aucune ville n'est passée en argument,
    // on compte tous les étudiants.
    if ($city === null) {
        $count++;
    }

    // Sinon, on compte uniquement les étudiants
    // de la ville demandée.
    elseif ($line[2] === $city) {
        $count++;
    }
}

// Ferme le fichier.
fclose($file);

// Affiche le résultat.
echo $count . PHP_EOL;