<?php
$titulo = 'Conócenos';
$lema   = 'Ubicación y Contacto';
include 'header.php';
?>

<div class="contenedor-full">
    <h2 style="color: #003366; border-bottom: 3px solid #c9a227; padding-bottom: 8px; margin-bottom: 20px;">Encuéntranos</h2>

    <!-- MAPA -->
    <div class="mapa-contenedor">
        <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3726.123456789!2d-89.58996!3d20.96881!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMjDCsDU4JzA3LjciTiA4OcKwMzUnMjMuOSJX!5e0!3m2!1ses!2smx!4v1234567890" 
            allowfullscreen="" 
            loading="lazy" 
            referrerpolicy="no-referrer-when-downgrade">
        </iframe>
        <p style="margin-top: 10px; font-size: 0.9rem; color: #666;">📍 Calle 55 No. 728, Col. Pacabtún, Mérida, Yucatán, C.P. 97160</p>
    </div>

    <!-- INFORMACIÓN DE CONTACTO Y REDES -->
    <div class="info-contacto">
        <div class="tarjeta-contacto">
            <h4>📞 Teléfono</h4>
            <p>(999) 267-0871</p>
            <p style="font-size: 0.85rem; color: #777;">Atención de 8:00 a 15:00 hrs</p>
        </div>
        <div class="tarjeta-contacto">
            <h4>🌐 Redes Sociales</h4>
            <p><a href="#" style="color: #003366; text-decoration: none;">Facebook: /Cetis112</a></p>
            <p><a href="#" style="color: #003366; text-decoration: none;">Instagram: @cetis112</a></p>
            <p><a href="#" style="color: #003366; text-decoration: none;">X: @CETIS112</a></p>
        </div>
        <div class="tarjeta-contacto">
            <h4>✉️ Correo</h4>
            <p>info@cetis112.edu.mx</p>
            <p style="font-size: 0.85rem; color: #777;">Dirección académica</p>
        </div>
    </div>

    <!-- VIDEO -->
    <h2 style="color: #003366; border-bottom: 3px solid #c9a227; padding-bottom: 8px; margin: 30px 0 20px;">Video Institucional</h2>
    <div class="video-contenedor">
        <iframe 
            src="videos/videoplayback.mp4" 
            title="Video CETIS 112" 
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
            allowfullscreen>
        </iframe>
        <p style="margin-top: 10px; font-size: 0.9rem; color: #666; text-align: center;">Conoce nuestras instalaciones y actividades académicas.</p>
    </div>
</div>

<?php include 'footer.php'; ?>