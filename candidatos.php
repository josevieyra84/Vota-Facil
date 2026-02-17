<?php
include_once 'conexion.php';

// Consulta para obtener los candidatos con sus alianzas, partidos y propuestas
// Usamos múltiples JOIN para relacionar todas las tablas necesarias
$query = "
    SELECT 
        c.CURP, 
        c.Nombre AS Nombre_Candidato, 
        c.Propuesta, 
        c.Historial,
        p.Nombre AS Nombre_Partido, 
        p.Siglas, 
        p.Ideologia,
        a.Alianza, 
        a.Año,
        a.Tipo_Votacion
    FROM 
        CANDIDATO c
    JOIN 
        CANDIDATO_PARTIDO cp ON c.CURP = cp.CURP
    JOIN 
        PARTIDO p ON cp.Numero_Registro = p.Numero_Registro
    JOIN 
        ALIANZA_PARTIDO ap ON p.Numero_Registro = ap.Numero_Registro
    JOIN 
        ALIANZA a ON ap.Alianza = a.Alianza
    WHERE 
        cp.Año = 2024
    ORDER BY 
        a.Alianza, c.Nombre
";

$result = $connect->query($query);

// Organizamos los candidatos por alianza para mostrarlos agrupados
$candidatos_por_alianza = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $alianza = $row['Alianza'];
        if (!isset($candidatos_por_alianza[$alianza])) {
            $candidatos_por_alianza[$alianza] = [];
        }
        $candidatos_por_alianza[$alianza][] = $row;
    }
}

// Consulta para obtener el total de candidatos
$query_total = "SELECT COUNT(DISTINCT c.CURP) as total_candidatos FROM CANDIDATO c";
$result_total = $connect->query($query_total);
$total_candidatos = 0;
if ($result_total && $result_total->num_rows > 0) {
    $data_total = $result_total->fetch_assoc();
    $total_candidatos = $data_total['total_candidatos'];
}

// Consulta para obtener el total de alianzas
$query_alianzas = "SELECT COUNT(*) as total_alianzas FROM ALIANZA WHERE Año = 2024";
$result_alianzas = $connect->query($query_alianzas);
$total_alianzas = 0;
if ($result_alianzas && $result_alianzas->num_rows > 0) {
    $data_alianzas = $result_alianzas->fetch_assoc();
    $total_alianzas = $data_alianzas['total_alianzas'];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Candidatos - VotaFácil MX</title>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/candidatos.css">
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
                    <li><a href="index.php">Inicio</a></li>
                    <li><a href="candidatos.php" class="active">Candidatos</a></li>
                    <li><a href="votar.php">Votar</a></li>
                </ul>
            </nav>
            <div class="auth-buttons">
                <a href="admin.php" class="btn btn-admin">Administrador</a>
            </div>
        </div>
    </header>

    <section class="candidatos-header">
        <div class="container">
            <h1>Candidatos Electorales 2024</h1>
            <p>Conoce a todos los candidatos y sus propuestas para las próximas elecciones. Infórmate antes de votar.</p>
            
            <div class="candidatos-stats">
                <div class="stat-item">
                    <h3><?php echo $total_candidatos; ?></h3>
                    <p>Candidatos</p>
                </div>
                <div class="stat-item">
                    <h3><?php echo $total_alianzas; ?></h3>
                    <p>Alianzas</p>
                </div>
            </div>
        </div>
    </section>

    <section class="filtros">
        <div class="container">
            <div class="filtro-busqueda">
                <!-- <input type="text" id="buscarCandidato" placeholder="Buscar candidato por nombre o propuesta..."> -->
            </div>
        </div>
    </section>

    <section class="candidatos-content">
        <div class="container">
            <?php if (empty($candidatos_por_alianza)): ?>
                <div class="empty-state">
                    <i class="fas fa-user-slash"></i>
                    <h3>No se encontraron candidatos</h3>
                    <p>Lo sentimos, no hay candidatos registrados actualmente.</p>
                </div>
            <?php else: ?>
                <?php foreach ($candidatos_por_alianza as $alianza => $candidatos): ?>
                    <div class="alianza-section" id="alianza-<?php echo str_replace(' ', '-', strtolower($alianza)); ?>">
                        <div class="alianza-header">
                            <h2><?php echo $alianza; ?></h2>
                            <div class="tipo-votacion">
                                <?php echo $candidatos[0]['Tipo_Votacion']; ?> - <?php echo $candidatos[0]['Año']; ?>
                            </div>
                        </div>
                        
                        <div class="candidatos-grid">
                            <?php foreach ($candidatos as $candidato): ?>
                                <div class="candidato-card">
                                    <div class="img/Candidato.png">
                                        <img src="img/Candidato.png" alt="<?php echo $candidato['Nombre_Candidato']; ?>">
                                    </div>
                                    <div class="candidato-info">
                                        <h3><?php echo $candidato['Nombre_Candidato']; ?></h3>
                                        
                                        <div class="candidato-partido">
                                            <span class="partido-siglas"><?php echo $candidato['Siglas']; ?></span>
                                            <span class="partido-nombre"><?php echo $candidato['Nombre_Partido']; ?></span>
                                        </div>
                                        
                                        <div class="candidato-propuesta">
                                            <h4>Propuesta</h4>
                                            <p><?php echo $candidato['Propuesta']; ?></p>
                                        </div>
                                        
                                        <div class="candidato-historial">
                                            <h4>Historial</h4>
                                            <p><?php echo $candidato['Historial']; ?></p>
                                        </div>
                                        
                                        <!-- <div class="candidato-actions">
                                            <a href="#" class="btn btn-tertiary btn-ver-mas" data-curp="<?php echo $candidato['CURP']; ?>">Ver más</a>
                                        </div> -->
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>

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
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="https://www.youtube.com/shorts/rccdph62hRs"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 VotaFácil MX. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>

    <script src="js/script.js"></script>
    <script src="js/candidatos.js"></script>
</body>
</html>