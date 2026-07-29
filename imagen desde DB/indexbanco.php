<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}
include 'conn.php';

// Capturamos el usuario activo de la sesión
$usuario_activo = $_SESSION['usuario'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Control Bancario</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f4f7f6; color: #333; }
        .container { width: 60%; margin: 0 auto; background: white; padding: 25px; border-radius: 6px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        h1 { color: #000; margin-bottom: 5px; }
        h3 { color: #555; margin-top: 0; margin-bottom: 20px; }
        .bienvenida { font-size: 16px; margin-bottom: 20px; }
        
        /* Estilos para los botones/enlaces de navegación */
        .menu-links { list-style: none; padding: 0; margin: 20px 0; }
        .menu-links li { margin-bottom: 12px; }
        .menu-links a { 
            display: inline-block; 
            text-decoration: none; 
            color: #004481; 
            font-weight: bold; 
            font-size: 15px;
        }
        .menu-links a:hover { text-decoration: underline; color: #003366; }
        
        hr { border: 0; border-top: 1px solid #ccc; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Panel de Control Bancario</h1>
        <h3>Administración de Clientes y Cuentas</h3>
        
        <div class="bienvenida">
            Bienvenido, usuario: <strong><?php echo htmlspecialchars($usuario_activo); ?></strong>
        </div>

        <!-- LISTA DE ENLACES DE NAVEGACIÓN -->
        <ul class="menu-links">
            <li>
                ➡️ <a href="comprobacion.php">Ver mi foto de perfil y Rol Bancario</a>
            </li>
            <!-- EL NUEVO BOTÓN SOLICITADO -->
            <li>
                ➡️ <a href="movimientos.php">Registrar Movimientos (Depósitos y Retiros)</a>
            </li>
            <li>
                ➡️ <a href="registrar_cliente.php">Apertura de Cuenta / Registrar Cliente</a>
            </li>
        </ul>

        <hr>
        <p style="text-align: right; margin-top: 15px;">
            <a href="login.php" style="color: #dc3545; font-weight: bold; text-decoration: none;">Cerrar Sesión</a>
        </p>
    </div>
</body>
</html>