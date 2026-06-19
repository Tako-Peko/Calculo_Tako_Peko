<?php
// Inicializamos la sesión obligatoriamente si vas a usar $_SESSION para validar datos
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require 'conexion.php';

/* ==========================================================================
   GUARDAR COTIZACIÓN (PROCESAMIENTO DE DATOS)
   ========================================================================== */
$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['nombre_completo'])) {

    try {
        $sql = "INSERT INTO solicitudes_cotizacion (
            nombre_completo, rfc, curp, nacionalidad, correo_electronico,
            estado_civil, antiguedad_empleo, cargo_desempena, fecha_nacimiento, sexo,
            domicilio_particular, colonia, municipio_alcaldia, codigo_postal,
            habita_en_casa, antiguedad_domicilio, telefono_casa, telefono_celular,
            pago_renta, pago_hipoteca, pago_otras_deudas,
            auto_propio, valor_estimado_autos, valor_estimado_inmuebles,
            institucion_bancaria, numero_cuenta, credito_o_tarjeta, comentarios,
            monto, plazo, pagos,
            nombre_dependiente, rfc_dependiente, telefono_dependiente, parentesco
        ) VALUES (
            :nombre_completo, :rfc, :curp, :nacionalidad, :correo_electronico,
            :estado_civil, :antiguedad_empleo, :cargo_desempena, :fecha_nacimiento, :sexo,
            :domicilio_particular, :colonia, :municipio_alcaldia, :codigo_postal,
            :habita_en_casa, :antiguedad_domicilio, :telefono_casa, :telefono_celular,
            :pago_renta, :pago_hipoteca, :pago_otras_deudas,
            :auto_propio, :valor_estimado_autos, :valor_estimado_inmuebles,
            :institucion_bancaria, :numero_cuenta, :credito_o_tarjeta, :comentarios,
            :monto, :plazo, :pagos,
            :nombre_dependiente, :rfc_dependiente, :telefono_dependiente, :parentesco
        )";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nombre_completo' => $_POST['nombre_completo'],
            ':rfc' => $_POST['rfc'],
            ':curp' => $_POST['curp'],
            ':nacionalidad' => !empty($_POST['nacionalidad']) ? $_POST['nacionalidad'] : null,
            ':correo_electronico' => !empty($_POST['correo_electronico']) ? $_POST['correo_electronico'] : null,
            ':estado_civil' => $_POST['estado_civil'],
            ':antiguedad_empleo' => !empty($_POST['antiguedad_empleo']) ? $_POST['antiguedad_empleo'] : null,
            ':cargo_desempena' => !empty($_POST['cargo_desempena']) ? $_POST['cargo_desempena'] : null,
            ':fecha_nacimiento' => !empty($_POST['fecha_nacimiento']) ? $_POST['fecha_nacimiento'] : null,
            // Corregido: Si no hay sesión activa de sexo, toma el POST del formulario sin arrojar error
            ':sexo' => $_POST['sexo'] ?? ($_SESSION['sexo'] ?? 'Prefiero no decirlo'),

            ':domicilio_particular' => !empty($_POST['domicilio_particular']) ? $_POST['domicilio_particular'] : null,
            ':colonia' => !empty($_POST['colonia']) ? $_POST['colonia'] : null,
            ':municipio_alcaldia' => !empty($_POST['municipio_alcaldia']) ? $_POST['municipio_alcaldia'] : null,
            ':codigo_postal' => !empty($_POST['codigo_postal']) ? $_POST['codigo_postal'] : null,

            ':habita_en_casa' => $_POST['habita_en_casa'],
            ':antiguedad_domicilio' => !empty($_POST['antiguedad_domicilio']) ? $_POST['antiguedad_domicilio'] : null,
            ':telefono_casa' => !empty($_POST['telefono_casa']) ? $_POST['telefono_casa'] : null,
            ':telefono_celular' => !empty($_POST['telefono_celular']) ? $_POST['telefono_celular'] : null,

            ':pago_renta' => !empty($_POST['pago_renta']) ? $_POST['pago_renta'] : 0.00,
            ':pago_hipoteca' => !empty($_POST['pago_hipoteca']) ? $_POST['pago_hipoteca'] : 0.00,
            ':pago_otras_deudas' => !empty($_POST['pago_otras_deudas']) ? $_POST['pago_otras_deudas'] : 0.00,

            ':auto_propio' => $_POST['auto_propio'],
            ':valor_estimado_autos' => !empty($_POST['valor_estimado_autos']) ? $_POST['valor_estimado_autos'] : 0.00,
            ':valor_estimado_inmuebles' => !empty($_POST['valor_estimado_inmuebles']) ? $_POST['valor_estimado_inmuebles'] : 0.00,

            ':institucion_bancaria' => !empty($_POST['institucion_bancaria']) ? $_POST['institucion_bancaria'] : null,
            ':numero_cuenta' => !empty($_POST['numero_cuenta']) ? $_POST['numero_cuenta'] : null,
            ':credito_o_tarjeta' => $_POST['credito_o_tarjeta'],
            ':comentarios' => !empty($_POST['comentarios']) ? $_POST['comentarios'] : null,

            ':monto' => !empty($_POST['monto']) ? $_POST['monto'] : 0.00,
            ':plazo' => !empty($_POST['plazo']) ? $_POST['plazo'] : 0,
            ':pagos' => !empty($_POST['pagos']) ? $_POST['pagos'] : 0.00,

            ':nombre_dependiente'   => !empty($_POST['nombre_dependiente']) ? $_POST['nombre_dependiente'] : null,
            ':rfc_dependiente'      => !empty($_POST['rfc_dependiente']) ? $_POST['rfc_dependiente'] : null,
            ':telefono_dependiente' => !empty($_POST['telefono_dependiente']) ? $_POST['telefono_dependiente'] : null,
            ':parentesco'           => !empty($_POST['parentesco']) ? $_POST['parentesco'] : null
        ]);

        $mensaje = "¡Solicitud guardada correctamente en el sistema!";

        // Script opcional para limpiar el formulario visual tras el éxito
        echo "<script>
                alert('".$mensaje."');
                window.location.href = 'formulario.html';
              </script>";
        exit;

    } catch (PDOException $e) {
        $mensaje = "Error al intentar guardar los datos: " . $e->getMessage();
    }
}

/* ==========================================================================
   DATOS DEL PRÉSTAMO (MEMORIA DE LA CALCULADORA)
   ========================================================================== */
$monto = $_POST['monto'] ?? '';
$plazo = $_POST['plazo'] ?? '';
$pagos = $_POST['pagos'] ?? '';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado y Solicitud de Cotización</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
        .card-formulario { background: white; padding: 35px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border: 1px solid #eef0f2; }
        h5 { color: #495057; font-weight: 600; margin-top: 25px; margin-bottom: 15px; border-bottom: 2px solid #f1f3f5; padding-bottom: 5px; }
    </style>
</head>
<body>

<div class="container mt-5 mb-5" style="max-width: 750px;">
    <div class="card-formulario">

        <h3 class="text-primary mb-4">Resultado del Préstamo</h3>

        <div class="row">
            <div class="col-md-4 mb-2">
                <label class="form-label text-muted small fw-bold">MONTO SOLICITADO</label>
                <input class="form-control bg-light" value="<?php echo htmlspecialchars($monto); ?>" readonly>
            </div>
            <div class="col-md-4 mb-2">
                <label class="form-label text-muted small fw-bold">PLAZO SELECCIONADO</label>
                <input class="form-control bg-light" value="<?php echo htmlspecialchars($plazo); ?> meses" readonly>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label text-muted small fw-bold">PAGO MENSUAL ESTIMADO</label>
                <input class="form-control bg-light fw-bold text-success" value="$<?php echo htmlspecialchars($pagos); ?>" readonly>
            </div>
        </div>

        <?php if (!empty($mensaje)): ?>
            <div class="alert alert-info mt-2 text-center fw-bold">
                <?php echo $mensaje; ?>
            </div>
        <?php endif; ?>

        <hr class="my-4">

        <h3 class="mb-4">Expediente de Solicitud de Cotización</h3>

        <form method="POST" action="informacion.php">
            
            <input type="hidden" name="monto" value="<?php echo htmlspecialchars($monto); ?>">
            <input type="hidden" name="plazo" value="<?php echo htmlspecialchars($plazo); ?>">
            <input type="hidden" name="pagos" value="<?php echo htmlspecialchars($pagos); ?>">

            <h5>Información personal</h5>
            <div class="row">
                <div class="col-md-10 mb-2">
                    <input class="form-control" name="nombre_completo" placeholder="Nombre completo" required>
                </div>
                <div class="col-md-2 mb-2">
                    <select class="form-select" name="sexo" required>
                        <option value="">Sexo</option>
                        <option value="Masculino">Masculino</option>
                        <option value="Femenino">Femenino</option>
                        <option value="Otro">Otro</option>
                        <option value="Prefiero no decirlo">N/P</option>
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-2">
                    <input class="form-control" name="rfc" placeholder="RFC" maxlength="13" required>
                </div>
                <div class="col-md-6 mb-2">
                    <input class="form-control" name="curp" placeholder="CURP" maxlength="18" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-2">
                    <input class="form-control" name="nacionalidad" placeholder="Nacionalidad">
                </div>
                <div class="col-md-4 mb-2">
                    <input type="email" class="form-control" name="correo_electronico" placeholder="Correo electrónico">
                </div>
                <div class="col-md-4 mb-2">
                    <select class="form-select" name="estado_civil" required>
                        <option value="">Estado civil</option>
                        <option value="Soltero/a">Soltero/a</option>
                        <option value="Casado/a">Casado/a</option>
                        <option value="Divorciado/a">Divorciado/a</option>
                        <option value="Viudo/a">Viudo/a</option>
                        <option value="Unión Libre">Unión Libre</option>
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="col-md-5 mb-2">
                    <input class="form-control" name="antiguedad_empleo" placeholder="Antigüedad en empleo">
                </div>
                <div class="col-md-4 mb-2">
                    <input class="form-control" name="cargo_desempena" placeholder="Cargo que desempeña">
                </div>
                <div class="col-md-3 mb-3">
                    <input type="date" class="form-control" name="fecha_nacimiento" title="Fecha de Nacimiento">
                </div>
            </div>

            <h5>Dirección y Vivienda</h5>
            <div class="row">
                <div class="col-md-8 mb-2">
                    <input class="form-control" name="domicilio_particular" placeholder="Domicilio particular (Calle y Número)">
                </div>
                <div class="col-md-4 mb-2">
                    <input class="form-control" name="colonia" placeholder="Colonia">
                </div>
            </div>

            <div class="row">
                <div class="col-md-5 mb-2">
                    <input class="form-control" name="municipio_alcaldia" placeholder="Municipio / Alcaldía">
                </div>
                <div class="col-md-3 mb-2">
                    <input class="form-control" name="codigo_postal" placeholder="C.P.">
                </div>
                <div class="col-md-4 mb-2">
                    <select class="form-select" name="habita_en_casa" required>
                        <option value="">Tipo de vivienda</option>
                        <option value="Propia">Propia</option>
                        <option value="Rentada">Rentada</option>
                        <option value="Pagando Hipoteca">Pagando Hipoteca</option>
                        <option value="Prestada/Familiares">Prestada/Familiares</option>
                        <option value="Otra">Otra</option>
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <input class="form-control" name="antiguedad_domicilio" placeholder="Antigüedad domicilio">
                </div>
                <div class="col-md-4 mb-3">
                    <input type="tel" class="form-control" name="telefono_casa" placeholder="Teléfono casa">
                </div>
                <div class="col-md-4 mb-3">
                    <input type="tel" class="form-control" name="telefono_celular" placeholder="Teléfono celular">
                </div>
            </div>

            <h5>Datos del Dependiente Económico</h5>
            <div class="row">
                <div class="col-md-8 mb-2">
                    <input class="form-control" name="nombre_dependiente" placeholder="Nombre completo del dependiente">
                </div>
                <div class="col-md-4 mb-2">
                    <input class="form-control" name="rfc_dependiente" placeholder="RFC del dependiente" maxlength="13">
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <input type="tel" class="form-control" name="telefono_dependiente" placeholder="Teléfono del dependiente">
                </div>
                <div class="col-md-6 mb-3">
                    <input class="form-control" name="parentesco" placeholder="Parentesco (Ej. Hijo, Cónyuge, Madre)">
                </div>
            </div>

            <h5>Finanzas</h5>
            <div class="row">
                <div class="col-md-4 mb-2">
                    <input type="number" step="0.01" class="form-control" name="pago_renta" placeholder="Pago renta mensual">
                </div>
                <div class="col-md-4 mb-2">
                    <input type="number" step="0.01" class="form-control" name="pago_hipoteca" placeholder="Pago hipoteca mensual">
                </div>
                <div class="col-md-4 mb-2">
                    <input type="number" step="0.01" class="form-control" name="pago_otras_deudas" placeholder="Otras deudas">
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <select class="form-select" name="auto_propio" required>
                        <option value="">¿Auto propio?</option>
                        <option value="Sí">Sí</option>
                        <option value="No">No</option>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <input type="number" step="0.01" class="form-control" name="valor_estimado_autos" placeholder="Valor est. autos">
                </div>
                <div class="col-md-4 mb-3">
                    <input type="number" step="0.01" class="form-control" name="valor_estimado_inmuebles" placeholder="Valor est. inmuebles">
                </div>
            </div>

            <h5>Historial Bancario</h5>
            <div class="row">
                <div class="col-md-4 mb-2">
                    <input class="form-control" name="institucion_bancaria" placeholder="Institución Bancaria">
                </div>
                <div class="col-md-4 mb-2">
                    <input class="form-control" name="numero_cuenta" placeholder="Número de cuenta / Tarjeta">
                </div>
                <div class="col-md-4 mb-3">
                    <select class="form-select" name="credito_o_tarjeta" required>
                        <option value="">Tipo de producto</option>
                        <option value="Crédito Automotriz">Crédito Automotriz</option>
                        <option value="Crédito Hipotecario">Crédito Hipotecario</option>
                        <option value="Préstamo Personal">Préstamo Personal</option>
                        <option value="Tarjeta de Crédito">Tarjeta de Crédito</option>
                        <option value="Tarjeta de Débito">Tarjeta de Débito</option>
                        <option value="Otro">Otro</option>
                    </select>
                </div>
            </div>

            <textarea class="form-control mb-4" name="comentarios" rows="3" placeholder="Comentarios adicionales u observaciones generales..."></textarea>

            <button class="btn btn-primary w-100 btn-lg shadow-sm" type="submit">
                Enviar y Registrar Solicitud Completa
            </button>

        </form>
    </div>
</div>

</body>
</html>