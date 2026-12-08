

<!-- aprendiendo  algo nuevo, hice un cambio en el archivo logout.php para redirigir a sesionfinalizada.php en lugar de login.php. 
/Esto es para mejorar la experiencia del usuario al cerrar sesión, mostrando un mensaje de redirección antes de llevarlo al inicio de sesión.
 -->

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles/redirigirpagina.css">
    <title>Redireccion</title>
</head>
<body>
 <h2>Iniciando sesión, por favor espere...</h2>


    <script>
        setTimeout(function() {
            window.location.href = "./index.php";
        }, 3000);
    </script>

</body>
</html>