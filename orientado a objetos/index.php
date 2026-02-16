<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario Automóvil</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #74ebd5, #ACB6E5);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            width: 400px;
            text-align: center;
        }
        .icon {
            font-size: 60px;
            margin-bottom: 15px;
        }
        h2, h3 {
            color: #333;
            margin-bottom: 15px;
        }
        label {
            display: block;
            text-align: left;
            font-weight: bold;
            margin-top: 10px;
        }
        input[type="text"], input[type="color"] {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 15px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 14px;
        }
        button {
            background: #4CAF50;
            color: white;
            border: none;
            padding: 12px 18px;
            margin: 8px 5px;
            border-radius: 10px;
            cursor: pointer;
            font-size: 14px;
            transition: 0.3s;
        }
        button:hover {
            background: #45a049;
        }
        .info {
            background: #f9f9f9;
            padding: 15px;
            margin-top: 20px;
            border-radius: 10px;
            text-align: left;
        }
        .controls {
            margin-top: 15px;
        }
        .mensaje {
            margin-top: 15px;
            font-weight: bold;
            color: #333;
            background: #eef;
            padding: 10px;
            border-radius: 8px;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="icon">🚗</div>
    <h2>Crear Automóvil</h2>
    <form method="post">
        <label>Marca:</label>
        <input type="text" name="marca" required>

        <label>Modelo:</label>
        <input type="text" name="modelo" required>

        <label>Color:</label>
        <input type="color" name="color" required>

        <button style="width: 100%;" name="crear">Crear Automóvil</button>
    </div>
    </form>
    </body>