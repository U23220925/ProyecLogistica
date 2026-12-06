<?php
$host = getenv('DB_HOST') ?: 'mysql';
$db   = getenv('DB_NAME') ?: 'logistica_db';
$user = getenv('DB_USER') ?: 'developer';
$pass = getenv('DB_PASSWORD') ?: '';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Error de conexión con MySQL: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

$sql = "SELECT codigo, cliente, origen, destino, peso, costo, estado, fecha_envio FROM envios ORDER BY id ASC";
$result = $conn->query($sql);

$envios = [];
$total = 0;
$entregados = 0;
$transito = 0;
$pendientes = 0;

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $envios[] = $row;
        $total++;
        if ($row['estado'] === 'Entregado') {
            $entregados++;
        } elseif ($row['estado'] === 'En tránsito') {
            $transito++;
        } elseif ($row['estado'] === 'Pendiente') {
            $pendientes++;
        }
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consulta de Envíos - Logística Integral Perú</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f6f9; color: #333; margin: 0; padding: 30px; }
        .container { max-width: 950px; margin: auto; background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        h1 { color: #0f4c81; margin-bottom: 5px; }
        .subtitle { color: #666; margin-top: 0; margin-bottom: 20px; }
        .cards { display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px; margin-bottom: 25px; }
        .card { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 15px; text-align: center; }
        .card h3 { margin: 0; font-size: 14px; color: #64748b; }
        .card p { margin: 8px 0 0; font-size: 26px; font-weight: bold; color: #0f4c81; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #e2e8f0; }
        th { background-color: #0f4c81; color: #fff; }
        tr:hover { background-color: #f1f5f9; }
        .back { display: inline-block; margin-top: 20px; color: #0f4c81; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Logística Integral Perú</h1>
        <p class="subtitle">Sistema de gestión de envíos</p>

        <div class="cards">
            <div class="card"><h3>Total</h3><p><?php echo $total; ?></p></div>
            <div class="card"><h3>Entregados</h3><p><?php echo $entregados; ?></p></div>
            <div class="card"><h3>En tránsito</h3><p><?php echo $transito; ?></p></div>
            <div class="card"><h3>Pendientes</h3><p><?php echo $pendientes; ?></p></div>
        </div>

        <h2>Consulta de envíos</h2>
        <table>
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Cliente</th>
                    <th>Origen</th>
                    <th>Destino</th>
                    <th>Peso (kg)</th>
                    <th>Costo (S/)</th>
                    <th>Estado</th>
                    <th>Fecha</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($envios as $e): ?>
                <tr>
                    <td><?php echo htmlspecialchars($e['codigo']); ?></td>
                    <td><?php echo htmlspecialchars($e['cliente']); ?></td>
                    <td><?php echo htmlspecialchars($e['origen']); ?></td>
                    <td><?php echo htmlspecialchars($e['destino']); ?></td>
                    <td><?php echo htmlspecialchars($e['peso']); ?></td>
                    <td><?php echo htmlspecialchars($e['costo']); ?></td>
                    <td><?php echo htmlspecialchars($e['estado']); ?></td>
                    <td><?php echo htmlspecialchars($e['fecha_envio']); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <a href="index.html" class="back">← Volver al inicio</a>
    </div>
</body>
</html>
