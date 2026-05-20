<?php
$dato1 = $_REQUEST['nombre'];
$dato2 = $_REQUEST['correo'];
$dato3 = $_REQUEST['edad'];
$password = $_REQUEST['password'];

if (empty($dato1)) {
    echo "Nombre es obligatorio";
} 
elseif (!str_contains($dato2, '@') || !str_contains($dato2, '.')) {
    echo "El correo electrónico debe incluir un '@' y un '.'";
} 
elseif (strlen($password) < 8) {
    echo "La contraseña debe tener al menos 8 caracteres.";
}
elseif ($password == strtolower($password)) {
    echo "La contraseña debe tener al menos una letra MAYÚSCULA.";
}
elseif ($password == strtoupper($password)) {
    echo "La contraseña debe tener al menos una letra minúscula.";
}
else {
    echo "¡Registro Exitoso!<br><br>";
    echo "Nombre: " . $dato1 . '<br>';
    echo "Correo: " . $dato2 . '<br>';
    echo "Edad: " . $dato3 . '<br>';
}
?>