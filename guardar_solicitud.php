<?php
require 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    try {

        $sql = "INSERT INTO solicitudes_cotizacion (
            nombre_completo, rfc, curp, nacionalidad, correo_electronico,
            estado_civil, antiguedad_empleo, cargo_desempena, fecha_nacimiento, sexo,
            domicilio_particular, colonia, municipio_alcaldia, codigo_postal,
            habita_en_casa, antiguedad_domicilio, telefono_casa, telefono_celular,
            pago_renta, pago_hipoteca, pago_otras_deudas,
            auto_propio, valor_estimado_autos, valor_estimado_inmuebles,
            institucion_bancaria, numero_cuenta, credito_o_tarjeta, comentarios
        ) VALUES (
            :nombre_completo, :rfc, :curp, :nacionalidad, :correo_electronico,
            :estado_civil, :antiguedad_empleo, :cargo_desempena, :fecha_nacimiento, :sexo,
            :domicilio_particular, :colonia, :municipio_alcaldia, :codigo_postal,
            :habita_en_casa, :antiguedad_domicilio, :telefono_casa, :telefono_celular,
            :pago_renta, :pago_hipoteca, :pago_otras_deudas,
            :auto_propio, :valor_estimado_autos, :valor_estimado_inmuebles,
            :institucion_bancaria, :numero_cuenta, :credito_o_tarjeta, :comentarios
        )";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':nombre_completo' => $_POST['nombre_completo'],
            ':rfc' => $_POST['rfc'],
            ':curp' => $_POST['curp'],
            ':nacionalidad' => $_POST['nacionalidad'],
            ':correo_electronico' => $_POST['correo_electronico'],
            ':estado_civil' => $_POST['estado_civil'],
            ':antiguedad_empleo' => $_POST['antiguedad_empleo'],
            ':cargo_desempena' => $_POST['cargo_desempena'],
            ':fecha_nacimiento' => $_POST['fecha_nacimiento'],
            ':sexo' => $_POST['sexo'],

            ':domicilio_particular' => $_POST['domicilio_particular'],
            ':colonia' => $_POST['colonia'],
            ':municipio_alcaldia' => $_POST['municipio_alcaldia'],
            ':codigo_postal' => $_POST['codigo_postal'],

            ':habita_en_casa' => $_POST['habita_en_casa'],
            ':antiguedad_domicilio' => $_POST['antiguedad_domicilio'],
            ':telefono_casa' => $_POST['telefono_casa'],
            ':telefono_celular' => $_POST['telefono_celular'],

            ':pago_renta' => $_POST['pago_renta'],
            ':pago_hipoteca' => $_POST['pago_hipoteca'],
            ':pago_otras_deudas' => $_POST['pago_otras_deudas'],

            ':auto_propio' => $_POST['auto_propio'],
            ':valor_estimado_autos' => $_POST['valor_estimado_autos'],
            ':valor_estimado_inmuebles' => $_POST['valor_estimado_inmuebles'],

            ':institucion_bancaria' => $_POST['institucion_bancaria'],
            ':numero_cuenta' => $_POST['numero_cuenta'],
            ':credito_o_tarjeta' => $_POST['credito_o_tarjeta'],
            ':comentarios' => $_POST['comentarios']
        ]);

        echo "Solicitud guardada correctamente";

    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>