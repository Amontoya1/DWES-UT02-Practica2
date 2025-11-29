<?php
/*
// Array indexado
$frontend= ["React", "Vue", "Angular"];

// Array asociativo
$persona = [
    "nombre" => "Andrea",
    "edad" => 49,
];

// Array multidimensional

$personas = [
    "p1" => [
        "nombre" => "Ana",
        "edad" => 30
    ],
    "p2" => [
        "nombre" => "Juan",
        "edad" => 25
    ]  
];
*/

$socios = [
    1 => [
        "id" => 1,
        "nombre" => "Andrea",
        "apellidos" => "Montoya Ruiz",
        "dni" => "12345678A",
        "email" => "andreamontoya@example.com",
        "telefono" => "654123987",

        // Pagos del año actual
        "pagos" => [
            "2024-01" => ["mes" => "Enero", "importe" => 20, "estado" => "Pagado", "fecha" => "2024-01-03"],
            "2024-02" => ["mes" => "Febrero", "importe" => 20, "estado" => "Pagado", "fecha" => "2024-02-05"],
            "2024-03" => ["mes" => "Marzo", "importe" => 20, "estado" => "Pendiente", "fecha" => null],
            "2024-04" => ["mes" => "Abril", "importe" => 20, "estado" => "Pagado", "fecha" => "2024-04-01"],
            "2024-05" => ["mes" => "Mayo", "importe" => 20, "estado" => "Pendiente", "fecha" => null],
            "2024-06" => ["mes" => "Junio", "importe" => 20, "estado" => "Pagado", "fecha" => "2024-06-02"],
            "2024-07" => ["mes" => "Julio", "importe" => 20, "estado" => "Pagado", "fecha" => "2024-07-04"],
            "2024-08" => ["mes" => "Agosto", "importe" => 20, "estado" => "Pagado", "fecha" => "2024-08-07"],
            "2024-09" => ["mes" => "Septiembre", "importe" => 20, "estado" => "Pendiente", "fecha" => null],
            "2024-10" => ["mes" => "Octubre", "importe" => 20, "estado" => "Pagado", "fecha" => "2024-10-01"],
            "2024-11" => ["mes" => "Noviembre", "importe" => 20, "estado" => "Pagado", "fecha" => "2024-11-05"],
            "2024-12" => ["mes" => "Diciembre", "importe" => 20, "estado" => "Pendiente", "fecha" => null],
        ]
    ]
];

// Seleccionamos un socio concreto (ejemplo: id = 1)
$socio = $socios[1];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Pagos del socio</title>
    <style>
        table {
            border-collapse: collapse;
            width: 600px;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #777;
            padding: 8px;
            text-align: center;
        }
        .pendiente {
            background-color: #ffb3b3;
            color: #900;
            font-weight: bold;
        }
    </style>
</head>
<body>

<h1>Datos del socio</h1>
<p><strong>Nombre:</strong> <?= $socio["nombre"] . " " . $socio["apellidos"] ?></p>
<p><strong>DNI:</strong> <?= $socio["dni"] ?></p>
<p><strong>Email:</strong> <?= $socio["email"] ?></p>
<p><strong>Teléfono:</strong> <?= $socio["telefono"] ?></p>

<h2>Pagos del año 2024</h2>

<table>
    <tr>
        <th>Mes</th>
        <th>Importe (€)</th>
        <th>Estado</th>
        <th>Fecha de pago</th>
    </tr>

    <?php
    $totalPagado = 0;

    foreach ($socio["pagos"] as $claveMes => $pago) {

        // Aplicar estilo si está pendiente
        $clase = ($pago["estado"] === "Pendiente") ? "pendiente" : "";

        echo "<tr class='$clase'>";
        echo "<td>{$pago['mes']}</td>";
        echo "<td>{$pago['importe']}</td>";
        echo "<td>{$pago['estado']}</td>";
        echo "<td>" . ($pago["fecha"] ?? "-") . "</td>";
        echo "</tr>";

        // Acumular total pagado únicamente si está pagado
        if ($pago["estado"] === "Pagado") {
            $totalPagado += $pago["importe"];
        }
    }
    ?>

    <tr>
        <th colspan="3">Total abonado</th>
        <th><?= $totalPagado ?> €</th>
    </tr>
</table>

</body>
</html>
