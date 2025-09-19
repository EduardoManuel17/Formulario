<?php
// eliminar.php
header('Content-Type: text/html; charset=UTF-8');
function h($s){ return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
// Conectar a DB
$mysqli = new mysqli('localhost','root','','formulario_db');
if ($mysqli->connect_error) die('Conexion fallida: '.$mysqli->connect_error);
$mysqli->set_charset('utf8mb4');
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Eliminar Usuario</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container">
<?php
if ($_SERVER['REQUEST_METHOD']==='POST'){
  $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
  if ($id>0){
    $stmt=$mysqli->prepare('DELETE FROM usuarios WHERE id=?');
    $stmt->bind_param('i',$id);
    if($stmt->execute()){
      echo '<div class="alert ok">Usuario eliminado correctamente.</div>';
      echo '<a class="btn btn-secondary" href="mostrar_datos.php">Volver a la lista</a>';
      echo '</div></body></html>'; exit;
    } else {
      echo '<div class="alert err">Error al eliminar: '.h($stmt->error).'</div>';
    }
    $stmt->close();
  } else {
    echo '<div class="alert err">ID invalido.</div>';
  }
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id<=0){ echo '<div class="alert err">ID no valido.</div></div></body></html>'; exit; }

$stmt=$mysqli->prepare('SELECT id,nombre FROM usuarios WHERE id=?');
$stmt->bind_param('i',$id);
$stmt->execute();
$res=$stmt->get_result();
$u=$res->fetch_assoc();
$stmt->close();

if(!$u){ echo '<div class="alert err">Usuario no encontrado.</div></div></body></html>'; exit; }
?>
  <h1>Eliminar Usuario</h1>
  <div class="alert err">
    <p><strong>Atencion:</strong> Esta accion no se puede deshacer.</p>
  </div>
  <p>¿Seguro que deseas eliminar a <strong><?=h($u['nombre'])?></strong> (ID <?=h($u['id'])?>)?</p>
  <form method="POST" action="eliminar.php">
    <input type="hidden" name="id" value="<?=h($u['id'])?>">
    <button type="submit" class="btn btn-delete">Si, eliminar</button>
    <a class="btn btn-secondary" href="mostrar_datos.php">Cancelar</a>
  </form>
</div>
</body>
</html>
