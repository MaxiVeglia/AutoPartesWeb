
<?php
session_start();
require_once 'includes/conexion.php';

$error = "";
$correo = "";
$nombre = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $correo = trim($_POST['correo'] ?? '');
    $nombre = trim($_POST['nombre'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmar_password = $_POST['confirmar_password'] ?? '';

    if (!empty($correo) && !empty($nombre) && !empty($password) && !empty($confirmar_password)) {

        if ($password === $confirmar_password) {

            $sql = "SELECT id FROM usuarios WHERE correo = ?";

            if ($stmt = mysqli_prepare($conexion, $sql)) {

                mysqli_stmt_bind_param($stmt, "s", $correo);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_store_result($stmt);

                if (mysqli_stmt_num_rows($stmt) > 0) {

                    $error = "Ya existe una cuenta con ese correo.";

                } else {

                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                    $insert_sql = "INSERT INTO usuarios (nombre, correo, password) VALUES (?, ?, ?)";

                    if ($insert_stmt = mysqli_prepare($conexion, $insert_sql)) {

                        mysqli_stmt_bind_param($insert_stmt, "sss", $nombre, $correo, $hashed_password);

                        if (mysqli_stmt_execute($insert_stmt)) {

                            mysqli_stmt_close($insert_stmt);
                            mysqli_stmt_close($stmt);

                            header("Location: iniciandosesionaviso.php");
                            exit();

                        } else {

                            $error = "Error al registrar el usuario: " . mysqli_error($conexion);

                        }

                        mysqli_stmt_close($insert_stmt);

                    } else {

                        $error = "Error al preparar el registro.";

                    }
                }

                mysqli_stmt_close($stmt);

            } else {

                $error = "Error al consultar la base de datos.";

            }

        } else {

            $error = "Las contraseñas no coinciden.";

        }

    } else {

        $error = "Por favor complete todos los campos.";

    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="styles/registro.css">

    <title>Crear Cuenta</title>
</head>

<body>

    <div class="contenedor">

        <h1>Crear cuenta</h1>

        <?php if (!empty($error)): ?>
            <div class="alert-error">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST">

            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre"
                value="<?php echo htmlspecialchars($nombre); ?>" required>

            <label for="correo">Correo:</label>
            <input type="email" id="correo" name="correo"
                value="<?php echo htmlspecialchars($correo); ?>" required>

            <label for="password">Contraseña:</label>
            <input type="password" id="password" name="password" required>

            <label for="confirmar_password">Confirmar Contraseña:</label>
            <input type="password" id="confirmar_password" name="confirmar_password" required>

            <button type="submit">Crear Cuenta</button>

        </form>

        <p>¿Ya tienes una cuenta? <a href="login.php">Iniciar sesión</a></p>

    </div>

</body>
</html>
