<?php
include_once 'conexion.php';

// Variables para controlar el estado de la votación
$mensaje = '';
$tipo_mensaje = '';
$mostrar_alianzas = false;
$clave_seleccionada = '';
$alianzas = [];

// Verificar si se ha enviado la selección de clave electoral
if (isset($_POST['seleccionar_clave'])) {
    $clave_seleccionada = $_POST['clave_electoral'];
    
    // Verificar si la clave es válida (no está vacía)
    if (empty($clave_seleccionada)) {
        $mensaje = "Por favor, selecciona una clave electoral válida.";
        $tipo_mensaje = "error";
    } else {
        // Verificar si la clave ya ha votado en todas las alianzas disponibles
        $query_check = "SELECT a.Alianza 
                        FROM ALIANZA a 
                        WHERE a.Año = 2024 
                        AND NOT EXISTS (
                            SELECT 1 FROM BOLETA b 
                            WHERE b.Clave_Electoral = ? 
                            AND b.Alianza = a.Alianza
                        )";
        
        $stmt = $connect->prepare($query_check);
        $stmt->bind_param("s", $clave_seleccionada);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            // Hay alianzas disponibles para votar
            $mostrar_alianzas = true;
            while ($row = $result->fetch_assoc()) {
                $alianzas[] = $row;
            }
        } else {
            // No hay alianzas disponibles para votar
            $mensaje = "El ciudadano con clave electoral $clave_seleccionada ya ha votado en todas las elecciones disponibles.";
            $tipo_mensaje = "error";
        }
    }
}

// Verificar si se intenta seleccionar una alianza específica
if (isset($_POST['seleccionar_alianza']) && !empty($_POST['alianza_seleccionada'])) {
    $clave_electoral = $_POST['clave_electoral'];
    $alianza_seleccionada = $_POST['alianza_seleccionada'];
    
    // Verificar si ya ha votado en esta alianza específica
    $query_check_alianza = "SELECT * FROM BOLETA WHERE Clave_Electoral = ? AND Alianza = ?";
    $stmt = $connect->prepare($query_check_alianza);
    $stmt->bind_param("ss", $clave_electoral, $alianza_seleccionada);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        // Ya ha votado en esta alianza
        $mensaje = "El ciudadano con clave electoral $clave_electoral ya ha votado en la elección de $alianza_seleccionada. No se puede cambiar el voto una vez emitido.";
        $tipo_mensaje = "error";
        $mostrar_alianzas = false;
    } else {
        // No ha votado en esta alianza, puede continuar
        $mostrar_confirmacion = true;
        $clave_seleccionada = $clave_electoral;
        $alianza_para_votar = $alianza_seleccionada;

        // Obtener todas las alianzas disponibles para mantener la lista
        $query_all_alianzas = "SELECT a.Alianza 
                               FROM ALIANZA a 
                               WHERE a.Año = 2024 
                               AND NOT EXISTS (
                                   SELECT 1 FROM BOLETA b 
                                   WHERE b.Clave_Electoral = ? 
                                   AND b.Alianza = a.Alianza
                               )";
        
        $stmt = $connect->prepare($query_all_alianzas);
        $stmt->bind_param("s", $clave_electoral);
        $stmt->execute();
        $result_alianzas = $stmt->get_result();
        
        while ($row = $result_alianzas->fetch_assoc()) {
            $alianzas[] = $row;
        }
    }
}

// Procesar el voto
if (isset($_POST['emitir_voto'])) {
    $clave_electoral = $_POST['clave_electoral'];
    $alianza = $_POST['alianza'];
    
    // Verificar si ya hay un voto previo para este ciudadano en cualquier alianza
    $query_check_previous_vote = "SELECT COUNT(*) as total_votos FROM BOLETA WHERE Clave_Electoral = ?";
    $stmt = $connect->prepare($query_check_previous_vote);
    $stmt->bind_param("s", $clave_electoral);
    $stmt->execute();
    $result_previous = $stmt->get_result();
    $row_previous = $result_previous->fetch_assoc();
    $has_previous_votes = ($row_previous['total_votos'] > 0);
    
    // Verificar nuevamente si ya ha votado en esta alianza específica para prevenir duplicados
    $query_check_duplicate = "SELECT * FROM BOLETA WHERE Clave_Electoral = ? AND Alianza = ?";
    $stmt = $connect->prepare($query_check_duplicate);
    $stmt->bind_param("ss", $clave_electoral, $alianza);
    $stmt->execute();
    $result_duplicate = $stmt->get_result();
    
    if ($result_duplicate->num_rows > 0) {
        // Ya existe un voto, mostrar error
        $mensaje = "No se pudo registrar el voto. El ciudadano ya ha votado en esta elección.";
        $tipo_mensaje = "error";
    } else {
        // Determinar el tipo de voto basado en si ya ha votado anteriormente
        $voto_tipo = $has_previous_votes ? 'no valido' : 'valido';
        
        // Insertar el voto en la base de datos
        $query_insert = "INSERT INTO BOLETA (Clave_Electoral, Alianza, Voto) VALUES (?, ?, ?)";
        $stmt = $connect->prepare($query_insert);
        $stmt->bind_param("sss", $clave_electoral, $alianza, $voto_tipo);
        
        if ($stmt->execute()) {
            if ($voto_tipo == 'valido') {
                $mensaje = "¡Voto registrado con éxito! Gracias por participar en el proceso democrático.";
            } else {
                $mensaje = "Voto registrado como 'no válido' porque ya has votado anteriormente en otra elección.";
            }
            $tipo_mensaje = "success";
            $mostrar_alianzas = false;
        } else {
            $mensaje = "Error al registrar el voto: " . $connect->error;
            $tipo_mensaje = "error";
        }
    }
}

// Obtener todas las claves electorales disponibles
$query_claves = "SELECT c.Clave_Electoral, c.Nombre_Ciudadano 
                FROM CIUDADANO c";
$result_claves = $connect->query($query_claves);
$claves_electorales = [];

while ($row = $result_claves->fetch_assoc()) {
    $claves_electorales[] = $row;
}

// Variable para controlar si se muestra el paso de confirmación
$mostrar_confirmacion = isset($_POST['seleccionar_alianza']) && empty($mensaje);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VotaFácil MX - Votar</title>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/votar.css">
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
                    <li><a href="candidatos.php">Candidatos</a></li>
                    <li><a href="votar.php" class="active">Votar</a></li>
                </ul>
            </nav>
            <div class="auth-buttons">
                <a href="admin.php" class="btn btn-admin">Administrador</a>
            </div>
        </div>
    </header>

    <section class="voting-section">
        <div class="container">
            <div class="voting-container">
                <div class="voting-header">
                    <h2>Emitir Voto</h2>
                    <p>Selecciona tu clave electoral y elige la alianza por la que deseas votar</p>
                    
                    <!-- Pasos del proceso de votación -->
                    <div class="steps">
                        <div class="step <?php echo !$mostrar_alianzas && !$mostrar_confirmacion && empty($mensaje) ? 'active' : (($mostrar_alianzas || $mostrar_confirmacion || !empty($mensaje)) ? 'completed' : ''); ?>">
                            <div class="step-number">1</div>
                            <div class="step-text">Identificación</div>
                        </div>
                        <div class="step <?php echo $mostrar_alianzas && !$mostrar_confirmacion ? 'active' : (!$mostrar_alianzas && empty($mensaje) ? '' : 'completed'); ?>">
                            <div class="step-number">2</div>
                            <div class="step-text">Seleccionar Alianza</div>
                        </div>
                        <div class="step <?php echo $mostrar_confirmacion ? 'active' : (!$mostrar_confirmacion && empty($mensaje) ? '' : ($tipo_mensaje == 'success' ? 'completed' : '')); ?>">
                            <div class="step-number">3</div>
                            <div class="step-text">Confirmación</div>
                        </div>
                    </div>
                </div>
                
                <?php if (!empty($mensaje)): ?>
                    <div class="message <?php echo $tipo_mensaje; ?>">
                        <?php echo $mensaje; ?>
                    </div>
                <?php endif; ?>
                
                <?php if (empty($mensaje) || $tipo_mensaje == 'error'): ?>
                    <?php if (!$mostrar_alianzas && !$mostrar_confirmacion): ?>
                        <form method="post" action="">
                            <div class="voter-selection">
                                <label for="clave_electoral">Selecciona tu Clave Electoral:</label>
                                <select id="clave_electoral" name="clave_electoral" required>
                                    <option value="">-- Seleccione una clave electoral --</option>
                                    <?php foreach ($claves_electorales as $clave): ?>
                                        <option value="<?php echo $clave['Clave_Electoral']; ?>" <?php echo ($clave_seleccionada == $clave['Clave_Electoral']) ? 'selected' : ''; ?>>
                                            <?php echo $clave['Clave_Electoral'] . ' - ' . $clave['Nombre_Ciudadano']; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                
                                <div class="vote-image">
                                    <img src="img/img3.jpg" alt="Credencial de Elector">
                                </div>
                                
                                <div class="vote-button">
                                    <button type="submit" name="seleccionar_clave" class="btn btn-primary">Continuar</button>
                                </div>
                            </div>
                        </form>
                    <?php elseif ($mostrar_alianzas && !$mostrar_confirmacion): ?>
                        <form method="post" action="" id="voteForm">
                            <input type="hidden" name="clave_electoral" value="<?php echo $clave_seleccionada; ?>">
                            
                            <h3>Selecciona una alianza para votar:</h3>
                            <div class="alliance-options">
                                <?php foreach ($alianzas as $index => $alianza): ?>
                                    <?php
                                    // Información de la alianza
                                    $query_info = "SELECT a.Tipo_Votacion FROM ALIANZA a WHERE a.Alianza = ?";
                                    $stmt_info = $connect->prepare($query_info);
                                    $stmt_info->bind_param("s", $alianza['Alianza']);
                                    $stmt_info->execute();
                                    $result_info = $stmt_info->get_result();
                                    $alianza_info = $result_info->fetch_assoc();

                                    // Verificacion de voto
                                    $query_voted = "SELECT * FROM BOLETA WHERE Clave_Electoral = ? AND Alianza = ?";
                                    $stmt_voted = $connect->prepare($query_voted);
                                    $stmt_voted->bind_param("ss", $clave_seleccionada, $alianza['Alianza']);
                                    $stmt_voted->execute();
                                    $result_voted = $stmt_voted->get_result();
                                    $ya_voto = $result_voted->num_rows > 0;
                                    ?>
                                    <label class="alliance-card <?php echo $ya_voto ? 'disabled' : ''; ?>" for="alianza_<?php echo $index; ?>">
                                        <div class="alliance-radio">
                                            <input type="radio" id="alianza_<?php echo $index; ?>" name="alianza_seleccionada" value="<?php echo $alianza['Alianza']; ?>" <?php echo $ya_voto ? 'disabled' : 'required'; ?>>
                                        </div>
                                        <div class="alliance-info">
                                            <div class="alliance-name"><?php echo $alianza['Alianza']; ?></div>
                                            <?php if ($ya_voto): ?>
                                                <div class="alliance-voted">Ya has votado en esta elección</div>
                                            <?php endif; ?>
                                        </div>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                            
                            <div class="vote-image">
                                <img src="img/img4.jpg" alt="Boleta Electoral">
                            </div>
                            
                            <div class="vote-button">
                                <button type="submit" name="seleccionar_alianza" class="btn btn-secondary">Continuar</button>
                                <a href="votar.php" class="btn btn-tertiary">Cancelar</a>
                            </div>
                        </form>
                    <?php elseif ($mostrar_confirmacion): ?>
                        <div class="confirmation-step">
                            <h3>Confirma tu voto</h3>
                            <div class="confirmation-info">
                                <p><strong>Ciudadano:</strong> 
                                <?php 
                                // Obtener nombre del ciudadano
                                $query_nombre = "SELECT Nombre_Ciudadano FROM CIUDADANO WHERE Clave_Electoral = ?";
                                $stmt_nombre = $connect->prepare($query_nombre);
                                $stmt_nombre->bind_param("s", $clave_seleccionada);
                                $stmt_nombre->execute();
                                $result_nombre = $stmt_nombre->get_result();
                                $ciudadano = $result_nombre->fetch_assoc();
                                echo $ciudadano['Nombre_Ciudadano']; 
                                ?>
                                </p>
                                <p><strong>Clave Electoral:</strong> <?php echo $clave_seleccionada; ?></p>
                                <p><strong>Alianza seleccionada:</strong> <?php echo $_POST['alianza_seleccionada']; ?></p>
                                
                                <?php 
                                // Información adicional de la alianza
                                $alianza_seleccionada = $_POST['alianza_seleccionada'];
                                $query_info = "SELECT a.Tipo_Votacion FROM ALIANZA a WHERE a.Alianza = ?";
                                $stmt_info = $connect->prepare($query_info);
                                $stmt_info->bind_param("s", $alianza_seleccionada);
                                $stmt_info->execute();
                                $result_info = $stmt_info->get_result();
                                $alianza_info = $result_info->fetch_assoc();
                                
                                // Verificar si ya ha votado anteriormente
                                $query_previos = "SELECT COUNT(*) as votos_previos FROM BOLETA WHERE Clave_Electoral = ?";
                                $stmt_previos = $connect->prepare($query_previos);
                                $stmt_previos->bind_param("s", $clave_seleccionada);
                                $stmt_previos->execute();
                                $result_previos = $stmt_previos->get_result();
                                $votos_previos = $result_previos->fetch_assoc();
                                $tiene_votos_previos = $votos_previos['votos_previos'] > 0;
                                ?>
                                
                                <p><strong>Tipo de Votación:</strong> <?php echo $alianza_info['Tipo_Votacion']; ?></p>
                                
                                <?php if ($tiene_votos_previos): ?>
                                <div class="confirmation-warning" style="background-color: #f8d7da; border-color: #f5c6cb; color: #721c24;">
                                    <i class="fas fa-exclamation-triangle"></i>
                                    <p><strong>Advertencia:</strong> Ya has votado anteriormente en otra elección. Tu voto será registrado como "no válido".</p>
                                </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="confirmation-warning">
                                <i class="fas fa-exclamation-triangle"></i>
                                <p>Una vez emitido, tu voto no podrá ser modificado. Por favor confirma tu selección.</p>
                            </div>
                            
                            <form method="post" action="">
                                <input type="hidden" name="clave_electoral" value="<?php echo $clave_seleccionada; ?>">
                                <input type="hidden" name="alianza" value="<?php echo $_POST['alianza_seleccionada']; ?>">
                                
                                <div class="vote-button">
                                    <button type="submit" name="emitir_voto" class="btn btn-primary">Confirmar Voto</button>
                                    <a href="votar.php" class="btn btn-tertiary">Cancelar</a>
                                </div>
                            </form>
                        </div>
                    <?php endif; ?>
                <?php elseif ($tipo_mensaje == 'success'): ?>
                    <div class="vote-confirmed">
                        <div class="vote-image">
                            <img src="img/img5.jpg" alt="Voto Confirmado">
                        </div>
                        
                        <div class="vote-button">
                            <a href="index.php" class="btn btn-primary">Volver al Inicio</a>
                            <a href="votar.php" class="btn btn-secondary">Emitir Otro Voto</a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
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
    <script>
        // Ajimacion carta
        document.querySelectorAll('.alliance-card input[type="radio"]').forEach(radio => {
            radio.addEventListener('change', function() {
                document.querySelectorAll('.alliance-card').forEach(card => {
                    card.classList.remove('selected');
                });
                
                if (this.checked) {
                    this.closest('.alliance-card').classList.add('selected');
                }
            });
        });
    </script>
</body>
</html>