<?php
$nombre = isset($_POST['nombre']) ? htmlspecialchars($_POST['nombre']) : null;
$edad   = isset($_POST['edad'])   ? (int) $_POST['edad'] : null;
$hobby  = isset($_POST['hobby'])  ? htmlspecialchars($_POST['hobby']) : null;

// Captura de saludo por GET (bonus de consigna)
$saludo = isset($_GET['saludo']) ? htmlspecialchars($_GET['saludo']) : null;

// Lógica para mensaje según edad
$mensajeEdad = "";
if ($edad !== null) {
    if ($edad >= 60) {
        $mensajeEdad = "Perfil Senior";
    } elseif ($edad >= 18) {
        $mensajeEdad = "Perfil Adulto";
    } else {
        $mensajeEdad = "Perfil en Desarrollo";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>El Perfilador PHP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f2f5;
            margin: 0;
            padding: 30px;
        }
        .card, .form-box {
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            max-width: 420px;
            margin: 0 auto 20px auto;
            box-shadow: 0 2px 6px rgba(0,0,0,.1);
        }
        input {
            width: 100%;
            padding: 10px;
            margin: 8px 0 16px 0;
            border: 1px solid #ccc;
            border-radius: 8px;
        }
        button {
            padding: 10px 14px;
            width: 100%;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: bold;
        }
        button:hover {
            opacity: .9;
        }
        .badge {
            display: inline-block;
            padding: 6px 10px;
            background: #10b981;
            color: white;
            border-radius: 20px;
            margin-top: 8px;
        }
        .saludo {
            margin-top: 15px;
            background: #e0f2fe;
            padding: 10px;
            border-radius: 8px;
            border-left: 4px solid #0284c7;
        }
    </style>
</head>
<body>

<div class="form-box">
    <h2>Generador de Tarjeta de Perfil</h2>

    <form method="POST" action="">
        <label>Nombre:</label>
        <input type="text" name="nombre" required>

        <label>Edad:</label>
        <input type="number" name="edad" required>

        <label>Hobby:</label>
        <input type="text" name="hobby" required>

        <button type="submit">Generar Perfil</button>
    </form>
</div>

<?php if ($nombre && $edad && $hobby): ?>
    <div class="card">
        <h2>Tarjeta de Presentación</h2>

        <p><strong>Nombre:</strong> <?= $nombre ?></p>
        <p><strong>Edad:</strong> <?= $edad ?></p>
        <p><strong>Hobby:</strong> <?= $hobby ?></p>

        <div class="badge"><?= $mensajeEdad ?></div>

        <?php if ($saludo): ?>
            <div class="saludo">
                <strong>Saludo recibido por GET:</strong> <?= $saludo ?>
            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>

</body>
</html>
