<?php
session_start();

// 1. Validar sesión y rol de Administrador
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'Administrador') {
    header("Location: ../login.html");
    exit;
}

require '../conexion.php';

try {
    // --- ESTADÍSTICA 1: Distribución por Sexo ---
    $sql_sexo = "SELECT sexo, COUNT(*) as total FROM solicitudes_cotizacion GROUP BY sexo";
    $datos_sexo = $pdo->query($sql_sexo)->fetchAll(PDO::FETCH_ASSOC);

    // --- ESTADÍSTICA 2: ¿Tiene Auto Propio? ---
    $sql_auto = "SELECT auto_propio, COUNT(*) as total FROM solicitudes_cotizacion GROUP BY auto_propio";
    $datos_auto = $pdo->query($sql_auto)->fetchAll(PDO::FETCH_ASSOC);

    // --- ESTADÍSTICA 3: Tipos de Crédito Solicitados ---
    $sql_credito = "SELECT credito_o_tarjeta, COUNT(*) as total FROM solicitudes_cotizacion GROUP BY credito_o_tarjeta";
    $datos_credito = $pdo->query($sql_credito)->fetchAll(PDO::FETCH_ASSOC);

    // --- ESTADÍSTICA 4: Totales Generales ---
    $total_solicitudes = $pdo->query("SELECT COUNT(*) FROM solicitudes_cotizacion")->fetchColumn();
    $dinero_total = $pdo->query("SELECT SUM(monto) FROM solicitudes_cotizacion")->fetchColumn() ?? 0;

} catch (PDOException $e) {
    die("Error al cargar las estadísticas: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración - Estadísticas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI', sans-serif; }
        .sidebar { background: #212529; color: white; min-height: 100vh; }
        .card-grafico { background: white; border-radius: 8px; padding: 20px; margin-bottom: 20px; border: 1px solid #eee; box-shadow: 0 4px 6px rgba(0,0,0,0.02); }
        .badge-admin { background: #28a745; padding: 5px 10px; border-radius: 4px; font-size: 0.85em; display: inline-block; }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        
        <div class="col-md-3 col-lg-2 sidebar p-3 d-flex flex-column justify-content-between">
            <div>
                <h4 class="text-center mb-4">Financiera Admin</h4>
                <hr class="bg-light">
                <p class="mb-1 text-muted small">CONECTADO COMO:</p>
                <p class="mb-3"><strong><?php echo htmlspecialchars($_SESSION['usuario']); ?></strong></p>
                <span class="badge-admin">✓ <?php echo $_SESSION['rol']; ?></span>
            </div>
            <a href="../logout.php" class="btn btn-danger btn-sm w-100">Cerrar sesión</a>
        </div>

        <div class="col-md-9 col-lg-10 p-4">
            <h2>Métricas Globales de Cotizaciones</h2>
            
            <div class="row my-4">
                <div class="col-md-6">
                    <div class="bg-white p-3 rounded border text-center shadow-sm">
                        <span class="text-muted small d-block">Total Solicitudes</span>
                        <h3 class="text-primary fw-bold m-0"><?php echo $total_solicitudes; ?></h3>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="bg-white p-3 rounded border text-center shadow-sm">
                        <span class="text-muted small d-block">Monto Financiado Total</span>
                        <h3 class="text-success fw-bold m-0">$<?php echo number_format($dinero_total, 2); ?></h3>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 col-lg-4">
                    <div class="card-grafico">
                        <h5 class="text-center mb-3">Distribución por Sexo</h5>
                        <div style="max-height: 220px; position: relative;">
                            <canvas id="graficoSexo"></canvas>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="card-grafico">
                        <h5 class="text-center mb-3">¿Tiene Auto Propio?</h5>
                        <div style="max-height: 220px; position: relative;">
                            <canvas id="graficoAuto"></canvas>
                        </div>
                    </div>
                </div>

                <div class="col-md-12 col-lg-4">
                    <div class="card-grafico">
                        <h5 class="text-center mb-3">Tipos de Crédito Solicitados</h5>
                        <div style="max-height: 220px; position: relative;">
                            <canvas id="graficoCredito"></canvas>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    // Pasar los datos de PHP a JavaScript de forma segura
    const datosSexo = <?php echo json_encode($datos_sexo); ?>;
    const datosAuto = <?php echo json_encode($datos_auto); ?>;
    const datosCredito = <?php echo json_encode($datos_credito); ?>;

    // 1. Gráfico de Pastel - Sexo
    new Chart(document.getElementById('graficoSexo').getContext('2d'), {
        type: 'pie',
        data: {
            labels: datosSexo.map(item => item.sexo),
            datasets: [{
                data: datosSexo.map(item => item.total),
                backgroundColor: ['#36A2EB', '#FF6384', '#FFCE56', '#4BC0C0']
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });

    // 2. Gráfico de Dona - Auto Propio
    new Chart(document.getElementById('graficoAuto').getContext('2d'), {
        type: 'doughnut',
        data: {
            labels: datosAuto.map(item => item.auto_propio === 'Sí' ? 'Con Auto' : 'Sin Auto'),
            datasets: [{
                data: datosAuto.map(item => item.total),
                backgroundColor: ['#28a745', '#dc3545']
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });

    // 3. Gráfico de Barras - Tipos de Crédito
    new Chart(document.getElementById('graficoCredito').getContext('2d'), {
        type: 'bar',
        data: {
            labels: datosCredito.map(item => item.credito_o_tarjeta),
            datasets: [{
                label: 'Cantidad',
                data: datosCredito.map(item => item.total),
                backgroundColor: '#6f42c1',
                borderRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
        }
    });
</script>
</body>
</html>