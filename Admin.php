<?php
    session_name('ADMIN_SESSID');
    session_start();
    // Verificar si no hay sesión activa o si el rol no es 'SuperAdmin'
    if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] !== 'SuperAdmin') {
        echo '<script>window.location.href = "login.php";</script>';
        exit();
    }
    // Consultar estado actual de la evaluación
    require_once("conexion.php");
    $con = conectar();
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Registro de administrador</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.3/css/bootstrap.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

   
    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="css/styleAdmin.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="CRUD/AdminEliminar.js"></script>
    
</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

         <!-- Sidebar -->
        <ul class="navbar-nav sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.php">
                <div class="sidebar-brand-icon ">
                    <img class="img-fluid rounded-circle" src="img/TecTacambaro.png" style="max-height: 50px;">
                </div>
                <div class="sidebar-brand-text ">Administrador</div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item active">
                <a class="nav-link" href="index.php">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Inicio</span>
                </a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading">
                Panel de control
            </div>

            <!-- Nav Item - Pages Collapse Menu -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo"
                    aria-expanded="true" aria-controls="collapseTwo">
                    <i class="fas fa-user-plus"></i>
                    <span>Registro</span>
                </a>
                <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Registro de:</h6>
                        <a class="collapse-item" href="profesor.php"><i class="fas fa-chalkboard-teacher me-1"></i> Tutor</a>
                        <a class="collapse-item" href="alumno.php"><i class="fas fa-user-graduate me-1"></i> Alumno</a>
                        <?php if (isset($_SESSION['tipo']) && $_SESSION['tipo'] === 'SuperAdmin'): ?>
                            <a class="collapse-item" href="Admin.php"><i class="fas fa-user-shield me-1"></i> Administrador</a>
                        <?php endif; ?>
                    </div>
                </div>
            </li>
            <!-- Nav Item - Asignación -->
            <li class="nav-item">
                <a class="nav-link" href="asignar.php">
                    <i class="fas fa-user-check"></i>
                    <span>Asignar Tutores</span>
                </a>
            </li>
            <!-- Nav Item - Utilities Collapse Menu -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseUtilities"
                    aria-expanded="true" aria-controls="collapseUtilities">
                    <i class="fas fa-chart-bar"></i>
                    <span>Reportes</span>
                </a>
                <div id="collapseUtilities" class="collapse" aria-labelledby="headingUtilities"
                    data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Generar reportes:</h6>
                        <a class="collapse-item" href="Reportestutor.php"><i class="fas fa-chalkboard-teacher me-1"></i> Por Tutor</a>
                        <a class="collapse-item" href="ReporteCarrera.php"><i class="fas fa-graduation-cap me-1"></i> Por Carrera</a>
                        <a class="collapse-item" href="ReporteGeneral.php"><i class="fas fa-file-alt me-1"></i> General</a>
                    </div>
                </div>
            </li>
            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                        <!-- Botón para sidebar en móviles -->
                        <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-2">
                            <i class="fa fa-bars"></i>
                        </button>

                        <!-- Contenedor principal flexible -->
                        <div class="d-flex justify-content-between w-100 align-items-center">
                            <!-- Título responsive -->
                            <div class="d-flex align-items-center flex-grow-1" style="min-width: 0;">
                                <!-- Icono que se ajusta según tamaño -->
                                <i class="fas fa-user-graduate text-primary mr-2 
                                   fa-lg
                                   d-none d-sm-inline-block
                                   d-md-none
                                   d-lg-inline-block"></i>
                                
                                <!-- Título con comportamiento responsive -->
                                <h3 class="mb-0 text-gray-800 font-weight-bold text-truncate" style="max-width: 100%;">
                                    <span class="d-none d-md-inline">Sistema de Evaluación de Tutorías</span>
                                    <span class="d-md-none d-inline">Sistema de Tutorías</span>
                                </h3>
                            </div>

                            <!-- Información del usuario -->
                            <ul class="navbar-nav ml-auto">
                                <div class="topbar-divider d-none d-sm-block"></div>
                                <li class="nav-item dropdown no-arrow">
                                    <a class="nav-link dropdown-toggle d-flex align-items-center py-0" href="#" id="userDropdown"
                                       role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <span class="mr-2 text-gray-800 font-weight-bold text-truncate d-none d-md-inline" style="max-width: 120px;">
                                            <?php echo $_SESSION['nombre'] ?>
                                        </span>
                                        <img class="img-profile rounded-circle" src="img/TecTacambaro.png" style="width: 32px; height: 32px;">
                                    </a>
                                    <!-- Dropdown menu -->
                                    <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                         aria-labelledby="userDropdown">
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                            <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                            Cerrar Sesión
                                        </a>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </nav>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                   <div class="container-fluid">
                        <!-- Contenedor principal de la tarjeta -->
                        <div class="card shadow-sm border-0 rounded" style="max-width: 100%; margin: 0 auto;">
                            <div class="card-body p-4">
                                <!-- Título del formulario -->
                                <div class="report-header text-center">
                                    <h3 class="report-title fas fa-user-lock me-2 "> Sección de Administrador</h3>
                                </div>
                                <!-- Mensaje de éxito -->
                                <?php if (isset($_SESSION['msj'])): ?>
                                    <?php $respuesta = $_SESSION['msj']; unset($_SESSION['msj']); ?>
                                    <script>
                                        Swal.fire({
                                            position: "center",
                                            icon: "success",
                                            title: "<?php echo $respuesta; ?>",
                                            showConfirmButton: false,
                                            timer: 2500
                                        });
                                    </script>
                                <?php endif; ?>
                                
                                <!-- Mensaje de error -->
                                <?php if (isset($_SESSION['msj1'])): ?>
                                    <?php $respuesta1 = $_SESSION['msj1']; unset($_SESSION['msj1']); ?>
                                    <script>
                                        Swal.fire({
                                            icon: "error",
                                            title: "Error",
                                            text: "<?php echo $respuesta1; ?>",
                                            showConfirmButton: false,
                                            timer: 2500
                                        });
                                    </script>
                                <?php endif; ?>
                                
                                <!-- Formulario para registrar alumnos -->
                                <form action="CRUD/REAdmin.php" method="POST" id="formularioAdmin" class="compact-form">
                                    <input type="hidden" id="id" name="id">
                                    
                                    <!-- Fila 1: No. Control y Correo -->
                                    <div class="row g-2 mb-3">
                                        <!-- Campo No. Control -->
                                        <div class="col-md-6">
                                            <div class="form-section p-3 border rounded h-100">
                                                <label for="identificador" class="form-label small"><strong>IDENTIFICADOR</strong></label>
                                                <input 
                                                    type="text" 
                                                    name="identificador" 
                                                    id="identificador" 
                                                    class="form-control form-control-sm" 
                                                    oninput="actualizarCorreo();"
                                                    required
                                                    autocomplete="off">
                                            </div>
                                        </div>
                                        
                                        <!-- Campo Correo (generado automáticamente) -->
                                        <div class="col-md-6">
                                            <div class="form-section p-3 border rounded h-100">
                                                <label for="correo" class="form-label small"><strong>CORREO</strong></label>
                                                <div class="input-group input-group-sm">
                                                    <input type="text" name="correo" id="correo" class="form-control form-control-sm" readonly value="@itstacambaro.edu.mx" autocomplete="off">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Fila 2: Nombre, Apellidos y Contraseña -->
                                    <div class="row g-2 mb-3">
                                        <!-- Campo Nombre -->
                                        <div class="col-md-4">
                                            <div class="form-section p-3 border rounded h-100">
                                                <label for="nombre" class="form-label small"><strong>NOMBRE COMPLETO</strong></label>
                                                <input type="text" id="nombre" class="form-control form-control-sm" name="nombre" required pattern="[A-Za-zÁÉÍÓÚáéíóúñÑ ]+" title="Solo letras permitidas" autocomplete="off">
                                            </div>
                                        </div>
                                        
                                        <!-- Campo Apellidos -->
                                        <div class="col-md-4">
                                            <div class="form-section p-3 border rounded h-100">
                                                <label for="rol" class="form-label small"><strong>ROL</strong></label>
                                                <select class="form-select form-select-sm" name="rol" id="rol" required>
                                                    <option value="" selected disabled>-- Seleccione --</option>
                                                    <option value="Admin">Admin</option>
                                                    <option value="SuperAdmin">SuperAdmin</option>
                                                </select>
                                            </div>
                                        </div>
                                        
                                        <!-- Campo Contraseña (oculto inicialmente) -->
                                        <div class="col-md-4">
                                            <div class="form-section p-3 border rounded h-100" id="passwordContainer" style="display: none;">
                                                <label for="password" class="form-label small"><strong>CONTRASEÑA</strong></label>
                                                <div class="input-group input-group-sm">
                                                    <input type="text" id="password" name="password" class="form-control form-control-sm">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Botón Registrar -->
                                    <div class="text-center mt-3">
                                        <button type="button" class="btn btn-primary px-4" name="registro" onclick="generarContrasena()" id="btnRegistrar">Registrar</button>
                                    </div>
                                </form>

                                <!-- Separador visual -->
                                <hr class="sidebar-divider">
                                <hr class="sidebar-divider">
                                
                                <!-- Sección de alumnos registrados -->
                                <h2 class="h3 mb-4 mt-3">Administrador Registrado</h2>
                                
                                <!-- Tabla de alumnos -->
                                <table id="tablax" class="table table-striped table-bordered" style="width:100%">
                                    <thead class="custom-header">
                                        <th>Nombre</th>
                                        <th>Correo</th>
                                        <th>Tipo</th>
                                        <th>Contrasena</th>
                                        <th>Modificar</th>
                                        <th>Eliminar</th>
                                    </thead>
                                    <tbody>
                                        <?php
                                        

                                        // Consulta para obtener todos los alumnos
                                        $sql = $con->query("SELECT ID_Usuario, Nombre_Usuario, Correo_Usuario, Rol, Contrasena_Usuario, identificador FROM usuarios");

                                        // Mostrar cada alumno en la tabla
                                        while ($resultado = $sql->fetch_assoc()) {
                                        ?>
                                            <tr>
                                                <!-- Datos del admin -->
                                                <th scope="row"><?php echo $resultado['Nombre_Usuario'] ?></th>
                                                <th scope="row"><?php echo $resultado['Correo_Usuario'] ?></th> 
                                                <th scope="row"><?php echo $resultado['Rol'] ?></th> 
                                                <th scope="row"><?php echo $resultado['Contrasena_Usuario'] ?></th>
                                                
                                                <!-- Botones de acción -->
                                                <th>
                                                    <!-- Botón Editar -->
                                                    <button type="button" class="btn btn-warning editar" 
                                                        data-id="<?php echo $resultado['ID_Usuario']; ?>"
                                                        data-nombre="<?php echo $resultado['Nombre_Usuario']; ?>"
                                                        data-correo="<?php echo $resultado['Correo_Usuario']; ?>"
                                                        data-rol="<?php echo $resultado['Rol']; ?>"
                                                        data-pass="<?php echo $resultado['Contrasena_Usuario']; ?>" 
                                                        data-ident="<?php echo $resultado['identificador']; ?>" 
                                                        data-bs-toggle="tooltip" title="Modificar los datos del tutor">
                                                        <i class="fas fa-edit"></i>
                                                    </button> 
                                                </th>
                                                <th>
                                                    <!-- Botón Eliminar -->
                                                    <a onclick="alerta_eliminar(<?php echo $resultado['ID_Usuario'] ?>,'<?php echo $resultado['Nombre_Usuario'] ?>')" 
                                                       class="btn btn-danger text-white"  
                                                       data-bs-toggle="tooltip" 
                                                       title="Eliminar los datos del alumno">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </a>
                                                </th>
                                            </tr>
                                        <?php
                                        }
                                        ?>
                                    </tbody>
                                </table>
                                <div class="mt-3 d-flex gap-2">
                                    <!-- Botón Borrar Alumnos -->
                                    <button type="button" class="btn btn-danger" onclick="confirmTruncate()">
                                        <i class="fas fa-trash-alt me-2"></i> Borrar Admin
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>   
                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; Todos los derechos reservados 2025</span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

     <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="exampleModalLabel">¿Listo para salir?</h5>
                    <button class="close text-white" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    Selecciona "Cerrar sesión" si estás seguro de terminar tu sesión actual.
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">
                        <i class="fas fa-times mr-1"></i> Cancelar
                    </button>
                    <a class="btn btn-primary" href="CerrarSesion.php">
                        <i class="fas fa-sign-out-alt mr-1"></i> Cerrar sesión
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

    <!-- Page level plugins -->
    <script src="vendor/chart.js/Chart.min.js"></script>

    <!-- Page level custom scripts -->
    <script src="js/demo/chart-area-demo.js"></script>
    <script src="js/demo/chart-pie-demo.js"></script>
    <script src="https://code.jquery.com/jquery-3.4.1.js" integrity="sha256-WpOohJOqMqqyKL9FccASB9O0KwACQJpFTUBLTYOVvVU=" crossorigin="anonymous">
    </script>
    <!-- DATATABLES -->
    <script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js">
    </script>
    <!-- BOOTSTRAP -->
    <script src="https://cdn.datatables.net/1.10.20/js/dataTables.bootstrap4.min.js">
    </script>
    <script>
    function generarContrasena() {
        // Verificar si el formulario está en modo registro o edición
        let botonRegistrar = document.getElementById("btnRegistrar");
        
        if (botonRegistrar.textContent === "Registrar") {
            // Solo generar la contraseña si el formulario está en modo registro
            fetch("generar_contrasena.php")
                .then(response => response.text())
                .then(data => {
                    // Asignar la contraseña generada al campo de entrada
                    document.getElementById("password").value = data;

                    // Enviar el formulario después de haber asignado la contraseña
                    document.getElementById("formularioAdmin").submit();
                })
                .catch(error => {
                    console.error("Error al generar la contraseña:", error);
                });
        } else {
            // Si está en modo edición, simplemente enviar el formulario sin generar nueva contraseña
            document.getElementById("formularioAdmin").submit();
        }
    }
</script>


    </script>
    <script>
        function actualizarCorreo() {
            let identificador = document.getElementById('identificador').value;
            let correo = document.getElementById('correo');

            correo.value = (identificador ? identificador : '') + "@itstacambaro.edu.mx";
        }
    </script>

    <!--Configuracion de la tabla-->
    <!-- -->
    <script>
        $(document).ready(function() {
            $('#tablax').DataTable({
                language: {
                    processing: "Tratamiento en curso...",
                    search: "Buscar&nbsp;:",
                    lengthMenu: "Agrupar de <select style='width: 80px;'><option value='10'>10</option><option value='15'>15</option><option value='20'>20</option><option value='25'>25</option><option value='-1'>Todos</option></select> datos",
                    info: "Mostrando _START_ a _END_ de _TOTAL_ registros",
                    infoEmpty: "No existen datos.",
                    infoFiltered: "(filtrado de _MAX_ elementos en total)",
                    infoPostFix: "",
                    loadingRecords: "Cargando...",
                    zeroRecords: "No se encontraron datos con tu busqueda",
                    emptyTable: "No hay datos disponibles en la tabla.",
                    paginate: {
                        first: "Primero",
                        previous: "Anterior",
                        next: "Siguiente",
                        last: "Ultimo"
                    },
                    aria: {
                        sortAscending: ": active para ordenar la columna en orden ascendente",
                        sortDescending: ": active para ordenar la columna en orden descendente"
                    }
                },
                scrollY: 400,
                scrollX: true,
                lengthMenu: [
                    [10, 15, 20, 25, -1],
                    [10, 15, 20, 25, "All"]
                ],
            });
        });
    </script>
     <script>
         document.addEventListener("DOMContentLoaded", function () {
            let botonesEditar = document.querySelectorAll(".editar");

            botonesEditar.forEach(boton => {
                boton.addEventListener("click", function () {

                    document.getElementById("passwordContainer").style.display = "block";
                    // Obtener los datos del alumno desde los atributos data-*
                    let id = this.getAttribute("data-id");
                    let nombre = this.getAttribute("data-nombre");
                    let correo = this.getAttribute("data-correo");
                    let rol = this.getAttribute("data-rol");
                    let pass = this.getAttribute("data-pass");
                    let ident = this.getAttribute("data-ident");
                    

                    // Asignar los valores al formulario
                    document.getElementById("id").value = id;
                    document.getElementById("nombre").value = nombre;
                    document.getElementById("correo").value = correo;
                    document.getElementById("rol").value = rol;
                    document.getElementById("password").value = pass;
                    document.getElementById("identificador").value = ident;
                    // Cambiar el texto y comportamiento del botón "Registrar"
                    let botonRegistrar = document.getElementById("btnRegistrar");
                    botonRegistrar.textContent = "Editar";  // Cambiar texto a "Editar"
                    botonRegistrar.setAttribute("name", "editar");  // Cambiar el name para identificar la acción

                    // Cambiar la acción del formulario a "editar"
                    document.getElementById("formularioAdmin").setAttribute("action", "CRUD/editarAdmin.php");
                    window.scrollTo({
                        top: 0,
                        behavior: 'smooth' // Desplazamiento suave
                    });
                });
            });
        });
    </script>
    <script>
        function confirmTruncate() {
            Swal.fire({
                title: '¿Estás seguro?',
                text: '¡Esta acción borrará permanentemente los registros!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "Truncate/truncateAdmin.php";
                }
            });
        }
    </script>
    
</body>

</html>