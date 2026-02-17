<?php
include_once 'conexion.php';

// Procesar operaciones CRUD
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['accion'])) {
        switch ($_POST['accion']) {
            case 'agregar':
                $clave = $_POST['clave'];
                $nombre = $_POST['nombre'];
                $fecha_nac = $_POST['fecha_nac'];
                $correo = $_POST['correo'];
                $contrasena = password_hash($_POST['contrasena'], PASSWORD_DEFAULT);
                
                $query = "INSERT INTO CIUDADANO (Clave_Electoral, Nombre_Ciudadano, FechaDeNacimiento, Correo, Contraseña) VALUES (?, ?, ?, ?, ?)";
                $stmt = $connect->prepare($query);
                $stmt->bind_param("sssss", $clave, $nombre, $fecha_nac, $correo, $contrasena);
                $stmt->execute();
                break;
                
            case 'editar':
                $clave = $_POST['clave'];
                $nombre = $_POST['nombre'];
                $fecha_nac = $_POST['fecha_nac'];
                $correo = $_POST['correo'];
                $contrasena = !empty($_POST['contrasena']) ? password_hash($_POST['contrasena'], PASSWORD_DEFAULT) : $_POST['contrasena_actual'];
                $id_original = $_POST['id_original'];
                
                $query = "UPDATE CIUDADANO SET Clave_Electoral=?, Nombre_Ciudadano=?, FechaDeNacimiento=?, Correo=?, Contraseña=? WHERE Clave_Electoral=?";
                $stmt = $connect->prepare($query);
                $stmt->bind_param("ssssss", $clave, $nombre, $fecha_nac, $correo, $contrasena, $id_original);
                $stmt->execute();
                break;
                
            case 'eliminar':
                $clave = $_POST['clave'];
                $query = "DELETE FROM CIUDADANO WHERE Clave_Electoral=?";
                $stmt = $connect->prepare($query);
                $stmt->bind_param("s", $clave);
                $stmt->execute();
                break;
        }
    }
}

// Obtener todos los ciudadanos ordenados por Clave_Electoral ASC
$query = "SELECT * FROM CIUDADANO ORDER BY Clave_Electoral ASC";
$result = $connect->query($query);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Ciudadanos - VotaFácil MX</title>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/admin.css">
    <link rel="stylesheet" href="css/admin_ciudadano.css">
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
                <li><a href="admin_candidato.php">Candidatos</a></li>
                <li><a href="admin_ciudadano.php" class="active">Ciudadanos</a></li>
            </ul>
        </div>
    </div>

    <section class="admin-content">
        <div class="container">
            <div class="admin-header">
                <h1>Gestión de Ciudadanos</h1>
                <p>Administra los ciudadanos registrados en el sistema</p>
            </div>

            <div class="form-card">
                <h2>Agregar Nuevo Ciudadano</h2>
                <form method="POST" action="admin_ciudadano.php">
                    <input type="hidden" name="accion" value="agregar">
                    <div class="form-group">
                        <label>Clave Electoral:</label>
                        <input type="text" name="clave" required placeholder="Ej. CE1001">
                    </div>
                    <div class="form-group">
                        <label>Nombre Completo:</label>
                        <input type="text" name="nombre" required>
                    </div>
                    <div class="form-group">
                        <label>Fecha de Nacimiento:</label>
                        <input type="date" name="fecha_nac" required>
                    </div>
                    <div class="form-group">
                        <label>Correo Electrónico:</label>
                        <input type="email" name="correo" required>
                    </div>
                    <div class="form-group password-field">
                        <label>Contraseña:</label>
                        <input type="password" name="contrasena" id="contrasena" required>
                        <i class="fas fa-eye password-toggle" onclick="togglePassword('contrasena', this)"></i>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Agregar Ciudadano</button>
                    </div>
                </form>
            </div>

            <h2 class="section-title">Ciudadanos Registrados</h2>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Clave Electoral</th>
                        <th>Nombre</th>
                        <th>Fecha Nacimiento</th>
                        <th>Correo</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['Clave_Electoral']; ?></td>
                        <td><?php echo $row['Nombre_Ciudadano']; ?></td>
                        <td><?php echo date('d/m/Y', strtotime($row['FechaDeNacimiento'])); ?></td>
                        <td><?php echo $row['Correo']; ?></td>
                        <td class="actions">
                            <button onclick="mostrarEditar('<?php echo $row['Clave_Electoral']; ?>', '<?php echo addslashes($row['Nombre_Ciudadano']); ?>', '<?php echo $row['FechaDeNacimiento']; ?>', '<?php echo $row['Correo']; ?>', '<?php echo $row['Contraseña']; ?>')" class="btn btn-tertiary">Editar</button>
                            <form method="POST" action="admin_ciudadano.php" style="display:inline;">
                                <input type="hidden" name="accion" value="eliminar">
                                <input type="hidden" name="clave" value="<?php echo $row['Clave_Electoral']; ?>">
                                <button type="submit" class="btn btn-secondary" onclick="return confirm('¿Eliminar este ciudadano?')">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>

            <!-- Formulario de edición (oculto inicialmente) -->
            <div id="editarForm" class="form-card" style="display:none; margin-top:40px;">
                <h2>Editar Ciudadano</h2>
                <form method="POST" action="admin_ciudadano.php">
                    <input type="hidden" name="accion" value="editar">
                    <input type="hidden" name="id_original" id="id_original">
                    <input type="hidden" name="contrasena_actual" id="contrasena_actual">
                    <div class="form-group">
                        <label>Clave Electoral:</label>
                        <input type="text" name="clave" id="editar_clave" required>
                    </div>
                    <div class="form-group">
                        <label>Nombre Completo:</label>
                        <input type="text" name="nombre" id="editar_nombre" required>
                    </div>
                    <div class="form-group">
                        <label>Fecha de Nacimiento:</label>
                        <input type="date" name="fecha_nac" id="editar_fecha_nac" required>
                    </div>
                    <div class="form-group">
                        <label>Correo Electrónico:</label>
                        <input type="email" name="correo" id="editar_correo" required>
                    </div>
                    <div class="form-group password-field">
                        <label>Nueva Contraseña (dejar vacío para mantener la actual):</label>
                        <input type="password" name="contrasena" id="editar_contrasena">
                        <i class="fas fa-eye password-toggle" onclick="togglePassword('editar_contrasena', this)"></i>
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
        function mostrarEditar(clave, nombre, fecha_nac, correo, contrasena) {
            document.getElementById('id_original').value = clave;
            document.getElementById('editar_clave').value = clave;
            document.getElementById('editar_nombre').value = nombre;
            document.getElementById('editar_fecha_nac').value = fecha_nac;
            document.getElementById('editar_correo').value = correo;
            document.getElementById('contrasena_actual').value = contrasena;
            document.getElementById('editarForm').style.display = 'block';
            window.scrollTo({
                top: document.body.scrollHeight,
                behavior: 'smooth'
            });
        }
        
        function ocultarEditar() {
            document.getElementById('editarForm').style.display = 'none';
        }
        
        function togglePassword(id, icon) {
            const input = document.getElementById(id);
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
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