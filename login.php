
<?php
session_start();
require_once 'includes/conexion.php';

$error = "";
$correo = "";

if (isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $correo = trim($_POST['correo'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!empty($correo) && !empty($password)) {

        $sql = "SELECT id, nombre, password FROM usuarios WHERE correo = ?";

        if ($stmt = mysqli_prepare($conexion, $sql)) {

            mysqli_stmt_bind_param($stmt, "s", $correo);
            mysqli_stmt_execute($stmt);

            $resultado = mysqli_stmt_get_result($stmt);

            if ($fila = mysqli_fetch_assoc($resultado)) {

                $passwordBD = trim($fila['password']);

                $esHash = password_get_info($passwordBD)['algo'] !== null;

                if (
                    ($esHash && password_verify($password, $passwordBD)) ||
                    (!$esHash && hash_equals($passwordBD, $password))
                ) {

                    session_regenerate_id(true);

                    $_SESSION['usuario_id'] = $fila['id'];
                    $_SESSION['usuario_nombre'] = $fila['nombre'];

                    header("Location: iniciandosesionaviso.php");
                    exit();

                } else {
                    $error = "Contraseña incorrecta.";
                }

            } else {
                $error = "No existe una cuenta con ese correo.";
            }

            mysqli_stmt_close($stmt);

        } else {
            $error = "Error interno en la consulta.";
        }

    } else {
        $error = "Por favor, completa todos los campos.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles/iniciarsesion.css">
    <title>Iniciar Sesión</title>
</head>

<body>

    <div class="login-container">

        <h2>Iniciar Sesión</h2>

        <?php if (!empty($error)): ?>
            <div class="alert-error">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST">

            <div class="form-group">
                <label for="correo">Correo electrónico</label>
                <input
                    type="email"
                    id="correo"
                    name="correo"
                    placeholder="ejemplo@correo.com"
                    value="<?php echo htmlspecialchars($correo); ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">Contraseña</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="••••••••"
                    required
                >
            </div>

            <button type="submit" class="btn-submit">Ingresar</button>

        </form>

    </div>

</body>
</html>
