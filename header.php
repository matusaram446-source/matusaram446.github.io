<?php
// header.php - Encabezado y navegación comunes
$pagina_actual = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($titulo) ? $titulo . ' - Cetis 112' : 'Cetis 112'; ?></title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

    <!-- HEADER -->
    <header>
        <div class="logo">Cetis <span>112</span></div>
        <div class="lema"><?php echo isset($lema) ? $lema : 'Educación Tecnológica de Calidad - Mérida, Yucatán'; ?></div>
    </header>

    <!-- NAV -->
    <nav>
        <ul>
            <li><a href="index.php" class="<?php echo ($pagina_actual == 'index.php') ? 'activo' : ''; ?>">Inicio</a></li>
            <li><a href="carreras.php" class="<?php echo ($pagina_actual == 'carreras.php') ? 'activo' : ''; ?>">Carreras</a></li>
            <li><a href="eventos.php" class="<?php echo ($pagina_actual == 'eventos.php') ? 'activo' : ''; ?>">Eventos</a></li>
            <li><a href="registro.php" class="<?php echo ($pagina_actual == 'registro.php') ? 'activo' : ''; ?>">Alta de Datos</a></li>
            <li><a href="conocenos.php" class="<?php echo ($pagina_actual == 'conocenos.php') ? 'activo' : ''; ?>">Conócenos</a></li>
        </ul>
    </nav>