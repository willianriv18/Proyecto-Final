<?php 
// Si la variable $es_vista existe, agregamos '../' para salir de la carpeta
$ruta_base = isset($es_vista) ? '../' : ''; 
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Delivery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo $ruta_base; ?>assets/css/style.css">
</head>
<body class="bg-light">