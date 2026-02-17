<?php
include_once 'conexion.php';

// Procesar operaciones CRUD
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['accion'])) {
        switch ($_POST['accion']) {
            case 'agregar':
                $alianza = $_POST['alianza'];
                $año = $_POST['año'];
                $tipo = $_POST['tipo_votacion'];
                
                $query = "INSERT INTO ALIANZA (Alianza, Año, Tipo_Votacion) VALUES (?, ?, ?)";
                $stmt = $connect->prepare($query);
                $stmt->bind_param("sis", $alianza, $año, $tipo);
                $stmt->execute();
                break;
                
            case 'editar':
                $alianza = $_POST['alianza'];
                $año = $_POST['año'];
                $tipo = $_POST['tipo_votacion'];
                $id_original = $_POST['id_original'];
                
                $query = "UPDATE ALIANZA SET Alianza=?, Año=?, Tipo_Votacion=? WHERE Alianza=?";
                $stmt = $connect->prepare($query);
                $stmt->bind_param("siss", $alianza, $año, $tipo, $id_original);
                $stmt->execute();
                break;
                
            case 'eliminar':
                $alianza = $_POST['alianza'];
                $query = "DELETE FROM ALIANZA WHERE Alianza=?";
                $stmt = $connect->prepare($query);
                $stmt->bind_param("s", $alianza);
                $stmt->execute();
                break;
        }
    }
}

// Obtener todas las alianzas
$query = "SELECT * FROM ALIANZA ORDER BY Año DESC, Alianza ASC";
$result = $connect->query($query);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Alianzas - VotaFácil MX</title>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/admin.css">
    <link rel="stylesheet" href="css/admin_alianza.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <header>
        <div class="container header-content">
            <div class="logo">
                <img src="img/Logo.png" alt="VotoFácil MX Logo">
            </div>
            <div class="auth-buttons">
                <a href="admin.php" class="btn btn-secondary">Regresar</a>
            </div>
        </div>
    </header>

    <div class="admin-nav">
        <div class="container">
            <ul>
                <li><a href="admin.php">Administrador</a></li>
                <li><a href="admin_alianza.php" class="active">Alianzas</a></li>
                <li><a href="admin_candidato.php">Candidatos</a></li>
                <li><a href="admin_ciudadano.php">Ciudadanos</a></li>
            </ul>
        </div>
    </div>

    <section class="admin-content">
        <div class="container">
            <div class="admin-header">
                <h1>Gestión de Alianzas</h1>
                <p>Administra las alianzas políticas registradas en el sistema</p>
            </div>

            <div class="form-card">
                <h2>Agregar Nueva Alianza</h2>
                <form method="POST" action="admin_alianza.php">
                    <input type="hidden" name="accion" value="agregar">
                    <div class="form-group">
                        <label>Nombre de la Alianza:</label>
                        <input type="text" name="alianza" required>
                    </div>
                    <div class="form-group">
                        <label>Año:</label>
                        <input type="number" name="año" min="2000" max="2100" required>
                    </div>
                    <div class="form-group">
                        <label>Tipo de Votación:</label>
                        <select name="tipo_votacion" required>
                            <option value="Presidencial">Presidencial</option>
                            <option value="Senatorial">Senatorial</option>
                            <option value="Legislativa">Legislativa</option>
                            <option value="Local">Local</option>
                            <option value="Municipal">Municipal</option>
                        </select>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Agregar Alianza</button>
                    </div>
                </form>
            </div>

            <h2 class="section-title">Alianzas Existentes</h2>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Alianza</th>
                        <th>Año</th>
                        <th>Tipo de Votación</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['Alianza']; ?></td>
                        <td><?php echo $row['Año']; ?></td>
                        <td><?php echo $row['Tipo_Votacion']; ?></td>
                        <td class="actions">
                            <button onclick="mostrarEditar('<?php echo $row['Alianza']; ?>', '<?php echo $row['Año']; ?>', '<?php echo $row['Tipo_Votacion']; ?>')" class="btn btn-tertiary">Editar</button>
                            <form method="POST" action="admin_alianza.php" style="display:inline;">
                                <input type="hidden" name="accion" value="eliminar">
                                <input type="hidden" name="alianza" value="<?php echo $row['Alianza']; ?>">
                                <button type="submit" class="btn btn-secondary" onclick="return confirm('¿Eliminar esta alianza?')">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>

            <!-- Formulario de edición (oculto inicialmente) -->
            <div id="editarForm" class="form-card" style="display:none; margin-top:40px;">
                <h2>Editar Alianza</h2>
                <form method="POST" action="admin_alianza.php">
                    <input type="hidden" name="accion" value="editar">
                    <input type="hidden" name="id_original" id="id_original">
                    <div class="form-group">
                        <label>Nombre de la Alianza:</label>
                        <input type="text" name="alianza" id="editar_alianza" required>
                    </div>
                    <div class="form-group">
                        <label>Año:</label>
                        <input type="number" name="año" id="editar_año" min="2000" max="2100" required>
                    </div>
                    <div class="form-group">
                        <label>Tipo de Votación:</label>
                        <select name="tipo_votacion" id="editar_tipo" required>
                            <option value="Presidencial">Presidencial</option>
                            <option value="Senatorial">Senatorial</option>
                            <option value="Legislativa">Legislativa</option>
                            <option value="Local">Local</option>
                            <option value="Municipal">Municipal</option>
                        </select>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                        <button type="button" class="btn btn-secondary" onclick="ocultarEditar()">Cancelar</button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <script>
        function mostrarEditar(alianza, año, tipo) {
            document.getElementById('id_original').value = alianza;
            document.getElementById('editar_alianza').value = alianza;
            document.getElementById('editar_año').value = año;
            document.getElementById('editar_tipo').value = tipo;
            document.getElementById('editarForm').style.display = 'block';
            window.scrollTo({
                top: document.body.scrollHeight,
                behavior: 'smooth'
            });
        }
        
        function ocultarEditar() {
            document.getElementById('editarForm').style.display = 'none';
        }
    </script>

    <footer>
        <div class="container">
            <div class="footer-bottom">
                <p>&copy; 2025 VotaFácil MX. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>
</body>
</html>