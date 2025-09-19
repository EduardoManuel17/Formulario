<?php
// procesar_formulario.php
header('Content-Type: text/html; charset=UTF-8');

function h($s){ return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
// Solo aceptar POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  exit('<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><link rel="stylesheet" href="styles.css"><title>Error</title></head><body><div class="container"><div class="alert err">Metodo no permitido.</div></div></body></html>');
}
// Recoger y validar datos
$nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
$email  = isset($_POST['email'])  ? trim($_POST['email'])  : '';
$edad   = isset($_POST['edad'])   ? trim($_POST['edad'])   : '';
// Validaciones
$errores = [];
if ($nombre === '') $errores[] = 'El nombre es obligatorio.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errores[] = 'El email no es valido.';
if ($edad === '' || !ctype_digit($edad) || (int)$edad < 0) $errores[] = 'La edad debe ser un entero positivo.';
// Si hay errores, mostrar
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Procesar Formulario</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container">
<?php
if ($errores) {
  echo '<div class="alert err"><strong>Corrige:</strong><ul>';
  foreach ($errores as $e) echo '<li>'.h($e).'</li>';
  echo '</ul></div><a class="btn btn-secondary" href="formulario.html">Volver</a></div></body></html>';
  exit;
}
// Datos validos, insertar en DB
$edad = (int)$edad;

$mysqli = new mysqli('localhost','root','','formulario_db');
if ($mysqli->connect_error) die('Conexion fallida: '.$mysqli->connect_error);
$mysqli->set_charset('utf8mb4');

$stmt = $mysqli->prepare('INSERT INTO usuarios (nombre, email, edad) VALUES (?,?,?)');
if(!$stmt) die('Error al preparar: '.$mysqli->error);
$stmt->bind_param('ssi', $nombre, $email, $edad);
// Ejecutar y mostrar resultado
if ($stmt->execute()){
  echo '<div class="alert ok">Registro exitoso </div>';
  echo '<p>Nombre: <strong>'.h($nombre).'</strong><br>Email: <strong>'.h($email).'</strong><br>Edad: <strong>'.h((string)$edad).'</strong></p>';
  echo '<a class="btn btn-primary" href="formulario.html">Registrar otro</a> ';
  echo '<a class="btn btn-secondary" href="mostrar_datos.php">Ver registros</a>';
}else{
  echo '<div class="alert err">Error al guardar: '.h($stmt->error).'</div>';
}
$stmt->close(); 
$mysqli->close();
?>
</div>
</body>
</html>
