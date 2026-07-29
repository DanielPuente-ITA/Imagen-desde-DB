<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso a cuenta</title>
        <!-- 1. ANEXAR ESTE BLOQUE DE ESTILOS AQUÍ -->
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7f6;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .login-container {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 350px;
            box-sizing: border-box;
        }
        h2 {
            text-align: center;
            color: #333333;
            margin-top: 0;
            margin-bottom: 24px;
            font-size: 1.3rem;
            letter-spacing: 0.5px;
        }
        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #cccccc;
            border-radius: 4px;
            font-size: 1rem;
            box-sizing: border-box;
            transition: border-color 0.3s;
        }
        input:focus {
            border-color: #007bff;
            outline: none;
        }
        button {
            width: 100%;
            padding: 12px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>

    <!-- 2. ANEXAR ESTA ETIQUETA DE APERTURA PARA ENVOLVER TU CONTENIDO -->
    <div class="login-container">

        <h2>ACCESO DE USUARIO</h2>

        <form action="cont_login.php" method="post">
            <input type="text" name="usuario" required placeholder="Username"><br><br>
            <input type="password" name="contrasena" required placeholder="Password"><br><br>
            <button type="submit">Login</button>
        </form>

    <!-- 3. ANEXAR ESTA ETIQUETA DE CIERRE AQUÍ -->
    </div>

</body>
</html>