<?php
require 'conexion.php';

$mensaje = '';
$error   = '';
$pg      = null;

try {
    $pg = conectarPostgres();

    // Formulario: registrar un usuario nuevo en PostgreSQL
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nombre = trim($_POST['nombre'] ?? '');
        $email  = trim($_POST['email'] ?? '');
        $pais   = trim($_POST['pais'] ?? '');
        if ($nombre === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Escribe un nombre y un correo válido.';
        } else {
            try {
                $st = $pg->prepare('INSERT INTO usuarios (nombre, email, pais) VALUES (?, ?, ?)');
                $st->execute([$nombre, $email, $pais ?: null]);
                $mensaje = "Usuario «{$nombre}» registrado en PostgreSQL.";
            } catch (PDOException $ex) {
                $error = 'Ese correo ya está registrado.';
            }
        }
    }

    $conteos = [];
    foreach (['usuarios', 'categorias', 'juegos', 'compras'] as $t) {
        $conteos[$t] = $pg->query("SELECT COUNT(*) FROM $t")->fetchColumn();
    }
    $juegos = $pg->query(
        'SELECT j.titulo, c.nombre AS categoria, j.precio, j.fecha_lanzamiento
           FROM juegos j JOIN categorias c ON c.id = j.categoria_id
          ORDER BY j.titulo')->fetchAll();
    $compras = $pg->query(
        'SELECT u.nombre AS usuario, j.titulo AS juego, co.monto, co.fecha
           FROM compras co
           JOIN usuarios u ON u.id = co.usuario_id
           JOIN juegos   j ON j.id = co.juego_id
          ORDER BY co.fecha DESC')->fetchAll();
    $usuarios = $pg->query('SELECT nombre, email, pais, fecha_registro FROM usuarios ORDER BY id DESC')->fetchAll();
} catch (PDOException $ex) {
    $error = 'No se pudo conectar a PostgreSQL: ' . $ex->getMessage();
}

// Estado de MySQL (solo para mostrar que también está conectado)
try {
    $my = conectarMysql();
    $mysqlEstado = 'Conectado · ' . $my->query('SELECT COUNT(*) FROM juegos')->fetchColumn() . ' juegos';
    $mysqlOk = true;
} catch (PDOException $ex) {
    $mysqlEstado = 'Sin conexión';
    $mysqlOk = false;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Tienda de Videojuegos · Sistemas Distribuidos</title>
<style>
  :root { --rojo:#B04A44; --tinte:#FBEDEC; --texto:#1F2933; --gris:#5B6573; --borde:#E2E5EA; }
  * { box-sizing:border-box; }
  body { margin:0; font-family:system-ui, Segoe UI, Arial, sans-serif; color:var(--texto); background:#F7F8FA; }
  header { background:var(--rojo); color:#fff; padding:22px 32px; }
  header h1 { margin:0; font-size:24px; }
  header p { margin:4px 0 0; opacity:.9; font-size:14px; }
  main { max-width:1100px; margin:0 auto; padding:24px 16px 48px; }
  .estado { display:flex; gap:12px; flex-wrap:wrap; margin-bottom:20px; font-size:14px; }
  .pill { background:#fff; border:1px solid var(--borde); border-radius:999px; padding:6px 14px; }
  .ok::before { content:"● "; color:#1E7F45; } .no::before { content:"● "; color:var(--rojo); }
  .tarjetas { display:grid; grid-template-columns:repeat(auto-fit,minmax(160px,1fr)); gap:12px; margin-bottom:24px; }
  .tarjeta { background:#fff; border:1px solid var(--borde); border-top:4px solid var(--rojo); border-radius:8px; padding:14px 16px; }
  .tarjeta b { display:block; font-size:28px; }
  .tarjeta span { color:var(--gris); font-size:13px; text-transform:capitalize; }
  section { background:#fff; border:1px solid var(--borde); border-radius:8px; padding:18px 20px; margin-bottom:20px; }
  h2 { margin:0 0 12px; font-size:18px; color:var(--rojo); }
  table { width:100%; border-collapse:collapse; font-size:14px; }
  th { text-align:left; background:var(--tinte); padding:8px 10px; }
  td { padding:8px 10px; border-top:1px solid var(--borde); }
  .grid2 { display:grid; grid-template-columns:1fr 1fr; gap:20px; }
  @media (max-width:800px){ .grid2 { grid-template-columns:1fr; } }
  form { display:flex; gap:8px; flex-wrap:wrap; }
  input { flex:1 1 160px; padding:9px 10px; border:1px solid var(--borde); border-radius:6px; font-size:14px; }
  button { background:var(--rojo); color:#fff; border:0; border-radius:6px; padding:9px 18px; font-size:14px; cursor:pointer; }
  .msg { padding:10px 14px; border-radius:6px; margin-bottom:16px; font-size:14px; }
  .msg.bien { background:#E9F7EE; color:#1E7F45; } .msg.mal { background:var(--tinte); color:var(--rojo); }
  footer { text-align:center; color:var(--gris); font-size:12px; }
</style>
</head>
<body>
<header>
  <h1>Tienda de Videojuegos</h1>
  <p>Sistema PHP en Docker · PostgreSQL + MySQL · Sistemas Distribuidos</p>
</header>
<main>
  <div class="estado">
    <span class="pill <?= $pg ? 'ok' : 'no' ?>">PostgreSQL: <?= $pg ? 'Conectado' : 'Sin conexión' ?></span>
    <span class="pill <?= $mysqlOk ? 'ok' : 'no' ?>">MySQL: <?= e($mysqlEstado) ?></span>
    <span class="pill">Servidor: <?= e(gethostname()) ?></span>
  </div>

  <?php if ($mensaje): ?><div class="msg bien"><?= e($mensaje) ?></div><?php endif; ?>
  <?php if ($error):   ?><div class="msg mal"><?= e($error) ?></div><?php endif; ?>

  <?php if ($pg): ?>
  <div class="tarjetas">
    <?php foreach ($conteos as $tabla => $n): ?>
      <div class="tarjeta"><b><?= e($n) ?></b><span><?= e($tabla) ?></span></div>
    <?php endforeach; ?>
  </div>

  <section>
    <h2>Catálogo de juegos</h2>
    <table>
      <tr><th>Juego</th><th>Categoría</th><th>Precio</th><th>Lanzamiento</th></tr>
      <?php foreach ($juegos as $j): ?>
        <tr><td><?= e($j['titulo']) ?></td><td><?= e($j['categoria']) ?></td>
            <td><?= $j['precio'] == 0 ? 'Gratis' : '$' . e($j['precio']) ?></td><td><?= e($j['fecha_lanzamiento']) ?></td></tr>
      <?php endforeach; ?>
    </table>
  </section>

  <div class="grid2">
    <section>
      <h2>Últimas compras</h2>
      <table>
        <tr><th>Usuario</th><th>Juego</th><th>Monto</th></tr>
        <?php foreach ($compras as $c): ?>
          <tr><td><?= e($c['usuario']) ?></td><td><?= e($c['juego']) ?></td><td>$<?= e($c['monto']) ?></td></tr>
        <?php endforeach; ?>
      </table>
    </section>
    <section>
      <h2>Registrar usuario</h2>
      <form method="post">
        <input name="nombre" placeholder="Nombre" required>
        <input name="email" type="email" placeholder="Correo" required>
        <input name="pais" placeholder="País">
        <button type="submit">Guardar</button>
      </form>
      <table style="margin-top:14px">
        <tr><th>Nombre</th><th>Correo</th><th>País</th></tr>
        <?php foreach ($usuarios as $u): ?>
          <tr><td><?= e($u['nombre']) ?></td><td><?= e($u['email']) ?></td><td><?= e($u['pais']) ?></td></tr>
        <?php endforeach; ?>
      </table>
    </section>
  </div>
  <?php endif; ?>
  <footer>Contenedores: web · PostgreSQL · pgAdmin · MySQL · phpMyAdmin</footer>
</main>
</body>
</html>
