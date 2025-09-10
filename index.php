<?php
require_once 'ChecarSesion.php'; 
// Consultar estado actual de la evaluación
require_once("conexion.php");
$con = conectar();
$sql = $con->query("SELECT evaluacion_disponible FROM configuracion_evaluacion WHERE Id_Configuracion = 1");
$estado_evaluacion = $sql->fetch_assoc()['evaluacion_disponible'] ?? 0;
?>
<!DOCTYPE html> 
<html lang="en"> 

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Panel de Administración</title>


    <!-- Fonts -->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    
    <!-- CSS Libraries -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    
    <!-- Custom Styles -->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="css/styleIndex.css" rel="stylesheet">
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
                                        <a class="dropdown-item" href="#" onclick="toggleEvaluacion()">
                                            <i class="fas fa-<?= $estado_evaluacion ? 'lock' : 'lock-open' ?> mr-2"></i>
                                            <?= $estado_evaluacion ? 'Deshabilitar Evaluación' : 'Habilitar Evaluación' ?>
                                        </a>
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
                <div class="container-fluid animate-fade">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">
                            <i class="fas fa-user-graduate mr-2"></i>Estado de Evaluación de Alumnos
                        </h1>
                        <div class="d-flex">
                            <span class="badge bg-<?= $estado_evaluacion ? 'success' : 'danger' ?> align-self-center mr-3">
                                Evaluación <?= $estado_evaluacion ? 'Habilitada' : 'Deshabilitada' ?>
                            </span>
                        </div>
                    </div>

                    <!-- Content Row -->
                    <div class="row mb-4">
                        <div class="col-xl-3 col-md-6 mb-4">
                           <div class="card border-left-primary shadow h-100 py-2" style="border-left-color: #6f42c1 !important;">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: #6f42c1;">
                                                <i></i> ALUMNOS REGISTRADOS
                                            </div>
                                            <div class="h5 mb-0 font-weight-bold">
                                                <?php 
                                                    $sql = $con->query("SELECT COUNT(*) as total FROM alumno");
                                                    echo $sql->fetch_assoc()['total'];
                                                ?>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-users fa-2x" style="color: #6f42c1;"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Alumnos Evaluados</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                <?php 
                                                    $sql = $con->query("SELECT COUNT(DISTINCT No_Control) as total FROM respuestas");
                                                    echo $sql->fetch_assoc()['total'];
                                                ?>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-check-circle fa-2x text-success "></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-warning shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                                Pendientes por Evaluar</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                <?php 
                                                    $sql = $con->query("SELECT COUNT(a.No_Control) as total FROM alumno a LEFT JOIN respuestas e ON a.No_Control = e.No_Control WHERE e.ID_Evaluacion IS NULL");
                                                    echo $sql->fetch_assoc()['total'];
                                                ?>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-exclamation-circle fa-2x text-warning"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                                Porcentaje Completado</div>
                                            <div class="row no-gutters align-items-center">
                                                <div class="col-auto">
                                                    <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800">
                                                        <?php 
                                                            $total = $con->query("SELECT COUNT(*) as total FROM alumno")->fetch_assoc()['total'];
                                                            $evaluados = $con->query("SELECT COUNT(DISTINCT No_Control) as total FROM respuestas")->fetch_assoc()['total'];
                                                            echo $total > 0 ? round(($evaluados / $total) * 100, 1) : 0;
                                                        ?>%
                                                    </div>
                                                </div>
                                                <div class="col">
                                                    <div class="progress progress-sm mr-2">
                                                        <div class="progress-bar bg-info" role="progressbar"
                                                            style="width: <?= $total > 0 ? ($evaluados / $total) * 100 : 0 ?>%"
                                                            aria-valuenow="<?= $total > 0 ? ($evaluados / $total) * 100 : 0 ?>"
                                                            aria-valuemin="0" aria-valuemax="100"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-percent fa-2x text-info"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- DataTable Card -->
                    <div class="card shadow mb-4 animate-fade">
                        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                            <h6 class="m-0 font-weight-bold text-white">
                                <i class="fas fa-table mr-2"></i>Lista de Alumnos
                            </h6>
                            <div class="dropdown no-arrow">
                                <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink"
                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="fas fa-ellipsis-v fa-sm fa-fw text-white"></i>
                                </a>
                                <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                                    aria-labelledby="dropdownMenuLink">
                                    <div class="dropdown-header">Opciones:</div>
                                    <a class="dropdown-item" href="exportarExcel.php">
                                        <i class="fas fa-file-excel mr-2"></i>Exportar a Excel
                                    </a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item text-danger" href="#" onclick="confirmTruncate()">
                                        <i class="fas fa-trash-restore mr-2"></i>Restablecer Evaluación
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="filtroEvaluacion" class="form-label"><strong>Filtrar por estado:</strong></label>
                                    <select id="filtroEvaluacion" class="form-select w-auto">
                                        <option value="no">No han evaluado</option>
                                        <option value="si">Ya evaluaron</option>
                                        <option value="todos">Todos los alumnos</option>
                                    </select>
                                </div>
                                <div class="col-md-6 text-md-right mt-md-0 mt-2">
                                    <div class="btn-group" role="group">
                                        <button type="button" class="btn btn-sm btn-success" onclick="window.location.href='exportarExcel.php'">
                                            <i class="fas fa-file-excel mr-1"></i> Exportar
                                        </button>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="table-responsive">
                                <table id="tablax" class="table table-striped table-hover table-bordered" style="width:100%">
                                    <thead class="custom-header">
                                        <tr>
                                            <th>N° Control</th>
                                            <th>Nombre</th>
                                            <th>Apellido</th>
                                            <th>Correo</th>
                                            <th>Carrera</th>
                                            <th>Grupo</th>
                                            <th>Semestre</th>
                                            <th>Estado</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $filtro = $_GET['filtro'] ?? 'no';
                                        $condicion = "e.ID_Evaluacion IS NULL";
                                        if ($filtro === 'si') {
                                            $condicion = "e.ID_Evaluacion IS NOT NULL";
                                        } elseif ($filtro === 'todos') {
                                            $condicion = "1";
                                        }

                                        $ordenCarreras = "FIELD(a.Carrera_Alumno, 'ISC', 'IM', 'IG', 'IIA', 'IA', 'IIAS')";
                                        $sql = $con->query("
                                            SELECT 
                                                a.ID_Alumno, 
                                                a.No_Control, 
                                                a.Nombre_Alumno, 
                                                a.Ap_Alumno,
                                                a.Correo,
                                                a.Grupo_Alumno, 
                                                a.Carrera_Alumno,
                                                a.Semestre_Alumno,
                                                CASE WHEN e.ID_Evaluacion IS NULL THEN 0 ELSE 1 END as Evaluado
                                            FROM alumno a
                                            LEFT JOIN respuestas e ON a.No_Control = e.No_Control
                                            WHERE $condicion
                                            ORDER BY $ordenCarreras, a.Grupo_Alumno, a.Ap_Alumno, a.Nombre_Alumno
                                        ");

                                        while ($resultado = $sql->fetch_assoc()) {
                                            $evaluado = $resultado['Evaluado'];
                                            $claseFila = $evaluado ? 'evaluado' : 'no-evaluado';
                                        ?>
                                            <tr class="<?= $claseFila ?>">
                                                <td><?= htmlspecialchars($resultado['No_Control']) ?></td>
                                                <td><?= htmlspecialchars($resultado['Nombre_Alumno']) ?></td>
                                                <td><?= htmlspecialchars($resultado['Ap_Alumno']) ?></td>
                                                <td><?= htmlspecialchars($resultado['Correo']) ?></td>
                                                <td><?= htmlspecialchars($resultado['Carrera_Alumno']) ?></td>
                                                <td><?= htmlspecialchars($resultado['Grupo_Alumno']) ?></td>
                                                <td><?= htmlspecialchars($resultado['Semestre_Alumno']) ?></td>
                                                <td class="text-center">
                                                    <span class="badge badge-<?= $evaluado ? 'success' : 'danger' ?>">
                                                        <?= $evaluado ? 'Evaluado' : 'Pendiente' ?>
                                                    </span>
                                                </td>
                                            </tr>
                                        <?php
                                        }
                                        ?>
                                    </tbody>
                                </table>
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

    <!-- DataTables JavaScript -->
    <script src="https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.25/js/dataTables.bootstrap4.min.js"></script>
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- Custom Scripts -->
    <script>
        $(document).ready(function() {
            // Inicializar DataTable
            $('#tablax').DataTable({
                language: {
                    processing: "Procesando...",
                    search: "Buscar:",
                    lengthMenu: "Mostrar _MENU_ registros por página",
                    info: "Mostrando _START_ a _END_ de _TOTAL_ registros",
                    infoEmpty: "No hay registros disponibles",
                    infoFiltered: "(filtrado de _MAX_ registros totales)",
                    zeroRecords: "No se encontraron registros coincidentes",
                    emptyTable: "No hay datos disponibles en la tabla",
                    paginate: {
                        first: "Primero",
                        previous: "Anterior",
                        next: "Siguiente",
                        last: "Último"
                    },
                    aria: {
                        sortAscending: ": activar para ordenar ascendente",
                        sortDescending: ": activar para ordenar descendente"
                    }
                },
                scrollY: "500px",
                scrollX: true,
                scrollCollapse: true,
                lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "Todos"]],
                dom: '<"top"lf>rt<"bottom"ip><"clear">',
                responsive: true
            });
            
            // Aplicar filtro desde URL
            const params = new URLSearchParams(window.location.search);
            const filtro = params.get("filtro") || "no";
            document.getElementById("filtroEvaluacion").value = filtro;
            
            // Cambiar filtro
            document.getElementById("filtroEvaluacion").addEventListener("change", function() {
                const filtro = this.value;
                window.location.href = window.location.pathname + "?filtro=" + filtro;
            });
        });
        
        function confirmTruncate() {
            Swal.fire({
                title: '¿Estás seguro?',
                text: "Esta acción eliminará permanentemente todos los registros de evaluación. ¡Esta acción no se puede deshacer!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar',
                backdrop: `
                    rgba(0,0,123,0.4)
                    url("img/alert-trash.gif")
                    left top
                    no-repeat
                `
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "Truncate/truncateEvaluacion.php";
                }
            });
        }
        
        // Control de sesión
        if (typeof <?php echo isset($_SESSION['tipo']) ? 'true' : 'false'; ?> === 'undefined') {
            window.location.href = 'login.php';
        }

        // Forzar recarga cuando se navega con el botón atrás
        window.onpageshow = function(event) {
            if (event.persisted || (window.performance && window.performance.navigation.type === 2)) {
                window.location.reload();
            }
        };
    </script>
    <script>
    function toggleEvaluacion() {
        Swal.fire({
            title: '¿Cambiar estado de la evaluación?',
            text: 'Esto afectará a todos los alumnos',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Confirmar'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('Activar_evaluacion.php', {
                    method: 'POST'
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload(); // Recarga para reflejar el cambio
                    }
                });
            }
        });
    }
    </script>
</body>
</html>