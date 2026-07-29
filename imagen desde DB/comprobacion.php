<?php
    session_start();
    include 'conn.php';

    if(!isset($_SESSION['usuario'])){
        die("Por favor, iniciar sesión primero. <a href='login_bancario.php'>Inicia sesión</a>");
    }

    $nombre_usuario = $_SESSION['usuario'];

    $sql = "CALL obtener_perfil_usuario(?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $nombre_usuario);
    $stmt->execute();
    $resultado = $stmt->get_result();

    $rol_correcto = 'Desconocido';
    $imagen_correcta = 'imgs/default.jpeg';

    if ($fila = $resultado->fetch_assoc()){
        $rol_correcto = !empty($fila['rol']) ? $fila['rol'] : 'cliente';
        $imagen_correcta = !empty($fila['imagen']) ? $fila['imagen'] : 'imgs/default.jpeg';
    }

    $stmt->close();
    $conn->close();

    $usertype = isset($_SESSION['usuario']) ? $rol_correcto : 'Desconocido';
    
    switch ($usertype) {
        case'Administrador':
            echo "Bienvenido administrador del sistema bancario<br>";
            echo '<img src="img/imagenes.jpg" alt= "" width= " " height= "">';
            break;

        case 'Gerente':
            echo "Bienvenido Gerente De Sucursal<br>";
            echo'<img src="img/imagenes.jpg" alt= "" width= " " height= "">';
            break;

        case 'Cliente':
            echo "Bienvenido cliente: <strong>" . htmlspecialchars($nombre_usuario) . "</strong><br><br>";
            echo'<img src= "' . htmlspecialchars($imagen_correcta) . '" alt="Cliente" width="150px" height="150px">';
            break;

        default:
            echo"Tipo de usuario no reconocido";
            break;
    }
    echo "<br><br><hr>";
    
    // Enlace para volver al panel de control principal
    echo '<a href="indexbanco.php" style="margin-right: 20px; color: #007bff; text-decoration: none; font-weight: bold;">← Volver al Panel</a> ';
    echo '<a href="logout.php" style="background-color: #dc3545; color: white; padding: 8px 15px; text-decoration: none; border-radius: 4px; font-weight: bold; display: inline-block;">Cerrar Sesión</a>';
?>