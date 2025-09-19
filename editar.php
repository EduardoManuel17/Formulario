<?php
// editar.php
header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Editar Usuario</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container">
<?php
$mysqli = new mysqli('localhost','root','','formulario_db');
if ($mysqli->connect_error) die('Conexion fallida: '.$mysqli->connect_error);
$mysqli->set_charset('utf8mb4');

function h($s){ return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
// POST: procesar edicion
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
  $nombre = trim($_POST['nombre'] ?? '');
  $email  = trim($_POST['email'] ?? '');
  $edad   = trim($_POST['edad'] ?? '');
// Validar
  $errs=[];
  if ($id<=0) $errs[]='ID invalido.';
  if ($nombre==='') $errs[]='El nombre es obligatorio.';
  if (!filter_var($email,FILTER_VALIDATE_EMAIL)) $errs[]='Email invalido.';
  if ($edad==='' || !ctype_digit($edad) || (int)$edad<0) $errs[]='La edad debe ser un entero positivo.';
// Si hay errores, mostrarlos
  if ($errs){
    echo '<div class="alert err"><ul>'; 
    foreach($errs as $e) echo '<li>'.h($e).'</li>'; 
    echo '</ul></div>';
  } else {
    $edad=(int)$edad;
    $stmt=$mysqli->prepare('UPDATE usuarios SET nombre=?, email=?, edad=? WHERE id=?');
    $stmt->bind_param('ssii',$nombre,$email,$edad,$id);
    if($stmt->execute()){
      echo '<div class="alert ok">Usuario actualizado.</div>';
      echo '<a class="btn btn-secondary" href="mostrar_datos.php">Volver a la lista</a>';
      echo '</div></body></html>'; 
      exit;
    } else {
      echo '<div class="alert err">Error al actualizar: '.h($stmt->error).'</div>';
    }
    $stmt->close();
  }
}

// GET: mostrar formulario
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id<=0) { echo '<div class="alert err">ID no valido.</div></div></body></html>'; exit; }

$stmt=$mysqli->prepare('SELECT id,nombre,email,edad FROM usuarios WHERE id=?');
$stmt->bind_param('i',$id);
$stmt->execute();
$res=$stmt->get_result();
$u=$res->fetch_assoc();
$stmt->close();
// Si no existe
if(!$u){ echo '<div class="alert err">Usuario no encontrado.</div></div></body></html>'; exit; }
?>
<h1>Editar Usuario</h1>
<form method="POST" action="editar.php" novalidate>
  <input type="hidden" name="id" value="<?=h($u['id'])?>">
  <label>Nombre</label>
  <input type="text" name="nombre" value="<?=h($u['nombre'])?>" required>

  <label>Email</label>
  <input type="email" name="email" value="<?=h($u['email'])?>" required>

  <label>Edad</label>
  <input type="number" name="edad" min="0" step="1" value="<?=h($u['edad'])?>" required>

  <div style="margin-top:12px">
    <button type="submit" class="btn-primary">Guardar cambios</button>
    <a class="btn btn-secondary" href="mostrar_datos.php">Cancelar</a>
  </div>
</form>
</div>
</body>
</html>
