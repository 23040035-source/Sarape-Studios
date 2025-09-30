<?php
$archivoDB = __DIR__ . '/empresadb.sqlite';
$pdo = new PDO("sqlite:$archivoDB");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$pdo->exec("
CREATE TABLE IF NOT EXISTS clientes (
    id_cliente INTEGER PRIMARY KEY AUTOINCREMENT,
    nombre TEXT NOT NULL,
    correo TEXT UNIQUE NOT NULL,
    ciudad TEXT NOT NULL,
    compras REAL NOT NULL
);
");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $ciudad = $_POST['ciudad'];
    $boleto = $_POST['boleto'];

    try {
        $stmtInsert = $pdo->prepare("
            INSERT INTO clientes (nombre, correo, ciudad, compras) 
            VALUES (:nombre, :correo, :ciudad, :compras)
        ");
        $stmtInsert->execute([
            ':nombre' => $nombre,
            ':correo' => $correo,
            ':ciudad' => $ciudad,
            ':compras' => $boleto
        ]);
        header("Location: ".$_SERVER['PHP_SELF']."?compra=ok");
        exit;
    } catch (PDOException $e) {
        echo "<script>alert('Error: el correo ya está registrado');</script>";
    }
}

$stmt = $pdo->query("SELECT * FROM clientes ORDER BY id_cliente ASC");
$clientes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sarape Studios</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f9fafb; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; padding-top: 100px; }
        .navbar { background: linear-gradient(90deg, #ff7f50, #ff4500); }
        .navbar-brand { font-weight: bold; color: white !important; }
        .nav-link { color: white !important; }
        .nav-link:hover { color: #ffe4b5 !important; }
        .content { margin: 30px auto; max-width: 1100px; }
        table { background: white; border-radius: 10px; overflow: hidden; }
        th { background-color: #ff7f50 !important; color: white; }
        .card { border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        .btn-custom { background: #ff4500; color: white; border-radius: 8px; }
        .btn-custom:hover { background: #e03e00; }
        .hero { background: #fff3e6; padding: 50px 20px; border-radius: 15px; text-align: center; margin-top: 20px; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg fixed-top">
  <div class="container-fluid">
    <a class="navbar-brand d-flex align-items-center" href="#inicio">
      <img src="images/sarape_studios_logo.png" alt="Logo Sarape Studios" width="70" height="70" class="me-2">
      Sarape Studios
    </a>
    <button class="navbar-toggler text-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="#inicio">Inicio</a></li>
        <li class="nav-item"><a class="nav-link" href="#comprar">Comprar</a></li>
        <li class="nav-item"><a class="nav-link" href="#clientes">Clientes</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="content">

    <section id="inicio" class="hero">
        <h2>Bienvenido a Sarape Studios 🎉</h2>
        <p class="lead">
            Nos especializamos en crear <strong>paquetes para festivales</strong> 
            en la ciudad de <strong>Saltillo, Coahuila</strong>.  
            Nuestro objetivo es ofrecer experiencias únicas que combinan música, cultura y diversión.
        </p>
    </section>

    <section id="comprar" class="mt-5">
        <div class="card p-4 mb-4">
            <h3 class="mb-3 text-center">🎟️ Comprar Boletos</h3>
            <form method="POST">
                <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre del Cliente</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Escribe tu nombre" required>
                </div>
                <div class="mb-3">
                    <label for="correo" class="form-label">Correo</label>
                    <input type="email" class="form-control" id="correo" name="correo" placeholder="correo@ejemplo.com" required>
                </div>
                <div class="mb-3">
                    <label for="ciudad" class="form-label">Ciudad</label>
                    <select class="form-select" id="ciudad" name="ciudad" required>
                        <option value="" disabled selected>Selecciona tu ciudad</option>
                        <option value="Saltillo">Saltillo</option>
                        <option value="Monterrey">Monterrey</option>
                        <option value="Guadalajara">Guadalajara</option>
                        <option value="Ciudad de México">Ciudad de México</option>
                        <option value="Puebla">Puebla</option>
                        <option value="Cancún">Cancún</option>
                        <option value="Querétaro">Querétaro</option>
                        <option value="León">León</option>
                        <option value="Tijuana">Tijuana</option>
                        <option value="Mérida">Mérida</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="boleto" class="form-label">Selecciona tu boleto</label>
                    <select class="form-select" id="boleto" name="boleto">
                        <option value="300">Boleto Básico - $300</option>
                        <option value="700">Boleto Premium - $700</option>
                        <option value="1200">Boleto VIP - $1200</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-custom w-100">Comprar Ahora</button>
            </form>

            <?php
            if (isset($_GET['compra']) && $_GET['compra'] === 'ok') {
                echo "<script>alert('Gracias por tu compra');</script>";
            }
            ?>
        </div>
    </section>

    <section id="clientes" class="mt-5">
        <div class="card p-4">
            <h3 class="mb-3 text-center">📋 Lista de Clientes</h3>
            <div class="table-responsive">
                <table class="table table-bordered table-hover text-center align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Correo</th>
                            <th>Ciudad</th>
                            <th>Compras</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($clientes as $cliente): ?>
                            <tr>
                                <td><?= htmlspecialchars($cliente['id_cliente']) ?></td>
                                <td><?= htmlspecialchars($cliente['nombre']) ?></td>
                                <td><?= htmlspecialchars($cliente['correo']) ?></td>
                                <td><?= htmlspecialchars($cliente['ciudad']) ?></td>
                                <td>$<?= number_format($cliente['compras'], 2) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
