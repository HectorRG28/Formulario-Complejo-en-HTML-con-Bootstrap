<?php

// Verfica si el formulario ha sido enviado con POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Solo para ver si la verificación fue correcta
    $validacion_ok = true;

    // Array para contener mensajes de error
    $errores = [];

    function sanear_dato($dato) {
        $dato = trim($dato); // Elimina espacios en blanco 
        $dato = stripslashes($dato); // Quita las barras invertidas 
        $dato = htmlspecialchars($dato); // Convierte caracteres extaños a HTML
    }

    // Campos obligatorios
    $campos_requeridos = [
        'nombreCompleto', 'email', 'usuario', 'password', 'confirmarPassword', 
        'fechaNacimiento', 'fechaEvento', 'tipoEntrada', 'genero', 'terminos'
    ];

    // Recorre todos los campos obligatorios para comprobar si están vacíos
    foreach ($campos_requeridos as $campo) {
        if (empty($_POST[$campo])) {
            // Si falta un campo, agrega un mensaje de error
            $errores[] = "El campo '{$campo}' es obligatorio.";
            $validacion_ok = false;
        }
    }

    // Valida que ambas contraseñas coincidan
    if ($_POST['password'] !== $_POST['confirmarPassword']) {
        $errores[] = "Las contraseñas no coinciden.";
        $validacion_ok = false;
    }
    
    // Si la validación es correcta, se guardan los datos en un array
    $datos = [
        'Nombre Completo' => sanear_dato($_POST['nombreCompleto']),
        'Correo Electrónico' => sanear_dato($_POST['email']),
        'Número de Teléfono' => sanear_dato($_POST['telefono']),
        'Fecha de Nacimiento' => sanear_dato($_POST['fechaNacimiento']),
        'Género' => sanear_dato($_POST['genero']),
        'Fecha del Evento' => sanear_dato($_POST['fechaEvento']),
        'Tipo de Entrada' => sanear_dato($_POST['tipoEntrada']),
        'Nombre de Usuario' => sanear_dato($_POST['usuario']),
        
        // Las contraseñas no wse guardan pero se pueden ver en nustra BD
        'Preferencias de Comida' => isset($_POST['comida']) ? implode(", ", $_POST['comida']) : "Sin preferencias seleccionadas",
        'Recibir Notificaciones' => isset($_POST['notificaciones']) ? "Sí" : "No",
        'Términos y Condiciones' => isset($_POST['terminos']) ? "Aceptados" : "No Aceptados",
        'Calificación de Eventos' => sanear_dato($_POST['calificacion']),
        'Comentarios Adicionales' => sanear_dato($_POST['comentarios']),
        
    ];

} else {
    // Si el acceso al archivo no fue mediante POST, redirige al formulario principal    
}
?>
// HTML para mostrar los resultados o errores
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado del Formulario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="mb-4">Resultado del Formulario</h2>

        <?php if ($validacion_ok): ?>
            <div class="alert alert-success">
                <h4 class="alert-heading">¡Registro Exitoso!</h4>
                <p>Los datos ingresados son los siguientes:</p>
                <hr>
                <ul class="list-group">
                    <?php foreach ($datos as $clave => $valor): ?>
                        <li class="list-group-item">
                            <strong><?php echo $clave; ?>:</strong> <?php echo $valor; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php else: ?>
            <div class="alert alert-danger">
                <h4 class="alert-heading">Errores en el Formulario</h4>
                <p>Por favor, corrige los siguientes errores:</p>
                <hr>
                <ul>
                    <?php foreach ($errores as $error): ?>
                        <li><?php echo $error; ?></li>
                    <?php endforeach; ?>
                </ul>
                <a href="index.html" class="btn btn-primary mt-3">Volver al Formulario</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>