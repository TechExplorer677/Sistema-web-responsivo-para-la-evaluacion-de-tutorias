<?php
session_start();


?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Evaluación</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

   
    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
     <style>
        .form-divider {
        width: 100%;
        height: 4px;
        background-color: #3b82f6; /* Azul */
        margin: 20px 0;
        }
    
    .instructions-box {
        background-color: #e8f4fc;
        border-left: 5px solid #3498db;
    }
    
    .divider {
        height: 2px;
        background: linear-gradient(to right, transparent, #3498db, transparent);
        width: 80%;
        margin: 0 auto;
    }
    
    .indicator-header {
        color: #2c3e50;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
    }
    
    .indicator-badge {
        color: white;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-right: 10px;
        font-weight: bold;
    }
    
    .indicators-wrapper {
    padding: 30px;
    }

    .indicator-box {
        margin-bottom: 30px;
        border-radius: 10px;
        border: 1px solid #e9ecef;
        overflow: hidden;
    }

    .indicator-title {
        display: flex;
        align-items: center;
        padding: 15px 20px;
        background-color:   #cccccc;
        border-bottom: 1px solid #e9ecef;
    }

    .indicator-letter {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        background: #2575fc;
        color: white;
        border-radius: 50%;
        font-weight: bold;
        margin-right: 15px;
        flex-shrink: 0;
    }

    .indicator-box:nth-child(2) .indicator-letter {
        background: #6a11cb;
    }

    .indicator-box:nth-child(3) .indicator-letter {
        background: #00b09b;
    }

    .indicator-box:nth-child(4) .indicator-letter {
        background: #f46b45;
    }

    .indicator-title h4 {
        margin: 0;
        font-weight: 500;
        color: #212529;
    }

    .rating-scale {
        padding: 15px 20px;
    }

    .rating-option {
        display: flex;
        margin-bottom: 15px;
    }

    .rating-badge {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        color: white;
        margin-right: 15px;
        flex-shrink: 0;
        margin-top: 3px;
    }

    .rating-5 { background-color: #2ecc71; }
    .rating-4 { background-color: #3498db; }
    .rating-3 { background-color: #f39c12; }
    .rating-2 { background-color: #e74c3c; }
    .rating-1 { background-color: #95a5a6; }

    .rating-description p {
        margin: 0;
        line-height: 1.6;
        color: #495057;
    }

    .comments-section {
        padding: 25px;
        background-color: #f8f9fa;
        border-radius: 10px;
        margin-top: 20px;
    }

    .section-header {
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 15px;
    }

    .section-header svg {
        margin-right: 10px;
        color: #6a11cb;
    }

    .section-header h3 {
        margin: 0;
        color: #212529;
    }

    .comment-notice {
        text-align: center;
        font-style: italic;
        color: #6c757d;
        margin-bottom: 0;
    }

    @media (max-width: 768px) {
        .evaluation-header, .indicators-wrapper {
            padding: 20px;
        }
        
        .rating-option {
            flex-direction: column;
        }
        
        .rating-badge {
            margin-bottom: 8px;
            margin-right: 0;
        }
    }
    .action-buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 30px;
            padding: 0 30px 30px;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            border: none;
            color: white;
            padding: 12px 30px;
            border-radius: 30px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        }
        /* Oculta el radio button nativo */
        .rating-description input[type="radio"] {
          display: none;
        }

        /* Estilo para las etiquetas de los radios */
        .rating-description input[type="radio"] + label {
          display: inline-block;
          padding: 5px 10px;
          margin: 0 5px;
          cursor: pointer;
          border: 1px solid #ccc;
          border-radius: 50%;
          width: 30px;
          height: 30px;
          text-align: center;
          line-height: 20px;
        }

        /* Estilo cuando el radio está seleccionado */
        .rating-description input[type="radio"]:checked + label {
          background-color: #4CAF50;
          color: white;
          border-color: #4CAF50;
        }
        .rating-description {
          display: flex;
          gap: 80px; /* Ajusta este valor según necesites */
        }
</style>

</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.php">
                <div class="sidebar-brand-icon rotate-n-15">
                    <i class="fas fa-laugh-wink"></i>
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

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>
                    <h2 class="h3 mb-4 mt-3">Evaluación de tutorias</h2>    
                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">
                     
                        <div class="topbar-divider d-none d-sm-block"></div>
                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                               <span class="mr-2 text-gray-800 font-weight-bold h6">
                                    <?php 
                                        echo isset($_SESSION['nombre']) ? $_SESSION['nombre'] . " " : ""; 
                                        echo isset($_SESSION['apellido']) ? $_SESSION['apellido'] : "";
                                    ?>
                                </span>


                                <img class="img-profile rounded-circle"
                                    src="img/undraw_profile.svg">
                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Logout
                                </a>
                            </div>
                        </li>

                    </ul>

                </nav>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">
                    <div class="container-fluid">
                        <div class="card shadow-lg border-0 rounded-3" style="max-width: 1000px; margin: 0 auto; background: linear-gradient(to bottom, #f8f9fa, #ffffff);">
                            <div class="card-header bg-primary text-white py-3 rounded-top">
                                <h3 class="text-center mb-0"><i class="fas fa-user-graduate me-2"></i>EVALUACIÓN DEL ESTUDIANTE AL TUTOR</h3>
                            </div>

                             <div class="indicators-wrapper">
                                <!-- Indicator A -->
                                <div class="indicator-box">
                                    <div class="indicator-title">
                                        <span class="indicator-letter">A</span>
                                        <h4>Genera un clima de confianza que permite el logro de los propósitos de la tutoría</h4>
                                    </div>
                                        <br>
                                        <div class="rating-description">
                                          <input type="radio" id="radioA5" name="radioA" value="5">
                                          <label for="radioA5">5</label>
                                          
                                          <input type="radio" id="radioA4" name="radioA" value="4">
                                          <label for="radioA4">4</label>
                                          
                                          <input type="radio" id="radioA3" name="radioA" value="3">
                                          <label for="radioA3">3</label>

                                          <input type="radio" id="radioA2" name="radioA" value="2">
                                          <label for="radioA2">2</label>

                                          <input type="radio" id="radioA1" name="radioA" value="1">
                                          <label for="radioA1">1</label>
                                        </div>
                                    <br>
                                </div>
                            </div>
                             <div class="indicator-box">
                                <div class="indicator-title">
                                    <span class="indicator-letter">B</span>
                                    <h4>Tiene calidad de la información proporcionada al tutorado</h4>
                                </div>
                                
                                <div class="rating-scale">
                                    <div class="rating-option">
                                        <span class="rating-badge rating-4">5</span>
                                        <div class="rating-description">
                                            <p>Da información necesaria sobre el programa de tutorías, prevé de la información adecuada para realizar trámites escolares, proporciona información suficiente sobre los apoyos que requiere el estudiante, da información y orientación importante que apoye el área personal del tutorado, informa con precisión sobre las asesorías académicas que ofrecen los docentes de su carrera.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                             <div class="indicator-box">
                                <div class="indicator-title">
                                    <span class="indicator-letter">C</span>
                                    <h4>Tiene disponibilidad y calidad en la atención tutorial</h4>
                                </div>
                                
                                <div class="rating-scale">
                                    <div class="rating-option">
                                        <span class="rating-badge rating-4">5</span>
                                        <div class="rating-description">
                                            <p>Se le puede localizar en cualquier momento, entregó su horario y localización desde el inicio del semestre, atiende con amabilidad cada que se le necesita, canaliza adecuadamente a los tutorados siempre que tienen algún problema y que él no pueda resolver, realiza su función tutorial con disponibilidad y calidad y le da seguimiento a los tutorados que ha canalizado.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="indicator-box">
                                <div class="indicator-title">
                                    <span class="indicator-letter">D</span>
                                    <h4>Planeación y preparación en los procesos de tutoría</h4>
                                </div>
                                
                                <div class="rating-scale">
                                    <div class="rating-option">
                                        <span class="rating-badge rating-4">5</span>
                                        <div class="rating-description">
                                            <p>Muestra tener las herramientas necesarias para atender el grupo y/o individualmente, realiza la programación de las sesiones considerando los tiempos disponibles de los estudiantes, muestra evidencias de que planeó las sesiones individuales y grupales con sus tutorados pues lleva un orden en sus actividades, realiza sus actividades como tutor respetando los tiempos disponibles para ello evitando interrupciones que cuarten el hilo de la sesión y planea, ejecuta y evalúa sus actividad tutorial continuamente con fines de realimentación.</p>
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
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancelar</button>
                    <a class="btn btn-primary" href="login.php">Cerrar sesión</a>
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
   


</body>

</html>