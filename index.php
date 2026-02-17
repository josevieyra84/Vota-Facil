<?php
include_once 'conexion.php';

// Consulta para obtener un dato de prueba (cantidad de ciudadanos registrados)
$query = "SELECT COUNT(*) as total_ciudadanos FROM CIUDADANO";
$result = $connect->query($query);
$data = $result->fetch_assoc();
$total_ciudadanos = $data['total_ciudadanos'];

// Consulta para obtener datos de alianzas
$query_alianzas = "SELECT COUNT(*) as total_alianzas FROM ALIANZA WHERE Año = 2024";
$result_alianzas = $connect->query($query_alianzas);
$data_alianzas = $result_alianzas->fetch_assoc();
$total_alianzas = $data_alianzas['total_alianzas'];

// Consulta para obtener datos de partidos
$query_partidos = "SELECT COUNT(*) as total_partidos FROM PARTIDO";
$result_partidos = $connect->query($query_partidos);
$data_partidos = $result_partidos->fetch_assoc();
$total_partidos = $data_partidos['total_partidos'];

// Consulta para obtener datos de votos
$query_votos = "SELECT COUNT(*) as total_votos FROM BOLETA WHERE Voto = 'valido'";
$result_votos = $connect->query($query_votos);
$data_votos = $result_votos->fetch_assoc();
$total_votos = $data_votos['total_votos'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VotaFácil MX - Plataforma de Participación Ciudadana</title>
    <link rel="stylesheet" href="css/styles.css">
    <!-- Font Awesome para íconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <header>
        <div class="container header-content">
            <div class="logo">
                <img src="img/Logo.png" alt="VotoFácil MX Logo">
            </div>
            <nav>
                <ul>
                    <li><a href="index.php" class="active">Inicio</a></li>
                    <li><a href="candidatos.php">Candidatos</a></li>
                    <li><a href="votar.php">Votar</a></li>
                </ul>
            </nav>
            <div class="auth-buttons">
                <a href="admin.php" class="btn btn-admin">Administrador</a>
            </div>
        </div>
    </header>

    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h1>VotaFácil MX</h1>
                <h2>Tu voz, tu voto, desde la comodidad de tu hogar</h2>
                <p>Plataforma segura para la participación ciudadana en procesos electorales mexicanos</p>
                <div class="hero-buttons">
                    <a href="#como-funciona" class="btn btn-primary">Cómo Funciona</a>
                </div>
            </div>
            <div class="hero-image">
                <img src="img/img1.jpg" alt="Votación Electrónica">
            </div>
        </div>
    </section>

    <section class="stats">
        <div class="container">
            <h2>Estadísticas</h2>
            <div class="stats-grid">
                <div class="stat-card">
                    <i class="fas fa-users"></i>
                    <h3><?php echo $total_ciudadanos; ?></h3>
                    <p>Ciudadanos Registrados</p>
                </div>
                <div class="stat-card">
                    <i class="fas fa-handshake"></i>
                    <h3><?php echo $total_alianzas; ?></h3>
                    <p>Alianzas Electorales</p>
                </div>
                <div class="stat-card">
                    <i class="fas fa-landmark"></i>
                    <h3><?php echo $total_partidos; ?></h3>
                    <p>Partidos Políticos</p>
                </div>
                <div class="stat-card">
                    <i class="fas fa-vote-yea"></i>
                    <h3><?php echo $total_votos; ?></h3>
                    <p>Votos Registrados</p>
                </div>
            </div>
        </div>
    </section>

    <section class="features" id="como-funciona">
        <div class="container">
            <h2>¿Cómo Funciona?</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <h3>Registro</h3>
                    <p>Regístrate usando tu Clave Electoral y datos personales para verificar tu identidad.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-id-card"></i>
                    </div>
                    <h3>Verificación</h3>
                    <p>Verificamos tu identidad para garantizar la seguridad e integridad del proceso electoral.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-vote-yea"></i>
                    </div>
                    <h3>Votación</h3>
                    <p>Emite tu voto de manera segura y confidencial en las elecciones disponibles.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-chart-pie"></i>
                    </div>
                    <h3>Resultados</h3>
                    <p>Consulta los resultados en tiempo real una vez cerrada la jornada electoral.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="about">
        <div class="container">
            <div class="about-content">
                <h2>Sobre VotaFácil MX</h2>
                <p>VotaFácil MX es una plataforma innovadora que busca transformar la participación ciudadana en México mediante la implementación de un sistema seguro de votación electrónica. Nuestro objetivo es mejorar la participación ciudadana, reducir el abstencionismo y fomentar un debate informado entre los votantes.</p>
                <p>Con nuestra plataforma, los ciudadanos mexicanos pueden ejercer su derecho al voto desde la comodidad de su hogar, con funcionalidades adicionales para conocer, opinar y evaluar a los candidatos y partidos políticos.</p>
                <div class="about-buttons">
                    
                </div>
            </div>
            <div class="about-image">
                <img src="img/img2.jpg" alt="Participación Ciudadana">
            </div>
        </div>
    </section>

    <!-- <section class="connection-status">
        <div class="container">
            <h2>Estado del Sistema</h2>
            <div class="status-card">
                <div class="status-icon">
                    <i class="fas fa-database"></i>
                </div>
                <div class="status-info">
                    <h3>Conexión a la Base de Datos</h3>
                    <p class="status success">Conectado correctamente</p>
                    <p>Total de ciudadanos registrados: <?php echo $total_ciudadanos; ?></p>
                </div>
            </div>
        </div>
    </section> -->

    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-links">
                    <h3>Enlaces Rápidos</h3>
                    <ul>
                        <li><a href="index.php">Inicio</a></li>
                        <li><a href="candidatos.php">Candidatos</a></li>
                        <li><a href="votar.php">Votar</a></li>
                    </ul>
                </div>
                <div class="footer-contact">
                    <h3>Contacto</h3>
                    <p><i class="fas fa-envelope"></i> contacto@votafacilmx.com</p>
                    <p><i class="fas fa-phone"></i> +52 55 1234 5678</p>
                    <p><i class="fas fa-map-marker-alt"></i> Guadalajara Jalisco, México</p>
                </div>
                <div class="footer-social">
                    <h3>Síguenos</h3>
                    <div class="social-icons">
                        <a href="https://www.youtube.com/shorts/rccdph62hRs"><i class="fab fa-youtube"></i></a>
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 VotaFácil MX. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>
