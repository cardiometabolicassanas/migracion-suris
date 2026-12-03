<?php

require_once __DIR__ . '/src/Database.php';
require_once __DIR__ . '/src/JsonReader.php';
require_once __DIR__ . '/src/Importer/InventarioJurisdiccionImporter.php';
require_once __DIR__ . '/src/Importer/DistribucionImporter.php';
require_once __DIR__ . '/src/Importer/UsoImporter.php';

$config = require __DIR__ . '/config/database.php';

try {
    $database = new Database($config);
    $db = $database->getConnection();

    // $datos = JsonReader::read(__DIR__ . "/data/inventario_jurisdiccion/microalbuminuria.json");
    // $importer = new InventarioJurisdiccionImporter($db);
    // $cantidades = $importer->importar($datos);

    // $datos = JsonReader::read(__DIR__ . "/data/distribuciones_jurisdiccion_municipios/villagran/distribucion_microalbuminuria.json");
    // $importer = new DistribucionImporter($db);
    // $cantidades = $importer->importar($datos);

    // $datos = JsonReader::read(__DIR__ . "/data/distribuciones_municipios_unidades/villagran/distribucion_microalbuminuria.json");
    // $importer = new DistribucionImporter($db);
    // $cantidades = $importer->importar($datos);

    $datos = JsonReader::read(__DIR__ . "/data/usos/villagran/octubre/usos_microalbuminuria.json");
    $importer = new UsoImporter($db);
    $cantidades = $importer->importar($datos);

    echo "Importación completada correctamente." . PHP_EOL;
    echo "Insertados: {$cantidades["insertados"]}"  . PHP_EOL;
    echo "Omitidos: {$cantidades["omitidos"]}" . PHP_EOL;
} catch (Throwable $e) {
    echo "ERROR: {$e->getMessage()}\n";
}
