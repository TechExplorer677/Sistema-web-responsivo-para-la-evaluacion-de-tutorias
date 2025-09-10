<?php
    require_once 'ChecarSesion.php'; 
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>Reporte por Carrera</title>
    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.3/css/bootstrap.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Incluye jsPDF -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <!-- Incluye amCharts para gráficas -->
    <script src="https://cdn.amcharts.com/lib/5/index.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/xy.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/themes/Animated.js"></script>
    <!-- Canvas2Image para exportación -->
    <script src="https://cdn.jsdelivr.net/npm/canvas2image@1.0.5/canvas2image.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <!--SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="css/styleReporteCarrera.css" rel="stylesheet">
    <style>
        /* Estilos para la hoja membretada */
        .hoja-membretada {
            width: 21cm;
            min-height: 29.7cm;
            margin: 0 auto;
            padding: 2cm;
            position: relative;
            background: white;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
            font-family: Arial, sans-serif;
            line-height: 1.5;
        }
        
        .encabezado {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 1px solid #000;
            padding-bottom: 10px;
        }
        
        .numero-oficio {
            text-align: right;
            margin-bottom: 20px;
        }
        
        .titulo-reporte {
            text-align: center;
            font-weight: bold;
            font-size: 18px;
            margin: 20px 0;
        }
        
        .seccion {
            margin-bottom: 20px;
        }
        
        .seccion-titulo {
            font-weight: bold;
            font-size: 16px;
            margin-bottom: 10px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
        }
        
        .tabla-evaluacion {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        
        .tabla-evaluacion th, .tabla-evaluacion td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        
        .tabla-evaluacion th {
            background-color: #f2f2f2;
        }
        
        .comentarios {
            margin-top: 30px;
        }
        
        .comentario-item {
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px dashed #eee;
        }
        
        .firma {
            margin-top: 50px;
            text-align: right;
        }
        
        /* Estilos para gráficos en el PDF */
        .grafico-pdf {
            width: 100%;
            height: 250px;
            margin: 15px 0;
            border: 1px solid #ddd;
            padding: 10px;
            background-color: #f9f9f9;
        }
        
        /* Ocultar elementos no necesarios en el PDF */
        @media print {
            .no-imprimir {
                display: none !important;
            }
        }
        
        /* Estilos para el select de carrera */
        #select-carrera {
            padding: 10px;
            border-radius: 4px;
            border: 1px solid #ddd;
        }
        .container-logos {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #000;
        }

        .logo {
            flex: 1;
            text-align: center;
            padding: 0 10px;
        }

        .logo.izquierda {
            text-align: left;
        }

        .logo.centro {
            text-align: center;
        }

        .logo.derecha {
            text-align: right;
        }

        .img-logo {
            max-height: 80px;
            max-width: 100%;
            height: auto;
            object-fit: contain;
        }

        .fecha-reporte {
            text-align: right;
            margin-top: 10px;
        }
        :root {
        --primary-color: #4e73df;
        --secondary-color: #1cc88a;
        --danger-color: #e74a3b;
        --warning-color: #f6c23e;
        --info-color: #36b9cc;
        --light-color: #f8f9fc;
        --dark-color: #5a5c69;
    }
    .sidebar {
        background: linear-gradient(180deg, var(--primary-color) 0%, #224abe 100%);
    }
    
    .sidebar-brand {
        height: 4.375rem;
        background-color: rgba(255, 255, 255, 0.1);
    }
    
    .sidebar-brand-text {
        font-size: 1.1rem;
        font-weight: 800;
    }
    </style>
</head>

<body>
    <div id="page-top">
        <!-- Page Wrapper -->
        <div id="wrapper">
            <!-- Sidebar -->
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
                        <!-- Page Heading -->

                        <!-- Contenedor mejorado -->
                        <div class="reporte-container">
                            <!-- Encabezado con título -->
                            <div class="reporte-header">
                                <h1 class="reporte-title">Reporte por Carrera</h1>
                                <p class="reporte-subtitle">Sistema de evaluación de tutorías</p>
                            </div>
                            
                            <!-- Cuerpo del contenedor -->
                            <div class="card-body">
                                <select id="select-carrera">
                                    <option value="">-- Seleccionar una carrera --</option>
                                    <option value="ISC">Ingeniería en Sistemas Computacionales</option>
                                    <option value="IM">Ingeniería en Mecatrónica</option>
                                    <option value="IG">Ingeniería en Geociencias</option>
                                    <option value="IIA">Ingeniería en Industrias Alimentarias</option>
                                    <option value="IA">Ingeniería en Administración</option>
                                    <option value="IIAS">Ingeniería en Innovación Agrícola Sustentable</option>
                                </select>
                                
                                <!-- Contenedor de botones -->
                                <div class="reporte-actions">
                                    <button id="btn-generar-reporte" class="reporte-btn btn-generate">
                                        <i class="fas fa-chart-bar"></i> Generar Reporte
                                    </button>
                                    <button id="generar-pdf" class="reporte-btn btn-pdf" style="display: none;">
                                        <i class="fas fa-file-pdf"></i> Exportar PDF
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Container para gráficos -->
                        <div id="reporte-container" class="mt-4" style="display:none;">
                            <h2 id="titulo-reporte" class="mb-4"></h2>
                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <div class="card shadow">
                                        <div class="card-header py-3">
                                            <h6 class="m-0 font-weight-bold text-primary">GENERA CONFIANZA</h6>
                                        </div>
                                        <div class="card-body">
                                            <div id="chartRespuesta1" style="width: 100%; height: 300px;"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <div class="card shadow">
                                        <div class="card-header py-3">
                                            <h6 class="m-0 font-weight-bold text-primary">CALIDAD DE LA INFORMACIÓN</h6>
                                        </div>
                                        <div class="card-body">
                                            <div id="chartRespuesta2" style="width: 100%; height: 300px;"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <div class="card shadow">
                                        <div class="card-header py-3">
                                            <h6 class="m-0 font-weight-bold text-primary">DISPONIBILIDAD Y CALIDAD DE ATENCIÓN</h6>
                                        </div>
                                        <div class="card-body">
                                            <div id="chartRespuesta3" style="width: 100%; height: 300px;"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <div class="card shadow">
                                        <div class="card-header py-3">
                                            <h6 class="m-0 font-weight-bold text-primary">PLANEACIÓN Y PREPARACIÓN DE TUTORÍA</h6>
                                        </div>
                                        <div class="card-body">
                                            <div id="chartRespuesta4" style="width: 100%; height: 300px;"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Comentarios -->
                            <div class="row mt-4">
                                <div class="col-12">
                                    <div class="card shadow">
                                        <div class="card-header py-3">
                                            <h6 class="m-0 font-weight-bold text-primary">COMENTARIOS GENERALES</h6>
                                        </div>
                                        <div class="card-body">
                                            <div id="comentarios-container" class="comentarios-container" style="max-height: 300px; overflow-y: auto;">
                                                <!-- Comentarios se llenarán aquí -->
                                            </div>
                                        </div>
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
        
        <!-- DATATABLES -->
        <script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/1.10.20/js/dataTables.bootstrap4.min.js"></script>

        <!-- Script principal para manejar reportes -->
        <script>
            // Mapeo de IDs de respuestas a títulos legibles
            const mapeoTitulos = {
                respuesta1: {
                    titulo: "GENERA CONFIANZA",
                    descripciones: {
                        1: "Se comunica con todo el grupo",
                        2: "Genera confianza y buena comunicación con todo el grupo",
                        3: "Genera confianza y buena comunicación con todo el grupo. Hace agradable la sesión de tutoría",
                        4: "Genera confianza y buena comunicación con todo el grupo. Hace agradable la sesión de tutoría. Escucha con atención todo lo que se le solicita",
                        5: "Genera confianza y buena comunicación con todo el grupo. Hace agradable la sesión de tutoría. Escucha con atención todo lo que se lo solicita. Se muestra empático con las"
                    }
                },
                respuesta2: {
                    titulo: "CALIDAD DE LA INFORMACIÓN",
                    descripciones: {
                        1: "Comenta en que consiste el programa de tutorías",
                        2: "Da información necesaria sobre el programa de tutorías. Provee de la información adecuada para realizar trámites",
                        3: "Da información necesaria sobre el programa de tutorías. Provee de la información adecuada para realizar trámites escolares. Proporciona información suficiente",
                        4: "Da información necesaria sobre el programa de tutorías. Provee de la información adecuada para realizar trámites escolares. Proporciona información suficiente sobre los apoyos que requiere el estudiante, da información y",
                        5: "Da información necesaria sobre el programa de tutorías. Provee de la información adecuada para realizar trámites escolares. Proporciona información suficiente sobre los apoyos que requiere el estudiantes. Da información y orientación importante que apoye el área personal del tutorado. Informa con precisión"
                    }
                },
                respuesta3: {
                    titulo: "DISPONIBILIDAD Y CALIDAD DE ATENCIÓN",
                    descripciones: {
                        1: "Atiende con amabilidad cada que se le necesita",
                        2: "Atiende con amabilidad cada que se le necesita. Canaliza adecuadamente a los tutorados siempre que tienen algún problema que él no pueda resolver",
                        3: "Entrego su horario y localización desde el incio del semestre. Atiende con amabilidad cada que se le necesita. Canaliza adecuadamente a los tutorados siempre que tienen algún problema y que él no pueda resolver",
                        4: "Se le puede localizar en cualquier momento. Entrego su horario y localización desde el inicio del semestre. Atiende con amabilidad cada que se le necesita. Canaliza adecuadamente a los tutorados siempre tienen algún problema y que le no lo pueda resolver",
                        5: "Se le puede localizar en cualquier momento. Entrego su horario y localización desde le inicio del semestre. Atiende con amabilidad cada que se le necesita. Canaliza adecuadamente a los tutorados siempre que tienen algún problema y el que no pueda resolver. Realiza su función tutorial con disponibilidad y calidad. Le da seguimiento a los tutorados que ha canalizado"
                    }
                },
                respuesta4: {
                    titulo: "PLANEACIÓN Y PREPARACIÓN DE TUTORÍA",
                    descripciones: {
                        1: "Muestra tener las herramientas necesarias para atender el grupo y/o individualmente",
                        2: "Muestra tener las herramientas necesarias para atender el grupo y/o individualmente. Realiza la programación de las sesiones considerando los tiempos disponibles de los estudiantes",
                        3: "Muestra tener las herramientas necesarias para atender el grupo y/o individualmente. Realiza la programación de las sesiones considerando los tiempos disponibles de los estudiantes. Muestra evidencias de que planeó las sesiones individuales y grupales con sus tutorados pues lleva un orden en sus actividades",
                        4: "Muestra tener las herramientas necesarias para atender el grupo y/o individual. Realiza la programación de las sesiones considerando los tiempos disponibles de los estudiantes. Muestra evidencias de que planeó las sesiones individuales y grupales con sus tutorados pues lleva un orden en sus actividades. Realiza sus actividades como tutor respetando los tiempos disponibles para ello evitando interrupciones que cuarten el hilo de la sesión",
                        5: "Muestra tener las herramientas necesarias para atender el grupo y/o individualmente. Realiza la programación de las sesiones considerando los tiempos disponibles de los estudiantes. Muestra evidencia de que planeó las sesiones individuales y grupales con sus tutorados pues lleva un orden en sus actividades. Realiza sus actividades como tutor respetando los tiempos disponibles para ello evitando interrupciones que coarten el hilo de la sesión. Planea, ejecuta y evalúa su actividad tutorial continuamente con fines de realimentación"
                    }
                }
            };

            // Variables globales para almacenar datos del reporte actual
            let datosReporteActual = {
                carrera: {},
                evaluacion: {},
            };

            // Mapeo de códigos a nombres completos de carreras
            const nombresCarreras = {
                'ISC': 'Ingeniería en Sistemas Computacionales',
                'IM': 'Ingeniería en Mecatrónica',
                'IG': 'Ingeniería en Geociencias',
                'IIA': 'Ingeniería en Industrias Alimentarias',
                'IA': 'Ingeniería en Administración',
                'IIAS': 'Ingeniería en Innovación Agrícola Sustentable'
            };

            // Evento click para botón de generar reporte
            $(document).on('click', '#btn-generar-reporte', function() {
                const codigoCarrera = $('#select-carrera').val();
                
                if(!codigoCarrera) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Selección requerida',
                        text: 'Por favor seleccione una carrera',
                        confirmButtonText: 'Entendido',
                        confirmButtonColor: '#4e73df'
                    });
                    return;
                }
                
                const nombreCarrera = nombresCarreras[codigoCarrera];
                
                // Almacena datos de la carrera
                datosReporteActual.carrera = {
                    codigo: codigoCarrera,
                    nombre: nombreCarrera
                };
                
                // Actualiza el título del reporte y muestra estado de carga
                $('#titulo-reporte').text(`Reporte de la carrera: ${nombreCarrera}`);
                $('#reporte-container').show().html('<div class="text-center py-4"><i class="fas fa-spinner fa-spin fa-3x"></i><p>Cargando datos...</p></div>');
                $('#generar-pdf').show().data('carrera-codigo', codigoCarrera).data('carrera-nombre', nombreCarrera);
                
                // Solicitud AJAX para obtener datos del reporte
                $.ajax({
                    url: 'GenerarReporteCarrera.php',
                    type: 'POST',
                    data: { carrera: codigoCarrera },
                    dataType: 'json',
                    success: function(data) {
                        if(data.error) {
                            $('#reporte-container').html(`<div class="alert alert-danger">${data.error}</div>`);
                            return;
                        }
                         if(data.total_evaluaciones === 0 || !data.respuesta1 || !data.respuesta2 || !data.respuesta3 || !data.respuesta4) {
                            Swal.fire({
                                icon: 'info',
                                title: 'Sin datos disponibles',
                                text: 'La carrera seleccionada no tiene evaluaciones registradas para generar el reporte.',
                                confirmButtonText: 'Entendido',
                                confirmButtonColor: '#4e73df'
                            });
                            
                            $('#reporte-container').hide();
                            $('#generar-pdf').hide();
                            return;
                        }
                        // Almacena los datos del reporte
                        datosReporteActual.evaluacion = data;
                        
                        
                        // Construye estructura HTML del reporte
                        let html = `<div class="card shadow mb-4">
                                    <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold">
                                        <span class="text-primary">REPORTE DE LA CARRERA:</span> 
                                        <span class="text-dark">${nombreCarrera}</span>
                                    </h6>
                                    </div>
                                </div>
                                <div class="row">`;
                        
                        // Genera secciones para cada indicador (4 gráficos)
                        ['respuesta1', 'respuesta2', 'respuesta3', 'respuesta4'].forEach((resp) => {
                            html += `<div class="col-md-6 mb-4">
                                        <div class="card shadow">
                                            <div class="card-header py-3">
                                                <h6 class="m-0 font-weight-bold text-primary">${mapeoTitulos[resp].titulo}</h6>
                                            </div>
                                            <div class="card-body">
                                                <div id="chart${resp.charAt(0).toUpperCase() + resp.slice(1)}" style="width: 100%; height: 300px;"></div>
                                            </div>
                                        </div>
                                    </div>`;
                        });
                        
                        
                        
                        // Inserta el HTML generado en el contenedor
                        $('#reporte-container').html(html);
                        
                        
                        // Crea los gráficos para cada indicador
                        ['respuesta1', 'respuesta2', 'respuesta3', 'respuesta4'].forEach((resp) => {
                            crearGrafico(`chart${resp.charAt(0).toUpperCase() + resp.slice(1)}`, mapeoTitulos[resp].titulo, data[resp]);
                        });
                         // Desplazarse suavemente al contenedor de reportes
                            $('html, body').animate({
                                scrollTop: $('#reporte-container').offset().top
                            }, 800);
                    },
                    error: function(xhr, status, error) {
                        $('#reporte-container').html(`<div class="alert alert-danger">Error al cargar los datos: ${error}</div>`);
                    }
                });
            });

            // Función para crear gráficos usando amCharts
            function crearGrafico(divId, titulo, datos) {
                am5.ready(function() {
                    // Elimina gráfico existente si hay uno
                    if(window[divId + 'Chart']) {
                        window[divId + 'Chart'].dispose();
                    }
                    
                    // Crea raíz del gráfico
                    var root = am5.Root.new(divId);
                    window[divId + 'Chart'] = root;
                    
                    // Aplica tema animado
                    root.setThemes([am5themes_Animated.new(root)]);
                    
                    // Crea gráfico XY
                    var chart = root.container.children.push(
                        am5xy.XYChart.new(root, {
                            panX: false,
                            panY: false,
                            wheelX: "none",
                            wheelY: "none"
                        })
                    );
                    
                    // Configura eje X (categorías)
                    var xAxis = chart.xAxes.push(
                        am5xy.CategoryAxis.new(root, {
                            categoryField: "respuesta",
                            renderer: am5xy.AxisRendererX.new(root, {
                                minGridDistance: 30
                            })
                        })
                    );
                    xAxis.data.setAll([
                        { respuesta: "1" },
                        { respuesta: "2" },
                        { respuesta: "3" },
                        { respuesta: "4" },
                        { respuesta: "5" }
                    ]);
                    
                    // Configura eje Y (valores)
                    var yAxis = chart.yAxes.push(
                        am5xy.ValueAxis.new(root, {
                            renderer: am5xy.AxisRendererY.new(root, {}),
                            min: 0
                        })
                    );
                    
                    // Crea serie de columnas
                    var series = chart.series.push(
                        am5xy.ColumnSeries.new(root, {
                            name: titulo,
                            xAxis: xAxis,
                            yAxis: yAxis,
                            valueYField: "cantidad",
                            categoryXField: "respuesta",
                            tooltip: am5.Tooltip.new(root, {
                                labelText: "{valueY} alumnos"
                            })
                        })
                    );
                    
                    // Asigna datos a la serie
                    series.data.setAll(datos);
                    
                    // Agrega etiquetas a las columnas
                    series.bullets.push(function() {
                        return am5.Bullet.new(root, {
                            sprite: am5.Label.new(root, {
                                text: "{valueY}",
                                fill: am5.color(0x000000),
                                centerY: am5.p50,
                                centerX: am5.p50,
                                populateText: true
                            })
                        });
                    });
                    
                    // Agrega leyenda al gráfico
                    var legend = chart.children.push(
                        am5.Legend.new(root, {
                            centerX: am5.p50,
                            x: am5.p50
                        })
                    );
                    legend.data.push(series);
                });
            }

            function generarPDF() {
                // Mostrar alerta de carga
                Swal.fire({
                    title: 'Generando PDF',
                    html: 'Por favor espere mientras se prepara el documento...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                // Actualizar datos en el PDF
                actualizarContenidoPDF();
                
                // Mostrar el contenedor del PDF temporalmente
                $('#contenedor-pdf').show();
                
                // Configuración de html2pdf
                const element = document.getElementById('contenedor-pdf');
                const opt = {
                    margin: 4,
                    filename: `Reporte_Carrera_${datosReporteActual.carrera.nombre.replace(/\s+/g, '_')}.pdf`,
                    image: { type: 'jpeg', quality: 0.98 },
                    html2canvas: { scale: 2 },
                    jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
                };
                
                // Esperar un breve momento para que las gráficas se rendericen
                setTimeout(() => {
                    // Generar el PDF
                    html2pdf().from(element).set(opt).save()
                        .then(() => {
                            // Ocultar el contenedor del PDF nuevamente
                            $('#contenedor-pdf').hide();
                            
                            // Cerrar la alerta de carga
                            Swal.close();
                            
                            // Mostrar alerta de éxito
                            Swal.fire({
                                title: '¡PDF generado!',
                                text: 'El documento se ha creado correctamente',
                                icon: 'success',
                                confirmButtonText: 'Aceptar'
                            });
                        })
                        .catch(error => {
                            // Cerrar la alerta de carga
                            Swal.close();
                            
                            // Mostrar alerta de error
                            Swal.fire({
                                title: 'Error',
                                text: 'No se pudo generar el PDF: ' + error.message,
                                icon: 'error',
                                confirmButtonText: 'Aceptar'
                            });
                        });
                }, 1000); // Aumenté el tiempo de espera a 800ms para asegurar que todo se renderice
            }

            // Función para actualizar el contenido del PDF
            function actualizarContenidoPDF() {
                // Fecha actual
                const fecha = new Date();
                const opciones = { year: 'numeric', month: 'long', day: 'numeric' };
                document.getElementById('fecha-actual').textContent = fecha.toLocaleDateString('es-MX', opciones);
                
                // Datos de la carrera
                document.getElementById('nombre-carrera-pdf').textContent = datosReporteActual.carrera.nombre;
                document.getElementById('titulo-reporte-pdf').textContent = 
                    `REPORTE DE EVALUACIÓN TUTORIAL - CARRERA ${datosReporteActual.carrera.nombre.toUpperCase()}`;
                
                // Contenido de evaluación
                const contenidoEvaluacion = document.getElementById('contenido-evaluacion-pdf');
                contenidoEvaluacion.innerHTML = '';
                
                // Agregar secciones para cada indicador
                ['respuesta1', 'respuesta2', 'respuesta3', 'respuesta4'].forEach((resp, index) => {
                    const seccion = document.createElement('div');
                    seccion.className = 'subseccion';
                    
                    const titulo = document.createElement('h5');
                    titulo.innerHTML = `<strong>${String.fromCharCode(65 + index)}. ${mapeoTitulos[resp].titulo}</strong>`;
                    seccion.appendChild(titulo);
                    
                    // Crear contenedor para el gráfico en el PDF
                    const graficoContainer = document.createElement('div');
                    graficoContainer.id = `grafico-pdf-${resp}`;
                    graficoContainer.className = 'grafico-pdf';
                    seccion.appendChild(graficoContainer);
                    
                    // Crear tabla con los datos
                    const tabla = document.createElement('table');
                    tabla.className = 'tabla-evaluacion';
                    
                    const thead = document.createElement('thead');
                    thead.innerHTML = `
                        <tr>
                            <th>Nivel</th>
                            <th>Descripción</th>
                            <th>Cantidad de alumnos</th>
                        </tr>
                    `;
                    tabla.appendChild(thead);
                    
                    const tbody = document.createElement('tbody');
                    
                    // Agregar filas para cada nivel (1-5)
                    for (let nivel = 1; nivel <= 5; nivel++) {
                        const fila = document.createElement('tr');
                        
                        const celdaNivel = document.createElement('td');
                        celdaNivel.textContent = nivel;
                        fila.appendChild(celdaNivel);
                        
                        const celdaDescripcion = document.createElement('td');
                        celdaDescripcion.textContent = mapeoTitulos[resp].descripciones[nivel];
                        fila.appendChild(celdaDescripcion);
                        
                        const celdaCantidad = document.createElement('td');
                        // Buscar la cantidad en los datos
                        const dato = datosReporteActual.evaluacion[resp]?.find(item => item.respuesta == nivel.toString());
                        celdaCantidad.textContent = dato ? dato.cantidad : 0;
                        fila.appendChild(celdaCantidad);
                        
                        tbody.appendChild(fila);
                    }
                    
                    tabla.appendChild(tbody);
                    seccion.appendChild(tabla);
                    
                    contenidoEvaluacion.appendChild(seccion);
                    
                    // Renderizar gráfico en el contenedor del PDF
                    renderizarGraficoParaPDF(`grafico-pdf-${resp}`, mapeoTitulos[resp].titulo, datosReporteActual.evaluacion[resp]);
                });
                
                
            }

            // Función para renderizar gráficos en el PDF
            function renderizarGraficoParaPDF(containerId, titulo, datos) {
                am5.ready(function() {
                    // Crea raíz del gráfico
                    var root = am5.Root.new(containerId);
                    
                    // Configuración simplificada para PDF
                    root.setThemes([am5themes_Animated.new(root)]);
                    
                    var chart = root.container.children.push(
                        am5xy.XYChart.new(root, {
                            panX: false,
                            panY: false,
                            wheelX: "none",
                            wheelY: "none"
                        })
                    );
                    
                    // Configura eje X
                    var xAxis = chart.xAxes.push(
                        am5xy.CategoryAxis.new(root, {
                            categoryField: "respuesta",
                            renderer: am5xy.AxisRendererX.new(root, {
                                minGridDistance: 30
                            })
                        })
                    );
                    xAxis.data.setAll([
                        { respuesta: "1" },
                        { respuesta: "2" },
                        { respuesta: "3" },
                        { respuesta: "4" },
                        { respuesta: "5" }
                    ]);
                    
                    // Configura eje Y
                    var yAxis = chart.yAxes.push(
                        am5xy.ValueAxis.new(root, {
                            renderer: am5xy.AxisRendererY.new(root, {}),
                            min: 0
                        })
                    );
                    
                    // Crea serie de columnas
                    var series = chart.series.push(
                        am5xy.ColumnSeries.new(root, {
                            name: titulo,
                            xAxis: xAxis,
                            yAxis: yAxis,
                            valueYField: "cantidad",
                            categoryXField: "respuesta",
                            fill: am5.color("#4c71f2") // Color azul similar al de tu diseño
                        })
                    );
                    
                    // Asigna datos a la serie
                    series.data.setAll(datos || []);
                    
                    // Agrega etiquetas a las columnas
                    series.bullets.push(function() {
                        return am5.Bullet.new(root, {
                            sprite: am5.Label.new(root, {
                                text: "{valueY}",
                                fill: am5.color(0x000000),
                                centerY: am5.p50,
                                centerX: am5.p50,
                                populateText: true
                            })
                        });
                    });
                });
            }

            // Evento para el botón Generar PDF
            $(document).on('click', '#generar-pdf', function() {
                generarPDF();
            });
        </script>
    </div>
    
    <!-- Contenedor principal que se convertirá a PDF (oculto inicialmente) -->
    <div id="contenedor-pdf" class="hoja-membretada" style="display: none;">
        <!-- Encabezado con logos -->
        <div class="encabezado">
            <div class="container-logos">
                <div class="logo izquierda">
                    <img src="img/TECNM.png" alt="Logo Escuela" class="img-logo">
                </div>
                <div class="logo centro">
                    <img src="img/TecTacambaro.png" alt="Logo Tutorías" class="img-logo">
                </div>
                <div class="logo derecha">
                    <img src="img/SEP_Logo.png" alt="Logo SEP" class="img-logo">
                </div>
            </div>
            <div class="fecha-reporte">
                <p>Tacámbaro Michoacán, <span id="fecha-actual">08/enero/2025</span></p>
            </div>
        </div>
        <!-- Título del reporte -->
        <div class="titulo-reporte" id="titulo-reporte-pdf">
            REPORTE DE EVALUACIÓN TUTORIAL - PERIODO AGOSTO-DICIEMBRE 2024
        </div>
        
        <!-- Información de la carrera -->
        <div class="seccion">
            <div class="seccion-titulo">DATOS DE LA CARRERA</div>
            <p><strong>Nombre:</strong> <span id="nombre-carrera-pdf">INGENIERÍA EN SISTEMAS COMPUTACIONALES</span></p>
        </div>
        
        <!-- Resultados de la evaluación -->
        <div class="seccion">
            <div class="seccion-titulo">RESULTADOS DE LA EVALUACIÓN TUTORIAL</div>
            
            <!-- Gráficas y datos de evaluación -->
            <div id="contenido-evaluacion-pdf">
                <!-- Se llenará dinámicamente con JavaScript -->
            </div>
        </div>
        
       
    </div>
</body>
</html>