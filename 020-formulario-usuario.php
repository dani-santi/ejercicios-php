<?php
/* Crear un formulario de login
usuario
password

.- comprobar que no están vacio
.- si el usuario no es admin y la contraseña
no es 1234, que muuestre un mensaje de error.

En caso contrario, que te de la bienvenida 
*/
?>

<?php


/*
$mensaje = "";
$tipoMensaje = ""; // "error" o "ok"
*/

 $usuario = $_POST["usuario"];
 $password = $_POST["password"];

if ($_SERVER ["REQUEST_METHOD"] === "POST") {

    //comprobar que no estén vacios
    if (trim($usuario === "")) {
        $mensaje =" El campo Usuario es OBLIGATORIOS";

    }

    if ( trim($password === "")) {
        echo = "El campo password es OBLIGATORIO" . "<br>";
    }

    if ($usuario !== "admin" || $password !== "1234") {
        echo ="El USARIO o la PASSWORD son incorrectos" "<br>";
    }

    // 3. Caso contrario: bienvenida
    else {
        echo = "¡Bienvenido, " . htmlspecialchars($usuario, ENT_QUOTES, "UTF-8") . "!";
        //$tipoMensaje = "ok";
    }

}



?>

/
<?php
/*
$mensaje = "";
$tipoMensaje = ""; // "error" o "ok"

if ($_SERVER["REQUEST_METHOD"] === "POST") { // Comprobamos si el formulario se ha enviado por POST

    $usuario = trim($_POST["usuario"] ?? "");
    $password = trim($_POST["password"] ?? "");

    // 1. Comprobar que no están vacíos
    if ($usuario === "" || $password === "") {
        $mensaje = "Debes rellenar el usuario y la contraseña.";
        $tipoMensaje = "error";
    }
    // 2. Comprobar credenciales (si cualquiera falla, error)
    elseif ($usuario !== "admin" || $password !== "1234") {
        $mensaje = "Usuario o contraseña incorrectos.";
        $tipoMensaje = "error";
    }
    // 3. Caso contrario: bienvenida
    else {
        $mensaje = "¡Bienvenido, " . htmlspecialchars($usuario, ENT_QUOTES, "UTF-8") . "!";
        $tipoMensaje = "ok";
    }
}
*/
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login PHP</title>
</head>
<body>
    <h3>Iniciar sesión</h3>

    


    <form method="POST" action="">
        <label for="usuario">Usuario:</label><br>
        <input type="text" id="usuario" name="usuario" value="<?= htmlspecialchars($_POST["usuario"] ?? "", ENT_QUOTES, "UTF-8") ?>"><br><br>

        <label for="password">Contraseña:</label><br>
        <input type="password" id="password" name="password"><br><br>

        <button type="submit">Entrar</button>
    </form>
</body>
</html>