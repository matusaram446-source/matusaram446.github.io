<?php
$titulo = 'Carreras';
$lema   = 'Oferta Educativa';
include 'header.php';

// Array con las carreras usando imágenes de internet
$carreras = [
    [
        'nombre' => 'Construcción',
        'img'    => 'https://images.unsplash.com/photo-1503387762-592deb58ef4e?w=400&h=300&fit=crop',
        'desc'   => 'Formación en diseño, planeación y ejecución de obras civiles. Los estudiantes aprenden a interpretar planos, calcular materiales, supervisar procesos constructivos y aplicar normas de seguridad en edificaciones.'
    ],
    [
        'nombre' => 'Programación',
        'img'    => 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=400&h=300&fit=crop',
        'desc'   => 'Desarrollo de software, aplicaciones web y móviles. Se estudian lenguajes como Java, Python y JavaScript, bases de datos, así como metodologías de desarrollo y administración de sistemas informáticos.'
    ],
    [
        'nombre' => 'Electrónica',
        'img'    => 'https://images.unsplash.com/photo-1518770660439-4636190af475?w=400&h=300&fit=crop',
        'desc'   => 'Mantenimiento y operación de sistemas eléctricos y electrónicos. Incluye el estudio de circuitos, PLC, microcontroladores, reparación de equipos de audio y video, y automatización industrial.'
    ],
    [
        'nombre' => 'Contabilidad',
        'img'    => 'https://images.unsplash.com/photo-1554224155-6726b3ff858f?w=400&h=300&fit=crop',
        'desc'   => 'Registro y análisis de operaciones financieras de empresas. Los estudiantes aprenden a elaborar estados financieros, manejar software contable, calcular impuestos y aplicar normas fiscales vigentes.'
    ],
    [
        'nombre' => 'Urbanismo',
        'img'    => 'https://images.unsplash.com/photo-1449844908441-8829872d2607?w=400&h=300&fit=crop',
        'desc'   => 'Planificación y ordenamiento de espacios urbanos. Se aborda el diseño de ciudades, uso de suelo, movilidad, infraestructura y sostenibilidad, con enfoque en el desarrollo de comunidades funcionales.'
    ],
    [
        'nombre' => 'Gericultura',
        'img'    => 'https://images.unsplash.com/photo-1576765608535-5f04d1e3f289?w=400&h=300&fit=crop',
        'desc'   => 'Atención integral al adulto mayor. Formación en cuidados geriátricos, promoción de la salud, actividades recreativas y apoyo emocional, preparando al estudiante para laborar en instituciones de asistencia social.'
    ]
];
?>

<div class="contenedor-full">
    <h2 style="color: #003366; border-bottom: 3px solid #c9a227; padding-bottom: 8px; margin-bottom: 10px;">Nuestras Carreras Técnicas</h2>
    <p style="margin-bottom: 25px; color: #555;">El CETIS 112 ofrece las siguientes especialidades técnicas con validez oficial. Todas incluyen formación propedéutica para acceder a la educación superior.</p>

    <div class="grid-carreras">
        <?php foreach ($carreras as $c): ?>
            <div class="tarjeta-carrera">
                <!-- Aquí usamos la URL de la imagen -->
                <img src="<?php echo $c['img']; ?>" alt="<?php echo $c['nombre']; ?>">
                <div class="info">
                    <h3><?php echo $c['nombre']; ?></h3>
                    <p><?php echo $c['desc']; ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include 'footer.php'; ?>