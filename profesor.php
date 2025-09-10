<?php
    require_once 'ChecarSesion.php'; 
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Registro de tutor</title>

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
    <link href="css/styleTutor.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
     <script src="tutoreliminar.js"></script>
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

                    <!-- REGISTRO -->
                    <div class="container">
                            <div class="card shadow-lg border-0 rounded" style="max-width: 100%; margin: 0 auto;">
                                <div class="card-body p-4">
                                  <div class="report-header text-center">
                                    <h3 class="report-title fas fa-chalkboard-teacher me-2"> Sección de Tutor</h3>
                                </div>
                                <?php

                                   if (isset($_SESSION['msj'])) {
                                    $respuesta = $_SESSION['msj'];
                                    unset($_SESSION['msj']); ?>
                                    <script>
                                          Swal.fire({
                                          position: "center",
                                          icon: "success",
                                          title: "<?php echo $respuesta; ?>",
                                          showConfirmButton: false,
                                          timer: 2500
                                          });
                                     </script>
                                    <?php
                                    }
                                 ?>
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
                                        <?php 
                                    endif;
                                     ?>
                                <div class="card-body">
                                    <!--Formulario registrar profesor-->
                                    <form action="REtutor.php" method="POST" class="compact-form">
                                    
                                        <input type="hidden" id="id" name="id">
                                            <!-- Apellido Paterno -->
                                        <div class="row g-2 mb-3">
                                            <div class="col-md-6">
                                                <div class="form-section p-3 border rounded h-100">
                                                    <label for="Numero"  class="form-label small"><strong>Nombre</strong></label>
                                                    <input type="text" id="nombre" autocomplete="off" class="form-control" name="nombre" id="nombre" placeholder="Ingrese el nombre de profesor(a)" required>
                                                </div>
                                            </div>
                                           <div class="col-md-6">
                                                <div class="form-section p-3 border rounded h-100">
                                                    <label for="tipoP" class="form-label small"><strong>Carrera</strong></label>
                                                    <select class="form-select form-select-sm" name="carrera" id="carrera" required>
                                                        <option value="" selected disabled>--Seleccionar carrera del profesor(a)--</option>
                                                        <option value="ISC">ISC</option>
                                                        <option value="IG">IG</option>
                                                        <option value="IM">IM</option>
                                                        <option value="IA">IA</option>
                                                        <option value="IIA">IIA</option>
                                                        <option value="IIAS">IIAS</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div><!-- fin row -->


                                        <div class="text-center">
                                            <button type="submit" class="btn btn-primary btn-lg" name="registro" id="btnRegistrar">Registrarse</button>

                                        </div>
                                    </form>
                                    <hr class="sidebar-divider">
                                    <hr class="sidebar-divider">
                                    <!-- TABLA -->
                                    <h2 class="h3 mb-4">Tutores Registrados</h2>
                                <table id="tablax" class="table table-striped table-bordered" style="width:100%">
                                        <thead class="custom-header">
                                        
                                            <th>Nombre</th>
                                            <th>Carrera</th>
                                            <th>Modificar</th>
                                            <th>Eliminar</th>
                                        </thead>
                                        <tbody>
                                            <?php
                                            require("conexion.php");
                                            $con = conectar();

                                            $sql = $con->query("SELECT ID_Tutor, Nombre, Carrera FROM tutor");

                                            while ($resultado = $sql->fetch_assoc()) {
                                            ?>
                                                <tr>
                                                    
                                                    <th scope="row">
                                                        <?php echo $resultado['Nombre'] ?>
                                                    </th>
                                                    <th scope="row">
                                                        <?php echo $resultado['Carrera'] ?>
                                                    </th>
                                                    <th>
                                                        <!-- Boton editar para almacenar datos del tutor en atributos personalizados -->
                                                      <button class="btn btn-warning editar" 
                                                        data-id="<?php echo $resultado['ID_Tutor']; ?>"
                                                        data-nombre="<?php echo $resultado['Nombre']; ?>"
                                                        data-carrera="<?php echo $resultado['Carrera']; ?>"  
                                                        data-bs-toggle="tooltip" title="Modificar los datos del tutor">
                                                         <i class="fas fa-edit"></i>
                                                      </button> 
                                                    </th>
                                                    <th>
                                                      <a  onclick="alerta_eliminar(<?php echo $resultado['ID_Tutor'] ?>,'<?php echo $resultado['Nombre'] ?>')" class="btn btn-danger text-white"  data-bs-toggle="tooltip" title="Eliminar los datos del tutor"><i class="fas fa-trash-alt"></i></a>

                                                    </th>

                                                </tr>
                                            <?php
                                            }
                                            ?>
                                        </tbody>
                                </table>
                                <!-- Botón Truncate -->
                                <div class="mt-3">
                                    <button type="button" class="btn btn-danger" onclick="confirmTruncate()"><i class="fas fa-trash-alt me-2"></i> Borrar tutores</button>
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
                responsive: true
            });
        });
    </script>
     <script>
            document.addEventListener("DOMContentLoaded", function () {
            // Capturar todos los botones de editar
            let botonesEditar = document.querySelectorAll(".editar");
             
            botonesEditar.forEach(boton => {
                boton.addEventListener("click", function () {
                    // Obtener datos del usuario desde los atributos data-*
                    let id = this.getAttribute("data-id");
                    let nombre = this.getAttribute("data-nombre");
                    let carrera = this.getAttribute("data-carrera");

                    // Asignar los valores a los inputs del formulario
                    document.getElementById("id").value = id;
                    document.getElementById("nombre").value = nombre;
                    document.getElementById("carrera").value = carrera;

                    // Cambiar el texto y comportamiento del botón
                    let botonRegistrar = document.getElementById("btnRegistrar");
                    botonRegistrar.textContent = "Editar";  // Cambiar texto a "Editar"
                    botonRegistrar.setAttribute("name", "editar");  // Cambiar el name para identificar la acción
                     // Hacer scroll al principio del formulario
                    window.scrollTo({
                        top: 0,
                        behavior: 'smooth' // Desplazamiento suave
                    });
                });
            });
        });
    </script>
    <script>
      document.getElementById("nombre").addEventListener("input", function() {
        this.value = this.value.replace(/[^a-zA-Z\s]/g, '');       // Solo letras y espacios
        this.value = this.value.replace(/\s+/g, ' ');              // Elimina espacios extras
        this.value = this.value.replace(/\b\w/g, l => l.toUpperCase()); // Mayúscula inicial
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
                    window.location.href = "Truncate/truncateTutor.php";
                }
            });
        }
    </script>
</body>

</html>