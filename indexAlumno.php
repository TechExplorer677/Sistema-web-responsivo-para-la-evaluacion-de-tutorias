<?php
header("Cache-Control: no-cache, no-store, must-revalidate"); // HTTP 1.1.
header("Pragma: no-cache"); // HTTP 1.0.
header("Expires: 0"); // Proxies.
session_name('ALUMNO_SESSID');
session_start();

// Verificar si no hay sesión activa o si el rol no es 'admin'
if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] !== 'alumno') {
    header("Location: login.php");
    exit();
}

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Alumno</title>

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
    <link href="css/styleIndexAlumno.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
     <script src="alumnoEliminar.js"></script>
</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="indexAlumno.php">
                <div class="sidebar-brand-icon ">
                    <img class="img-fluid rounded-circle" src="img/TecTacambaro.png" style="max-height: 50px;">
                </div>
                <div class="sidebar-brand-text mx-3">Alumno<sup></sup></div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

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
                                <span class="d-none d-md-inline">Evaluación de Tutorías</span>
                                <span class="d-md-none d-inline">Tutorías</span>
                            </h3>
                        </div>

                        <!-- Información del usuario -->
                        <ul class="navbar-nav ml-auto">
                            <div class="topbar-divider d-none d-sm-block"></div>
                            <li class="nav-item dropdown no-arrow">
                                <a class="nav-link dropdown-toggle d-flex align-items-center py-0" href="#" id="userDropdown"
                                   role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <span class="mr-2 text-gray-800 font-weight-bold text-truncate" style="max-width: 150px;">
                                        <?php 
                                            echo isset($_SESSION['nombre']) ? $_SESSION['nombre'] . " " : ""; 
                                            echo isset($_SESSION['apellido']) ? $_SESSION['apellido'] : "";
                                        ?>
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
                <!-- Begin Page Content -->
                <div class="container-fluid">
                    <div class="container-fluid">
                        <div class="card shadow-sm border-0 rounded" style="max-width: 90%; margin: 0 auto;">
                            <div class="card-body p-4">
                                <div class="container titulo">
                                    <h2 class="h4 text-primary "><strong>Tutor Asignado</strong></h2>
                                </div>
                                <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                                    <!-- Tabla que muestra la información de los tutores asignados al alumno -->
                                    <table id="tablax" class="table table-striped table-bordered" style="width:100%">
                                        <thead class="custom-header">
                                            <!-- Encabezados de la tabla -->
                                            <th>Nombre del Tutor</th>
                                            <th>Materia</th>
                                            <th>Evaluar</th>
                                        </thead>
                                        <tbody>
                                            <?php
                                            // Incluye el archivo de conexión a la base de datos
                                            require("conexion.php");
                                            // Establece la conexión con la base de datos
                                            $con = conectar();
                                            
                                            // Obtiene el nombre del alumno de la sesión
                                            $nombreAlumno = $_SESSION['nombre']; 
                                            
                                            // CONSULTA 1: Obtiene el nombre del tutor y matrícula del alumno actual
                                            // Busca en la tabla 'alumno' el tutor asignado a este alumno
                                            $sqlAlumno = $con->query("SELECT Nombre_tutor, No_Control FROM alumno WHERE nombre_alumno = '$nombreAlumno'");
                                            $alumnoData = $sqlAlumno->fetch_assoc(); // Obtiene los datos del alumno
                                            $nombreTutor = $alumnoData['Nombre_tutor']; // Extrae el nombre del tutor
                                            $matriculaAlumno = $alumnoData['No_Control']; // Extrae la matrícula del alumno
                                            
                                            // CONSULTA 2: Obtiene los detalles del tutor desde la tabla 'asignar'
                                            // Busca toda la información del tutor (materia, carrera, semestre) usando el nombre obtenido antes
                                            $sql = $con->query("SELECT ID_Tutor, Nombre_tutor, Materia 
                                                                FROM asignar 
                                                                WHERE Nombre_tutor = '$nombreTutor'");
                                            
                                            // Verifica si se encontraron resultados
                                            if ($sql->num_rows > 0) {
                                                // Recorre cada registro del tutor encontrado (puede haber más de uno)
                                                while ($resultado = $sql->fetch_assoc()) {
                                                    $idTutor = $resultado['ID_Tutor']; // Obtiene el ID del tutor actual
                                                    
                                                    // CONSULTA 3: Busca en la tabla 'respuestas' si ya existe una evaluación de este alumno a este tutor
                                                    $checkEvaluacion = $con->query("SELECT * FROM respuestas 
                                                                                   WHERE No_Control = '$matriculaAlumno' 
                                                                                   AND ID_Tutor = '$idTutor'");
                                                    
                                                    // Determina si el alumno ya evaluó (true) o no (false)
                                                    $yaEvaluado = $checkEvaluacion->num_rows > 0;
                                            ?>
                                                    <!-- Fila de la tabla para cada tutor encontrado -->
                                                    <tr>
                                                        <!-- Celda con el nombre del tutor -->
                                                        <th scope="row">
                                                            <?php echo $resultado['Nombre_tutor'] ?>
                                                        </th>
                                                        <!-- Celda con la materia que imparte el tutor -->
                                                        <th scope="row">
                                                            <?php echo $resultado['Materia'] ?>
                                                        </th> 
                                                        <!-- Celda con el botón de evaluación -->
                                                        <th class="text-center">
                                                            <?php if ($yaEvaluado): ?>
                                                                <!-- Muestra botón deshabilitado si ya evaluó -->
                                                                <button class="btn btn-secondary" disabled>
                                                                    <i class="fas fa-check"></i> Ya evaluado
                                                                </button>
                                                            <?php else: ?>
                                                                <!-- Muestra botón activo si no ha evaluado -->
                                                                <!-- Al hacer click redirige a instructivo.php con el ID del tutor como parámetro -->
                                                                <button onclick="location.href='instructivo.php?tutor=<?php echo $idTutor; ?>'" 
                                                                        class="btn btn-primary btn-evaluar"
                                                                        data-toggle="tooltip" 
                                                                        title="Evaluar tutor">
                                                                    <i class="fas fa-clipboard-check"></i> Evaluar
                                                                </button>
                                                            <?php endif; ?>
                                                        </th>
                                                    </tr>
                                            <?php
                                                }
                                            } else {
                                                // Mensaje que se muestra si no se encontraron tutores asignados
                                                echo '<tr><td colspan="5" class="text-center">No tienes un tutor asignado</td></tr>';
                                            }
                                            ?>
                                        </tbody>
                                    </table>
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
                    <a class="btn btn-primary" href="CerrarSesionAlumno.php">
                        <i class="fas fa-sign-out-alt mr-1"></i> Cerrar sesión
                    </a>
                </div>
            </div>
        </div>
    </div>>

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
        $(document).ready(function() {
            var table = $('#tablax').DataTable({
                scrollY: "400px",
                scrollX: true,
                scrollCollapse: true,
                fixedHeader: {
                    header: true,
                    headerOffset: 0
                },
                paging: false,
                searching: false,
                ordering: false,
                info: false,
                language: {
                    url: "//cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json",
                    emptyTable: "No tienes tutor asignado.",
                }
            });

            // Ajustar columnas al cargar y al redimensionar
            table.columns.adjust();
            
            $(window).on('resize', function() {
                table.columns.adjust();
            });

           
            $('.dataTables_scrollBody').on('scroll', function() {
                $('.dataTables_scrollHead').scrollLeft($(this).scrollLeft());
            });
        });
    </script>


</body>

</html>