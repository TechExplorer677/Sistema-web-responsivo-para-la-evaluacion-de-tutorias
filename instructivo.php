<?php
session_name('ALUMNO_SESSID');
session_start();
// Verificar si no hay sesión activa o si el rol no es 'alumno'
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

    <title>Instructivo</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/stylesInstructivo.css">
    <style >  
        .radio-container input[type="radio"]:checked ~ .rating-description {
            margin: 15px 0 15px 25px;
            padding: 12px 15px;
            background-color: #e9f5ff;
            border-radius: 4px;
            border-left: 4px solid #0d6efd;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.08);
            border: none;
            overflow: hidden;
            margin-bottom: 25px;
        }
    </style>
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
                <div class="container-fluid">
                    <div class="container-fluid">
                        <!-- Contenedor principal de la evaluación -->
                        <div class="card shadow-lg border-0 rounded-3" style="max-width: 1000px; margin: 0 auto; background: linear-gradient(to bottom, #f8f9fa, #ffffff);">
                            <!-- Encabezado de la tarjeta -->
                            <div class="report-header text-center">
                                <h2 class="fas fa-user-graduate me-2">Evaluación del Estudiante al tutor</h2>
                            </div>
                            <!-- Sección para mostrar mensajes de éxito/error -->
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
                            <form method="POST" action="ingresarEva.php">
                                <input type="hidden" name="id_tutor" value="<?php echo htmlspecialchars($idTutor); ?>">
                                <div class="card-body p-4">
                                    <!-- Instrucciones -->
                                    <div class="instructions-box bg-light-blue p-4 rounded-3 mb-4">
                                        <h5 class="text-center mb-3"><i class="fas fa-info-circle me-2"></i>Instrucciones</h5>
                                        <div class="divider mb-3"></div>
                                        <p class="mb-0">El tutorado seleccionará en cada uno de los indicadores de acuerdo al desempeño mostrado durante el curso de tutoría, el nivel de desempeño alcanzado por el tutor considerando que el 5 representa el más alto nivel y el 1 representa el nivel más bajo.</p>
                                    </div>
                        <!-- Indicadores -->
                                <div class="indicators-wrapper">
                                    <!-- Versión minimalista -->
                                    <div class="evaluation-start-simple text-center py-3 mb-4" style="background-color: #f8f9fa; border-radius: 8px; border-top: 3px solid #0d6efd;">
                                        <h3 class="mb-2" style="color: #2c3e50; font-weight: 600;">
                                            <i class="fas fa-pencil-alt me-2" style="color: #0d6efd;"></i>Comienza tu Evaluación
                                        </h3>
                                        <p class="mb-0" style="color: #6c757d; font-size: 0.95rem;">
                                            Selecciona la opción que mejor describa el desempeño de tu tutor
                                        </p>
                                    </div>
                                    <!-- Indicador A -->
                                    <div class="indicator-box">
                                        <div class="indicator-title">
                                            <span class="indicator-letter">A</span>
                                            <h4>Genera un clima de confianza que permite el logro de los propósitos de la tutoría</h4>
                                        </div>
                                        
                                        <div class="rating-scale">
                                            <div class="rating-option">
                                                <label class="radio-container">
                                                    <input type="radio" name="indicadorA" value="5">
                                                    <span class="radio-checkmark rating-4">5</span>
                                                    <div class="rating-description">
                                                        <p>Genera confianza y buena comunicación con todo el grupo, hace agradable la sesión de la tutoría, escucha con atención todo lo que se le solicita y se muestra empático con las consultas que se le hacen.</p>
                                                    </div>
                                                </label>
                                            </div>
                                            
                                            <div class="rating-option">
                                                <label class="radio-container">
                                                    <input type="radio" name="indicadorA" value="4">
                                                    <span class="radio-checkmark rating-4">4</span>
                                                    <div class="rating-description">
                                                        <p>Genera confianza y buena comunicación con todo el grupo, hace agradable la sesión de tutorías y escucha con atención todo lo que se le solicita.</p>
                                                    </div>
                                                </label>
                                            </div>
                                            
                                            <div class="rating-option">
                                                <label class="radio-container">
                                                    <input type="radio" name="indicadorA" value="3">
                                                    <span class="radio-checkmark rating-4">3</span>
                                                    <div class="rating-description">
                                                        <p>Genera confianza y buena comunicación con todo el grupo y hace agradable la sesión de tutorías.</p>
                                                    </div>
                                                </label>
                                            </div>
                                            
                                            <div class="rating-option">
                                                <label class="radio-container">
                                                    <input type="radio" name="indicadorA" value="2">
                                                    <span class="radio-checkmark rating-4">2</span>
                                                    <div class="rating-description">
                                                        <p>Genera confianza y buena comunicación con todo el grupo.</p>
                                                    </div>
                                                </label>
                                            </div>
                                            
                                            <div class="rating-option">
                                                <label class="radio-container">
                                                    <input type="radio" name="indicadorA" value="1">
                                                    <span class="radio-checkmark rating-4">1</span>
                                                    <div class="rating-description">
                                                        <p>Se comunica con todo el grupo.</p>
                                                    </div>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                 <!-- Indicator B -->
                                <div class="indicator-box">
                                    <div class="indicator-title">
                                        <span class="indicator-letter">B</span>
                                        <h4>Tiene calidad de la información proporcionada al tutorado</h4>
                                    </div>
                                    
                                    <div class="rating-scale">
                                        <div class="rating-option">
                                            <label class="radio-container">
                                                <input type="radio" name="indicadorB" value="5">
                                                <span class="radio-checkmark rating-4">5</span>
                                                <div class="rating-description">
                                                    <p>Da información necesaria sobre el programa de tutorías, prevé de la información adecuada para realizar trámites escolares, proporciona información suficiente sobre los apoyos que requiere el estudiante, da información y orientación importante que apoye el área personal del tutorado, informa con precisión sobre las asesorías académicas que ofrecen los docentes de su carrera.</p>
                                                </div>
                                            </label>
                                        </div>
                                        <div class="rating-option">
                                            <label class="radio-container">
                                                <input type="radio" name="indicadorB" value="4">
                                                <span class="radio-checkmark rating-4">4</span>
                                                <div class="rating-description">
                                                    <p>Da información necesaria sobre el programa de tutorías, prevé de la información adecuada para realizar trámites escolares, proporciona información suficiente sobre los apoyos que requiere el estudiante, da información y orientación importante que apoye el área personal del tutorado.</p>
                                                </div>
                                            </label>
                                        </div>
                                        <div class="rating-option">
                                            <label class="radio-container">
                                                <input type="radio" name="indicadorB" value="3">
                                                <span class="radio-checkmark rating-4">3</span>
                                                <div class="rating-description">
                                                    <p class="mb-0">Da información necesaria sobre el programa de tutorías, Prevé de la información adecuada para realizar trámites escolares, proporciona información suficiente sobre los apoyos que requiere el estudiante.</p>
                                                </div>
                                            </label>
                                        </div>
                                        
                                        <div class="rating-option">
                                            <label class="radio-container">
                                                <input type="radio" name="indicadorB" value="2">
                                                <span class="radio-checkmark rating-4">2</span>
                                                <div class="rating-description">
                                                    <p class="mb-0">Da información necesaria sobre el programa de tutorías, prevé de la información adecuada para realizar trámites escolares.</p>
                                                </div>
                                            </label>
                                        </div>
                                        
                                        <div class="rating-option">
                                            <label class="radio-container">
                                                <input type="radio" name="indicadorB" value="1">
                                                <span class="radio-checkmark rating-4">1</span>
                                                <div class="rating-description">
                                                    <p class="mb-0">Comenta en que consiste el programa de tutorías.</p>
                                                </div>
                                            </label>
                                        </div>
                                    </div>
                                </div><!-- /.Indicador B -->
                                 <!-- Indicator C -->
                                <div class="indicator-box">
                                    <div class="indicator-title">
                                        <span class="indicator-letter">C</span>
                                        <h4>Tiene disponibilidad y calidad en la atención tutorial</h4>
                                    </div>
                                    
                                    <div class="rating-scale">
                                        <div class="rating-option">
                                            <label class="radio-container">
                                                <input type="radio" name="indicadorC" value="5">
                                                <span class="radio-checkmark rating-4">5</span>
                                                <div class="rating-description">
                                                    <p>Se le puede localizar en cualquier momento, entregó su horario y localización desde el inicio del semestre, atiende con amabilidad cada que se le necesita, canaliza adecuadamente a los tutorados siempre que tienen algún problema y que él no pueda resolver, realiza su función tutorial con disponibilidad y calidad y le da seguimiento a los tutorados que ha canalizado.</p>
                                                </div>
                                            </label>
                                        </div>
                                        <div class="rating-option">
                                            <label class="radio-container">
                                                <input type="radio" name="indicadorC" value="4">
                                                <span class="radio-checkmark rating-4">4</span>
                                                <div class="rating-description">
                                                    <p>Se le puede localizar en cualquier momento, entregó su horario y localización desde el inicio del semestre, atiende con amabilidad cada que se le necesita, canaliza adecuadamente a los tutorados siempre que tienen algún problema y que él no pueda resolver.</p>
                                                </div>
                                            </label>
                                        </div>  
                                        <div class="rating-option">
                                           <label class="radio-container">
                                                <input type="radio" name="indicadorC" value="3">
                                                <span class="radio-checkmark rating-4">3</span>
                                                <div class="rating-description">
                                                    <p class="mb-0">Entrego su horario y localización desde inicio del semestre, atiende con amabilidad cada que se le necesita, canaliza adecuadamente a los tutorados siempre que tienen algún problema y que él no pueda resolver.</p>
                                                </div>
                                            </label>
                                        </div>
                                        
                                        <div class="rating-option">
                                            <label class="radio-container">
                                                <input type="radio" name="indicadorC" value="2">
                                                <span class="radio-checkmark rating-4">2</span>
                                                <div class="rating-description">
                                                    <p class="mb-0">Atiende con amabilidad cada que se le necesita, canaliza adecuadamente a los tutorados siempre que tienen algún problema que él no pueda resolver.</p>
                                                </div>
                                            </label>
                                        </div>
                                        
                                        <div class="rating-option">
                                            <label class="radio-container">
                                                <input type="radio" name="indicadorC" value="1">
                                                <span class="radio-checkmark rating-4">1</span>
                                                <div class="rating-description">
                                                    <p class="mb-0">Atiende con amabilidad cada que se le necesita.</p>
                                                </div>
                                        </div> 
                                        
                                    </div>
                                </div><!-- /.Indicador C -->
                                 <!-- Indicator D -->
                                <div class="indicator-box">
                                    <div class="indicator-title">
                                        <span class="indicator-letter">D</span>
                                        <h4>Planeación y preparación en los procesos de tutoría</h4>
                                    </div>
                                    
                                    <div class="rating-scale">
                                        <div class="rating-option">
                                            <label class="radio-container">
                                                <input type="radio" name="indicadorD" value="5">
                                                <span class="radio-checkmark rating-4">5</span>
                                                <div class="rating-description">
                                                    <p>Muestra tener las herramientas necesarias para atender el grupo y/o individualmente, realiza la programación de las sesiones considerando los tiempos disponibles de los estudiantes, muestra evidencias de que planeó las sesiones individuales y grupales con sus tutorados pues lleva un orden en sus actividades, realiza sus actividades como tutor respetando los tiempos disponibles para ello evitando interrupciones que cuarten el hilo de la sesión y planea, ejecuta y evalúa sus actividad tutorial continuamente con fines de realimentación.</p>
                                                </div>
                                            </label>
                                        </div>
                                        <div class="rating-option">
                                            <label class="radio-container">
                                                <input type="radio" name="indicadorD" value="4">
                                                <span class="radio-checkmark rating-4">4</span>
                                                <div class="rating-description">
                                                    <p>Muestra tener las herramientas necesarias para atender al grupo y/o individualmente, realiza la programación de las sesiones considerando los tiempos disponibles de los estudiantes, muestra evidencias de que planeó las sesiones individuales y grupales con sus tutorados pues lleva un orden en sus actividades, realiza sus actividades como tutor respetando los tiempos disponibles para ello evitando interrupciones que coarten el hilo de la sesión.</p>
                                                </div>
                                            </label>
                                        </div>  
                                        <div class="rating-option">
                                            <label class="radio-container">
                                                <input type="radio" name="indicadorD" value="3">
                                                <span class="radio-checkmark rating-4">3</span>
                                                <div class="rating-description">
                                                    <p class="mb-0"> Muestra tener las herramientas necesarias para atender el grupo y/o individualmente, realiza la programación de las sesiones considerando los tiempos disponibles de los estudiantes, muestra evidencias de que planeó las sesiones individuales y grupales con sus tutorados pues lleva un orden en sus actividades.</p>
                                                </div>
                                            </label>
                                        </div>
                                        
                                        <div class="rating-option">
                                            <label class="radio-container">
                                                <input type="radio" name="indicadorD" value="2">
                                                <span class="radio-checkmark rating-4">2</span>
                                                <div class="rating-description">
                                                    <p class="mb-0">Muestra tener las herramientas necesarias para atender el grupo y/o individualmente, realiza la programación de las sesiones considerando los tiempos disponibles de los estudiantes.</p>
                                                </div>
                                            </label>
                                        </div>
                                        
                                        <div class="rating-option">
                                            <label class="radio-container">
                                                <input type="radio" name="indicadorD" value="1">
                                                <span class="radio-checkmark rating-4">1</span>
                                                <div class="rating-description">
                                                    <p class="mb-0"> Muestra tener las herramientas para atender el grupo y/o individualmente.</p>
                                                </div>
                                        </div> 
                                        
                                    </div>
                                </div> <!-- /.Indicador D-->  
                               <div class="comments-section">
                                    <div class="section-header">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 16 16">
                                            <!-- Icono de mensaje--> 
                                            <path d="M14 1a1 1 0 0 1 1 1v8a1 1 0 0 1-1 1H4.414A2 2 0 0 0 3 11.586l-2 2V2a1 1 0 0 1 1-1h12zM2 0a2 2 0 0 0-2 2v12.793a.5.5 0 0 0 .854.353l2.853-2.853A1 1 0 0 1 4.414 12H14a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2H2z"/>
                                            <path d="M3 3.5a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9a.5.5 0 0 1-.5-.5zM3 6a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9A.5.5 0 0 1 3 6zm0 2.5a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5z"/>
                                        </svg>
                                        <h3>COMENTARIOS</h3>
                                    </div>
                                    
                                    <p class="comment-notice">ES IMPORTANTE ESCRIBIR EL COMENTARIO QUE CONSIDERES, NOS AYUDARA A BRINDARTE MEJOR ATENCIÓN</p>
                                    
                                    <div class="comment-input-container">
                                        <textarea 
                                            id="tutorComments" 
                                            class="comment-textarea" 
                                            placeholder="Escribe aquí tus comentarios, sugerencias u observaciones..." 
                                            rows="4"
                                            maxlength="800"
                                            name="comentarios"></textarea>
                                        <div class="textarea-footer">
                                            <small class="char-counter"><span id="charCount">0</span>/800 caracteres</small>
                                        </div>
                                    </div>
                                </div>
                               <div class="action-buttons">
                                    <input type="hidden" name="id_tutor" value="<?php echo $_GET['tutor']; ?>">
                                    <button type="submit" class="btn btn-primary btn-evaluar">
                                        <i class="fas fa-clipboard-check"></i> Enviar Evaluación
                                    </button>
                                </div>
                            </form>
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
   
   <script>
    // Espera a que el DOM (Document Object Model) esté completamente cargado
    document.addEventListener('DOMContentLoaded', function() {
        // Obtiene referencias a los elementos del DOM:
        const textarea = document.getElementById('tutorComments'); // El área de texto para comentarios
        const charCount = document.getElementById('charCount');     // Elemento que muestra el conteo de caracteres
        const counterElement = document.querySelector('.char-counter'); // Contenedor del contador
        
        // Agrega un event listener para el evento 'input' en el textarea
        textarea.addEventListener('input', function() {
            // Obtiene la longitud actual del texto ingresado
            const currentLength = this.value.length;
            
            // Actualiza el contador de caracteres visible
            charCount.textContent = currentLength;
            
            // Lógica para cambiar estilos según la cantidad de caracteres:
            
            // Si supera los 700 caracteres - muestra en rojo (peligro)
            if (currentLength > 700) {
                counterElement.classList.add('danger');    // Agrega clase para color rojo
                counterElement.classList.remove('warning'); // Remueve clase amarilla
            } 
            // Si está entre 600 y 700 caracteres - muestra en amarillo (advertencia)
            else if (currentLength > 600) {
                counterElement.classList.add('warning');   // Agrega clase para color amarillo
                counterElement.classList.remove('danger'); // Remueve clase roja
            } 
            // Si está por debajo de 600 caracteres - muestra normal
            else {
                counterElement.classList.remove('warning', 'danger'); // Remueve ambas clases
            }
        });
    });
    </script>

</body>

</html>