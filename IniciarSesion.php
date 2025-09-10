<?php 
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    if (basename($_SERVER['PHP_SELF']) !== 'login.php') {
        header("Location: login.php");
    } else {
        header('HTTP/1.1 403 Forbidden');
    }
    exit();
}
// Incluye el archivo de conexión a la base de datos
include("conexion.php");

// Establece la conexión con la base de datos
$conn = conectar();

// Obtiene los datos del formulario de login
$email = $_POST['correo'];
$password = $_POST['password']; 

// Verifica si hay error en la conexión a la base de datos
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

/*
 * Consulta combinada que busca coincidencias en ambas tablas (alumno y usuarios)
 * usando UNION para combinar los resultados. Se busca por correo y contraseña.
 * Para alumnos: recupera ID, No_Control, nombre, apellido y establece tipo 'alumno'
 * Para usuarios: recupera ID, nombre, y su Rol como tipo (admin, etc.)
 */
$query = $conn->prepare("
    SELECT ID_Alumno AS id, No_Control AS control, Nombre_Alumno AS nombre, AP_Alumno AS apellido, 'alumno' AS tipo 
    FROM alumno 
    WHERE Correo = ? AND Contrasena = ?
    UNION
    SELECT ID_Usuario AS id, '' AS control, Nombre_Usuario AS nombre, '' AS apellido, Rol AS tipo 
    FROM usuarios 
    WHERE Correo_Usuario = ? AND Contrasena_Usuario = ?
");

// Asocia los parámetros a la consulta preparada (4 strings: email y password para ambas tablas)
$query->bind_param("ssss", $email, $password, $email, $password);

// Ejecuta la consulta preparada
$query->execute();

// Obtiene el resultado de la consulta
$result = $query->get_result();

// Verifica si se encontró algún registro coincidente
if ($row = $result->fetch_assoc()) {
    // CONSULTAR ESTADO DE EVALUACIÓN (SOLO PARA ALUMNOS)
    if ($row['tipo'] == 'alumno') {
        $sql_evaluacion = $conn->query("SELECT evaluacion_disponible FROM configuracion_evaluacion WHERE Id_Configuracion = 1");
        $estado_evaluacion = $sql_evaluacion->fetch_assoc()['evaluacion_disponible'];
        
        if (!$estado_evaluacion) {
            session_start();
            $_SESSION["mensaje"] = "La evaluación de tutores no está disponible actualmente. Por favor, inténtalo más tarde.";
            header("Location: login.php");
            exit();
        }
    }
    
    // CONFIGURAR SESIÓN
    if ($row['tipo'] == 'alumno') {
        session_name('ALUMNO_SESSID');
    } elseif ($row['tipo'] == 'Admin' || $row['tipo'] == 'SuperAdmin') {
        session_name('ADMIN_SESSID');
    }
     
    session_start();
    $_SESSION['id'] = $row['id'];
    $_SESSION['nombre'] = $row['nombre'];
    $_SESSION['apellido'] = $row['apellido'] ?? '';
    $_SESSION['tipo'] = $row['tipo'];
    $_SESSION['control'] = $row['control'] ?? '';

    // Redirección
    if ($row['tipo'] == 'alumno') {
        header("Location: indexAlumno.php");
    } else {
        header("Location: index.php");
    }
    exit();
} else {
    // Si no se encontraron coincidencias, muestra mensaje de error
    session_start();
    $_SESSION["mensaje"] = "Correo o contraseña incorrectos";
    header("Location: login.php");
    exit();
}

// Cierra la conexión a la base de datos
$conn->close();
?>