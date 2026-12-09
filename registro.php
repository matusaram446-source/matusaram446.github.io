<?php
$titulo = 'Alta de Datos';
$lema   = 'Registro de Estudiantes';
include 'header.php';
require 'conexion.php';

$mensaje = '';
$tipo_mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $matricula    = trim($_POST['matricula']    ?? '');
    $sexo         = trim($_POST['sexo']         ?? '');
    $especialidad = trim($_POST['especialidad'] ?? '');
    $turno        = trim($_POST['turno']        ?? '');
    $grado        = trim($_POST['grado']        ?? '');
    $grupo        = trim($_POST['grupo']        ?? '');
    $club         = trim($_POST['club']         ?? '');

    if ($matricula === '' || $sexo === '' || $especialidad === '' ||
        $turno === '' || $grado === '' || $grupo === '') {
        $mensaje = '⚠️ Por favor, completa todos los campos obligatorios.';
        $tipo_mensaje = 'error';
    } else {
        // Subir imagen desde la cámara (Base64 a archivo)
        $ruta_imagen = null;
        if (!empty($_POST['foto_base64'])) {
            $carpeta_destino = 'uploads/';
            if (!is_dir($carpeta_destino)) mkdir($carpeta_destino, 0777, true);

            $img_data = $_POST['foto_base64'];
            // Separar el encabezado de la imagen
            $img_data = str_replace('data:image/jpeg;base64,', '', $img_data);
            $img_data = str_replace(' ', '+', $img_data);
            $data = base64_decode($img_data);

            $nombre_archivo = time() . '_' . $matricula . '.jpg';
            $ruta_imagen = $carpeta_destino . $nombre_archivo;

            file_put_contents($ruta_imagen, $data);
        }

        try {
            $sql = "INSERT INTO estudiantes
                    (matricula, sexo, especialidad, turno, grado, grupo, club, imagen)
                    VALUES (:matricula, :sexo, :especialidad, :turno, :grado, :grupo, :club, :imagen)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':matricula'    => $matricula,
                ':sexo'         => $sexo,
                ':especialidad' => $especialidad,
                ':turno'        => $turno,
                ':grado'        => $grado,
                ':grupo'        => $grupo,
                ':club'         => $club,
                ':imagen'       => $ruta_imagen
            ]);

            $mensaje = '✅ Registro guardado correctamente.';
            $tipo_mensaje = 'exito';

        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $mensaje = '⚠️ La matrícula ' . htmlspecialchars($matricula) . ' ya está registrada.';
            } else {
                $mensaje = '❌ Error al guardar: ' . htmlspecialchars($e->getMessage());
            }
            $tipo_mensaje = 'error';
        }
    }
}
?>

<div class="contenedor-full">
    <h2 style="text-align: center; color: #003366; border-bottom: 3px solid #c9a227; padding-bottom: 8px; margin-bottom: 25px;">
        Ficha de Registro
    </h2>

    <?php if ($mensaje): ?>
        <div style="max-width: 900px; margin: 0 auto 20px; padding: 15px; border-radius: 5px;
                    background: <?php echo $tipo_mensaje === 'exito' ? '#d4edda' : '#f8d7da'; ?>;
                    color: <?php echo $tipo_mensaje === 'exito' ? '#155724' : '#721c24'; ?>;
                    border: 1px solid <?php echo $tipo_mensaje === 'exito' ? '#c3e6cb' : '#f5c6cb'; ?>;">
            <?php echo $mensaje; ?>
        </div>
    <?php endif; ?>

    <form class="ficha-contenedor" action="registro.php" method="POST" enctype="multipart/form-data">

        <!-- COLUMNA IZQUIERDA: CÁMARA -->
        <div class="columna-camara">
            <label style="font-weight: bold; color: #003366; margin-bottom: 15px; text-align: center;">Fotografía del Estudiante</label>

            <!-- Video de la cámara -->
            <video id="camera-preview" autoplay playsinline></video>

            <!-- Lienzo (canvas) donde se congela la foto -->
            <canvas id="canvas-foto" style="display:none;"></canvas>

            <!-- Imagen de la foto tomada -->
            <img id="foto-tomada" alt="Foto tomada">

            <!-- Campo oculto que guardará la imagen en texto -->
            <input type="hidden" name="foto_base64" id="foto_base64">

            <!-- Botones de la cámara -->
            <button type="button" id="btn-encender" class="btn btn-guardar" style="width: 100%; font-size: 0.9rem; padding: 8px;" onclick="encenderCamara()">📷 Encender Cámara</button>
            <button type="button" id="btn-capturar" class="btn btn-imprimir" style="width: 100%; font-size: 0.9rem; padding: 8px; display: none;" onclick="tomarFoto()">📸 Tomar Foto</button>
            <button type="button" id="btn-repetir" class="btn btn-imprimir" style="width: 100%; font-size: 0.9rem; padding: 8px; display: none;" onclick="repetirFoto()">🔄 Tomar otra</button>
        </div>

        <!-- COLUMNA DERECHA: DATOS -->
        <div class="columna-datos form-registro" style="box-shadow: none; padding: 0; max-width: 100%;">
            <div class="fila">
                <div class="campo">
                    <label for="matricula">Matrícula:</label>
                    <input type="text" id="matricula" name="matricula" placeholder="Ej. 20250001" required>
                </div>
                <div class="campo">
                    <label for="sexo">Sexo:</label>
                    <select id="sexo" name="sexo" required>
                        <option value="">-- Seleccionar --</option>
                        <option value="M">Masculino</option>
                        <option value="F">Femenino</option>
                        <option value="O">Otro</option>
                    </select>
                </div>
            </div>

            <div class="fila">
                <div class="campo">
                    <label for="especialidad">Especialidad:</label>
                    <select id="especialidad" name="especialidad" required>
                        <option value="">-- Seleccionar --</option>
                        <option value="construccion">Construcción</option>
                        <option value="programacion">Programación</option>
                        <option value="electronica">Electrónica</option>
                        <option value="contabilidad">Contabilidad</option>
                        <option value="urbanismo">Urbanismo</option>
                        <option value="gericultura">Gericultura</option>
                    </select>
                </div>
                <div class="campo">
                    <label for="turno">Turno:</label>
                    <select id="turno" name="turno" required>
                        <option value="">-- Seleccionar --</option>
                        <option value="matutino">Matutino</option>
                        <option value="vespertino">Vespertino</option>
                    </select>
                </div>
            </div>

            <div class="fila">
                <div class="campo">
                    <label for="grado">Grado:</label>
                    <select id="grado" name="grado" required>
                        <option value="">-- Seleccionar --</option>
                        <option value="1">1°</option>
                        <option value="2">2°</option>
                        <option value="3">3°</option>
                        <option value="4">4°</option>
                        <option value="5">5°</option>
                        <option value="6">6°</option>
                    </select>
                </div>
                <div class="campo">
                    <label for="grupo">Grupo:</label>
                    <input type="text" id="grupo" name="grupo" placeholder="Ej. A" required>
                </div>
            </div>

            <div class="fila">
                <div class="campo">
                    <label for="club">Club Deportivo:</label>
                    <select id="club" name="club">
                        <option value="">-- Seleccionar --</option>
                        <option value="futbol">Fútbol</option>
                        <option value="basquetbol">Básquetbol</option>
                        <option value="voleibol">Voleibol</option>
                        <option value="atletismo">Atletismo</option>
                        <option value="ajedrez">Ajedrez</option>
                    </select>
                </div>
            </div>

            <div class="botones" style="margin-top: 40px;">
                <button type="button" class="btn btn-imprimir" onclick="window.print()">🖨️ Imprimir</button>
                <button type="submit" class="btn btn-guardar">💾 Guardar Ficha</button>
            </div>
        </div>
    </form>
</div>

<!-- SCRIPT PARA LA CÁMARA -->
<script>
let stream = null;
const video = document.getElementById('camera-preview');
const canvas = document.getElementById('canvas-foto');
const fotoTomada = document.getElementById('foto-tomada');
const inputFoto = document.getElementById('foto_base64');
const btnEncender = document.getElementById('btn-encender');
const btnCapturar = document.getElementById('btn-capturar');
const btnRepetir = document.getElementById('btn-repetir');

async function encenderCamara() {
    try {
        // Pedir permiso para usar la cámara
        stream = await navigator.mediaDevices.getUserMedia({ video: true });
        video.srcObject = stream;
        video.style.display = 'block';
        btnEncender.style.display = 'none';
        btnCapturar.style.display = 'block';
    } catch (err) {
        alert("No se pudo acceder a la cámara. Asegúrate de darle permisos al navegador y que tu cámara esté conectada.");
        console.error(err);
    }
}

function tomarFoto() {
    // Ajustar el tamaño del canvas al video
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    // Dibujar el fotograma actual
    canvas.getContext('2d').drawImage(video, 0, 0, canvas.width, canvas.height);

    // Convertir a imagen en Base64
    const dataURL = canvas.toDataURL('image/jpeg');
    inputFoto.value = dataURL; // Guardamos en el campo oculto para PHP

    // Mostrar la foto y ocultar el video
    fotoTomada.src = dataURL;
    fotoTomada.style.display = 'block';
    video.style.display = 'none';

    // Apagar la cámara
    if (stream) {
        stream.getTracks().forEach(track => track.stop());
    }

    btnCapturar.style.display = 'none';
    btnRepetir.style.display = 'block';
}

function repetirFoto() {
    fotoTomada.style.display = 'none';
    btnRepetir.style.display = 'none';
    inputFoto.value = ''; // Limpiar campo oculto
    encenderCamara(); // Volver a encender
}
</script>

<?php include 'footer.php'; ?>