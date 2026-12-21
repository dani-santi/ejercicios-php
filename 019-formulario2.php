<?php
    $errores = [];
    $nombre = "";
    $email = "";
    $edad = "";
    $password = "";
    $repetir = "";
    $condiciones = 0;
    if($_SERVER["REQUEST_METHOD"] === "POST"){

        $nombre = $_POST["nombre"];
        $email = $_POST["email"];
        $edad = $_POST["edad"];
        $password = $_POST["password"];
        $repetir = $_POST["repetir"];
        $condiciones = $_POST["condiciones"] ?? 0; 
        
        if(trim($nombre) === ""){
            $errores["nombre"] =  "El nombre es obligatorio<br>";
        }
        else if(strlen($nombre) < 3){
            $errores["nombre"] =  "El nombre debe tener al menos 3 caracteres<br>";
        }

        if(trim($email) === ""){
           $errores["email"] =  "El email es obligatorio<br>";
        }
        else if(filter_var($email,FILTER_VALIDATE_EMAIL) === false){
            $errores["email"] =  "El email debe ser válido<br>";
        }

        if(trim($edad) === ""){
            $errores["edad"] =  "La edad es obligatoria<br>";
        }
        else if($edad < 18 || $edad > 100){
            $errores["edad"] =  "La edad debe estar entre 18 y 100 años<br>";
        }

        if(trim($password) === ""){
            $errores["password"] =  "La constraseña es obligatoria<br>";
        }
        else if(strlen($password) < 8){
            $errores["password"] =  "La contraseña debe tener al menos 8 caracteres<br>";
        }

        if(trim($repetir) === ""){
            $errores["repetir"] =  "Debes repetir la contraseña<br>";
        }
        else if($password !== $repetir){
            $errores["repetir"] =  "Las contraseñas deben coincidir<br>";
        }

        if($condiciones !== "1"){
            $errores["condiciones"] =  "Debes aceptar las condiciones de uso<br>";
        }
        
        if(empty($errores)){
            echo "El formulario es válido";
        }
        
    }

?>

<html>
    <head>
        <title>Formulario de registro</title>
        <style>
            * {
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background-color: #f1f5f9;
    margin: 0;
    padding: 30px 15px;
}

h1 {
    text-align: center;
    color: #1e293b;
    font-size: 28px;
}

form {
    max-width: 500px;
    margin: 25px auto;
    padding: 30px;
    background-color: white;
    border-radius: 12px;
    box-shadow: 0 5px 25px rgba(0, 0, 0, 0.1);
}

form p {
    margin: 0 0 20px;
}

label {
    display: block;
    margin-bottom: 8px;
    color: #334155;
    font-weight: bold;
    font-size: 14px;
}

input[type="text"],
input[type="email"],
input[type="number"],
input[type="password"] {
    width: 100%;
    padding: 12px;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    background-color: #f8fafc;
    font-size: 16px;
    transition: all 0.2s;
}

input:focus {
    outline: none;
    border-color: #2563eb;
    background-color: white;
    box-shadow: 0 0 0 3px #dbeafe;
}

/* Condiciones de uso */

label[for="condiciones"] {
    display: inline;
    font-weight: normal;
    cursor: pointer;
}

input[type="checkbox"] {
    width: 17px;
    height: 17px;
    vertical-align: middle;
    accent-color: #2563eb;
    cursor: pointer;
}

/* Mensajes de error */

form span {
    display: block;
    margin-top: 8px;
    padding: 10px;
    background-color: #fef2f2;
    border-left: 3px solid #dc2626;
    border-radius: 4px;
    color: #b91c1c;
    font-size: 13px;
}

/* Campos que presentan errores */

form p:has(span) input:not([type="checkbox"]) {
    border-color: #dc2626;
    background-color: #fffafa;
}

/* Botón de registro */

button[type="submit"] {
    width: 100%;
    padding: 14px;
    background-color: #2563eb;
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    transition: background-color 0.2s;
}

button[type="submit"]:hover {
    background-color: #1d4ed8;
}
            </style>
</head>

<body>
    <h1>Formulario de Registro</h1>

    <form action="" method="POST" novalidate>
        <p>
            <label for="nombre">Nombre: </label>
            <input type="text" name="nombre" id="nombre" value="<?php echo htmlspecialchars($nombre);?>">
            <?php if(isset($errores["nombre"])){
                echo "<span>" . $errores["nombre"]."</span>";
            }
            ?>
</p>
<p>
            <label for="email">Email: </label>
            <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($email);?>" >
            <?php if(isset($errores["email"])){
                echo "<span>" . $errores["email"]."</span>";
            }
            ?>
</p>
<p>
            <label for="edad">Edad: </label>
            <input type="number" name="edad" id="edad" value="<?php echo htmlspecialchars($edad);?>">
            <?php if(isset($errores["edad"])){
                echo "<span>" . $errores["edad"]."</span>";
            }
            ?>
</p>

<p>
            <label for="password">Contraseña: </label>
            <input type="password" name="password" id="password" value="<?php echo htmlspecialchars($password);?>">
            <?php if(isset($errores["password"])){
                echo "<span>" . $errores["password"]."</span>";
            }
            ?>
</p>
<p>
            <label for="repetir">Repetir contraseña: </label>
            <input type="password" name="repetir" id="repetir" value="<?php echo htmlspecialchars($repetir);?>">
            <?php if(isset($errores["repetir"])){
                echo "<span>" . $errores["repetir"]."</span>";
            }
            ?>
</p>

<p>
            <label for="condiciones">Acepto las condiciones de uso</label>
            <input type="checkbox"
             name="condiciones" 
             id="condiciones" 
             value="1"
             <?php 
             if($condiciones ==="1"){
                echo "checked";
             }
             ?>
             >
             <?php if(isset($errores["condiciones"])){
                echo "<span>" . $errores["condiciones"]."</span>";
            }
            ?>
</p>

<button type="submit">Registrarse</button>


</form>

</body>
</html>