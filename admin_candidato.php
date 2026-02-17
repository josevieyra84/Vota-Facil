<?php
include_once 'conexion.php';

// Procesar operaciones CRUD
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['accion'])) {
        switch ($_POST['accion']) {
            case 'agregar':
                $curp = $_POST['curp'];
                $nombre = $_POST['nombre'];
                $propuesta = $_POST['propuesta'];
                $historial = $_POST['historial'];
                
                $query = "INSERT INTO CANDIDATO (CURP, Nombre, Propuesta, Historial) VALUES (?, ?, ?, ?)";
                $stmt = $connect->prepare($query);
                $stmt->bind_param("ssss", $curp, $nombre, $propuesta, $historial);
                $stmt->execute();
                break;
                
            case 'editar':
                $curp = $_POST['curp'];
                $nombre = $_POST['nombre'];
                $propuesta = $_POST['propuesta'];
                $historial = $_POST['historial'];
                $id_original = $_POST['id_original'];
                
                $query = "UPDATE CANDIDATO SET CURP=?, Nombre=?, Propuesta=?, Historial=? WHERE CURP=?";
                $stmt = $connect->prepare($query);
                $stmt->bind_param("sssss", $curp, $nombre, $propuesta, $historial, $id_original);
                $stmt->execute();
                break;
                
            case 'eliminar':
                $curp = $_POST['curp'];
                $query = "DELETE FROM CANDIDATO WHERE CURP=?";
                $stmt = $connect->prepare($query);
                $stmt->bind_param("s", $curp);
                $stmt->execute();
                break;
        }
    }
}

// Obtener todos los candidatos
$query = "SELECT * FROM CANDIDATO ORDER BY Nombre ASC";
$result = $connect->query($query);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Candidatos - VotaFácil MX</title>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/admin.css">
    <link rel="stylesheet" href="css/admin_candidato.css">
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
                <li><a href="admin_alianza.php">Alianzas</a></li>
                <li><a href="admin_candidato.php" class="active">Candidatos</a></li>
                <li><a href="admin_ciudadano.php">Ciudadanos</a></li>
            </ul>
        </div>
    </div>

    <section class="admin-content">
        <div class="container">
            <div class="admin-header">
                <h1>Gestión de Candidatos</h1>
                <p>Administra los candidatos políticos registrados en el sistema</p>
            </div>

            <div class="form-card">
                <h2>Agregar Nuevo Candidato</h2>
                <form method="POST" action="admin_candidato.php">
                    <input type="hidden" name="accion" value="agregar">
                    <div class="form-group">
                        <label>CURP:</label>
                        <input type="text" name="curp" required placeholder="Ej. PEPJ840101HDFNRL01">
                    </div>
                    <div class="form-group">
                        <label>Nombre Completo:</label>
                        <input type="text" name="nombre" required>
                    </div>
                    <div class="form-group">
                        <label>Propuesta:</label>
                        <textarea name="propuesta" rows="5" required></textarea>
                    </div>
                    <div class="form-group">
                        <label>Historial:</label>
                        <textarea name="historial" rows="5" required></textarea>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Agregar Candidato</button>
                    </div>
                </form>
            </div>

            <h2 class="section-title">Candidatos Registrados</h2>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>CURP</th>
                        <th>Nombre</th>
                        <th>Propuesta</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['CURP']; ?></td>
                        <td><?php echo $row['Nombre']; ?></td>
                        <td class="propuesta-preview"><?php echo $row['Propuesta']; ?></td>
                        <td class="actions">
                            <button onclick="mostrarEditar('<?php echo $row['CURP']; ?>', '<?php echo addslashes($row['Nombre']); ?>', `<?php echo addslashes($row['Propuesta']); ?>`, `<?php echo addslashes($row['Historial']); ?>`)" class="btn btn-tertiary">Editar</button>
                            <form method="POST" action="admin_candidato.php" style="display:inline;">
                                <input type="hidden" name="accion" value="eliminar">
                                <input type="hidden" name="curp" value="<?php echo $row['CURP']; ?>">
                                <button type="submit" class="btn btn-secondary" onclick="return confirm('¿Eliminar este candidato?')">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>

            <!-- Formulario de edición (oculto inicialmente) -->
            <div id="editarForm" class="form-card" style="display:none; margin-top:40px;">
                <h2>Editar Candidato</h2>
                <form method="POST" action="admin_candidato.php">
                    <input type="hidden" name="accion" value="editar">
                    <input type="hidden" name="id_original" id="id_original">
                    <div class="form-group">
                        <label>CURP:</label>
                        <input type="text" name="curp" id="editar_curp" required>
                    </div>
                    <div class="form-group">
                        <label>Nombre Completo:</label>
                        <input type="text" name="nombre" id="editar_nombre" required>
                    </div>
                    <div class="form-group">
                        <label>Propuesta:</label>
                        <textarea name="propuesta" id="editar_propuesta" rows="5" required></textarea>
                    </div>
                    <div class="form-group">
                        <label>Historial:</label>
                        <textarea name="historial" id="editar_historial" rows="5" required></textarea>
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
        function mostrarEditar(curp, nombre, propuesta, historial) {
            document.getElementById('id_original').value = curp;
            document.getElementById('editar_curp').value = curp;
            document.getElementById('editar_nombre').value = nombre;
            document.getElementById('editar_propuesta').value = propuesta;
            document.getElementById('editar_historial').value = historial;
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