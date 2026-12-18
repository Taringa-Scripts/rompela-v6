<?php
include('../config.php');
include('../functions.php');
if(!isLogged()) { die('No est&aacute;s logeado'); }

header('Content-Type: application/json');

// Configuración
$uploadDir = '../upload/user/'; // Directorio para las subidas 
$maxFileSize = 5 * 1024 * 1024; // 5MB máximo por archivo
$allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];

// Asegurarse que existe el directorio de subidas
if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// Validar que se enviaron archivos
if (empty($_FILES['images'])) {
    die(json_encode([
        'success' => false,
        'error' => 'No se enviaron archivos'
    ]));
}

$uploadedFiles = []; 
$errors = [];

// Procesar cada archivo
foreach ($_FILES['images']['tmp_name'] as $key => $tmp_name) {
    $file = [
        'name' => $_FILES['images']['name'][$key],
        'type' => $_FILES['images']['type'][$key],
        'tmp_name' => $tmp_name,
        'error' => $_FILES['images']['error'][$key],
        'size' => $_FILES['images']['size'][$key],
    ];

    // Validaciones
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = "Error al subir {$file['name']}";
        continue;
    }

    if ($file['size'] > $maxFileSize) {
        $errors[] = "{$file['name']} excede el tamaño máximo permitido";
        continue;
    }

    if (!in_array($file['type'], $allowedTypes)) {
        $errors[] = "Tipo de archivo no permitido para {$file['name']}";
        continue;
    }

    // Generar nombre único
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $newName = $currentuser['id'] . '_' . uniqid() . '.' . $extension;
    $destination = $uploadDir . $newName;

    // Mover archivo
    if (move_uploaded_file($file['tmp_name'], $destination)) {
        $finalDestination = str_replace('../', '', $destination);
        $finalDestination = URL . '/' . $finalDestination;

        $uploadedFiles[] = $finalDestination;
    } else {
        $errors[] = "No se pudo guardar {$file['name']}";
    }
}

// Devolver resultado
echo json_encode([
    'success' => empty($errors),
    'urls' => $uploadedFiles,
    'errors' => $errors
]);
