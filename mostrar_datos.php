<?php
// mostrar_datos.php
header('Content-Type: text/html; charset=UTF-8');
function h($s){ return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

$mysqli = new mysqli('localhost','root','','formulario_db');
if ($mysqli->connect_error) die('Conexion fallida: '.$mysqli->connect_error);
$mysqli->set_charset('utf8mb4');

// Parametros de paginacion
$por_pagina = 5;
$pagina = (isset($_GET['page']) && ctype_digit($_GET['page']) && (int)$_GET['page']>0) ? (int)$_GET['page'] : 1;
$offset = ($pagina - 1) * $por_pagina;

// Total de registros
$total = 0;
$resTotal = $mysqli->query('SELECT COUNT(*) AS c FROM usuarios');
if ($resTotal) { $total = (int)$resTotal->fetch_assoc()['c']; }
$paginas = max(1, (int)ceil($total / $por_pagina));

// Traer pagina actual
$stmt = $mysqli->prepare('SELECT id, nombre, email, edad FROM usuarios ORDER BY id DESC LIMIT ? OFFSET ?');
$stmt->bind_param('ii', $por_pagina, $offset);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Usuarios Registrados</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <div class="container">
    <h1>Usuarios Registrados</h1>

    <div style="margin:10px 0">
      <a class="btn btn-primary" href="formulario.html">+ Nuevo registro</a>
    </div>

    <div class="table-wrap">
      <table>
        <tr><th>ID</th><th>Nombre</th><th>Email</th><th>Edad</th><th>Acciones</th></tr>
        <?php if ($result->num_rows > 0): ?>
          <?php while($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= h($row['id']) ?></td>
              <td><?= h($row['nombre']) ?></td>
              <td><?= h($row['email']) ?></td>
              <td><?= h($row['edad']) ?></td>
              <td class="actions">
                <a class="btn btn-edit" href="editar.php?id=<?= h($row['id']) ?>">Editar</a>
                <a class="btn btn-delete" href="eliminar.php?id=<?= h($row['id']) ?>" onclick="return confirm('¿Seguro que deseas eliminar este usuario?');">Eliminar</a>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="5">No hay usuarios registrados.</td></tr>
        <?php endif; ?>
      </table>
    </div>

    <?php if ($paginas > 1): ?>
      <div class="pagination">
        <?php if ($pagina > 1): ?>
          <a href="?page=<?= ($pagina-1) ?>">Anterior</a>
        <?php endif; ?>

        <?php for ($i=1; $i<=$paginas; $i++): ?>
          <?php if ($i == $pagina): ?>
            <span class="current"><?= $i ?></span>
          <?php else: ?>
            <a href="?page=<?= $i ?>"><?= $i ?></a>
          <?php endif; ?>
        <?php endfor; ?>

        <?php if ($pagina < $paginas): ?>
          <a href="?page=<?= ($pagina+1) ?>">Siguiente</a>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </div>
</body>
</html>
<?php
$stmt->close();
$mysqli->close();
