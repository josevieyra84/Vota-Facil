<?php
include_once 'conexion.php';

// Verificar si el usuario es administrador (en un sistema real debería haber autenticación)
// if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
//     header("Location: index.php");
//     exit();
// }

// Obtener conteos para el dashboard
$query_alianzas = "SELECT COUNT(*) as total FROM ALIANZA";
$query_candidatos = "SELECT COUNT(*) as total FROM CANDIDATO";
$query_ciudadanos = "SELECT COUNT(*) as total FROM CIUDADANO";

$result_alianzas = $connect->query($query_alianzas);
$result_candidatos = $connect->query($query_candidatos);
$result_ciudadanos = $connect->query($query_ciudadanos);

$total_alianzas = $result_alianzas->fetch_assoc()['total'];
$total_candidatos = $result_candidatos->fetch_assoc()['total'];
$total_ciudadanos = $result_ciudadanos->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración - VotaFácil MX</title>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <header>
        <div class="container header-content">
            <div class="logo">
                <img src="img/Logo.png" alt="VotoFácil MX Logo">
            </div>
            <div class="auth-buttons">
                <a href="index.php" class="btn btn-secondary">Salir</a>
            </div>
        </div>
    </header>

    <div class="admin-nav">
        <div class="container">
            <ul>
                <li><a href="admin.php" class="active">Administrador</a></li>
                <li><a href="admin_alianza.php">Alianzas</a></li>
                <li><a href="admin_candidato.php">Candidatos</a></li>
                <li><a href="admin_ciudadano.php">Ciudadanos</a></li>
            </ul>
        </div>
    </div>

    <section class="admin-dashboard">
        <div class="container">
            <div class="admin-header">
                <h1>Panel de Administración</h1>
                <p>Gestiona los datos del sistema de votación electrónica</p>
            </div>

            <div class="admin-stats">
                <div class="admin-stat-card">
                    <i class="fas fa-handshake"></i>
                    <h3><?php echo $total_alianzas; ?></h3>
                    <p>Alianzas Registradas</p>
                    <a href="admin_alianza.php" class="btn btn-primary">Gestionar</a>
                </div>
                <div class="admin-stat-card">
                    <i class="fas fa-user-tie"></i>
                    <h3><?php echo $total_candidatos; ?></h3>
                    <p>Candidatos Registrados</p>
                    <a href="admin_candidato.php" class="btn btn-primary">Gestionar</a>
                </div>
                <div class="admin-stat-card">
                    <i class="fas fa-users"></i>
                    <h3><?php echo $total_ciudadanos; ?></h3>
                    <p>Ciudadanos Registrados</p>
                    <a href="admin_ciudadano.php" class="btn btn-primary">Gestionar</a>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <div class="footer-bottom">
                <p>&copy; 2025 VotaFácil MX. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>
</body>
</html>