<?php
// procesar_evento.php

// 1. Configuración y recepción de datos
// Comprueba si se enviaron datos por POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Definimos una bandera para el estado de la validación
    $validacion_ok = true;
    $errores = [];

    // Función simple de saneamiento de datos (seguridad básica)
    function sanear_dato($dato) {
        $dato = trim($dato); // Elimina espacios en blanco
        $dato = stripslashes($dato); // Elimina barras invertidas
        $dato = htmlspecialchars($dato); // Convierte caracteres especiales a entidades HTML
        return $dato;
    }

    // 2. Validación de datos requeridos (en el servidor) 
    
    // Lista de campos requeridos
    $campos_requeridos = [
        'nombreCompleto', 'email', 'usuario', 'password', 'confirmarPassword', 
        'fechaNacimiento', 'fechaEvento', 'tipoEntrada', 'genero', 'terminos'
    ];

    foreach ($campos_requeridos as $campo) {
        if (empty($_POST[$campo])) {
            $errores[] = "El campo '{$campo}' es obligatorio.";
            $validacion_ok = false;
        }
    }

    // Validación específica de Contraseñas
    if ($_POST['password'] !== $_POST['confirmarPassword']) {
        $errores[] = "Las contraseñas no coinciden.";
        $validacion_ok = false;
    }
    
    // Recoge y sanea todos los datos (solo si la validación preliminar es OK)
    $datos = [
        'Nombre Completo' => sanear_dato($_POST['nombreCompleto']),
        'Correo Electrónico' => sanear_dato($_POST['email']),
        'Número de Teléfono' => sanear_dato($_POST['telefono']),
        'Fecha de Nacimiento' => sanear_dato($_POST['fechaNacimiento']),
        'Género' => sanear_dato($_POST['genero']),
        'Fecha del Evento' => sanear_dato($_POST['fechaEvento']),
        'Tipo de Entrada' => sanear_dato($_POST['tipoEntrada']),
        'Nombre de Usuario' => sanear_dato($_POST['usuario']),
        // Las contraseñas no se suelen imprimir, pero las guardamos para el ejemplo
        'Preferencias de Comida' => isset($_POST['comida']) ? implode(", ", $_POST['comida']) : "Sin preferencias seleccionadas",
        'Recibir Notificaciones' => isset($_POST['notificaciones']) ? "Sí" : "No",
        'Términos y Condiciones' => isset($_POST['terminos']) ? "Aceptados" : "No Aceptados",
        'Calificación de Eventos' => sanear_dato($_POST['calificacion']),
        'Comentarios Adicionales' => sanear_dato($_POST['comentarios']),
        // Nota: Manejar el campo 'file' requiere configuración adicional en el form (enctype="multipart/form-data") y manejo en el servidor.
    ];

} else {
    // Si no se accedió por POST, redirigir o mostrar un mensaje de error
    header('Location: index.html'); // Asumiendo que tu formulario está en index.html
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recibo de Registro</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container my-5">
        
        <?php if (!$validacion_ok): ?>
            <div class="alert alert-danger" role="alert">
                <h4 class="alert-heading">¡Error de Validación!</h4>
                <p>No se pudo completar el registro debido a los siguientes problemas:</p>
                <ul>
                    <?php foreach ($errores as $error): ?>
                        <li><?= $error ?></li>
                    <?php endforeach; ?>
                </ul>
                <p class="mb-0">Por favor, vuelve al formulario y corrige los errores.</p>
            </div>
            <a href="javascript:history.back()" class="btn btn-warning">Volver al Formulario</a>

        <?php else: ?>
            <h1 class="text-center mb-4 text-success">¡Registro Exitoso!</h1>
            <p class="text-center lead">Aquí está el resumen de tu registro de evento:</p>
            
            <div class="card shadow-lg">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Recibo del Participante</h5>
                </div>
                <div class="card-body">
                    <table class="table table-striped table-hover">
                        <tbody>
                            <?php 
                            // Recorre el array de datos saneados y lo imprime en la tabla
                            foreach ($datos as $etiqueta => $valor) {
                                echo "<tr>";
                                // Usa 'echo' para renderizar el contenido 
                                echo "<th scope='row'>" . htmlspecialchars($etiqueta) . "</th>"; 
                                echo "<td>" . htmlspecialchars($valor) . "</td>";
                                echo "</tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                <div class="card-footer text-muted">
                    Registro procesado el: <?= date("Y-m-d H:i:s"); ?>
                </div>
            </div>

        <?php endif; ?>

    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>