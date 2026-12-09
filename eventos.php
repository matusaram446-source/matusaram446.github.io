<?php
$titulo = 'Eventos';
$lema   = 'Galería de Eventos';
include 'header.php';

$eventos = [
    [
        'img'    => 'https://images.unsplash.com/photo-1523580494863-6f3031224c94?w=500&h=350&fit=crop',
        'nombre' => 'Día del Estudiante'
    ],
    [
        'img'    => 'https://images.unsplash.com/photo-1509557965875-b88c97052f0e?w=500&h=350&fit=crop',
        'nombre' => 'Halloween'
    ],
    [
        'img'    => 'img/hanal-pixan.jpg',
        'nombre' => 'Hanal Pixán'
    ],
    [
        'img'    => 'https://images.unsplash.com/photo-1530103862676-de8c9debad1d?w=500&h=350&fit=crop',
        'nombre' => 'Aniversario de la Escuela'
    ],
    [
        'img'    => 'https://images.unsplash.com/photo-1543589077-47d81606c1bf?w=500&h=350&fit=crop',
        'nombre' => 'Navidad'
    ]
];
?>

<div class="contenedor-full">
    <h2>Eventos y Tradiciones</h2>
    <p class="intro-eventos">
        A lo largo del año, el CETIS 112 organiza diversas actividades que fomentan la convivencia,
        la cultura y el espíritu de comunidad entre estudiantes, docentes y personal administrativo.
    </p>

    <div class="grid-eventos">
        <?php foreach ($eventos as $e): ?>
            <div class="tarjeta-evento">
                <img src="<?php echo htmlspecialchars($e['img'], ENT_QUOTES, 'UTF-8'); ?>"
                     alt="<?php echo htmlspecialchars($e['nombre'], ENT_QUOTES, 'UTF-8'); ?>"
                     loading="lazy"
                     onerror="this.onerror=null; this.alt='Imagen no disponible';">
                <p><?php echo htmlspecialchars($e['nombre'], ENT_QUOTES, 'UTF-8'); ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include 'footer.php'; ?>