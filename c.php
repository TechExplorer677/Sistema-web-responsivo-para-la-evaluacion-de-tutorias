 <div class="container">
                        <div class="card shadow-lg border-0 rounded">
                            <div class="card-body">
                                <h2 class="h3 mb-1 text-gray-800">Asignar tutor</h2>
                                <br>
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
                                 <?php

                                   if (isset($_SESSION['msj1'])) {
                                    $respuesta1 = $_SESSION['msj1'];
                                    unset($_SESSION['msj1']); ?>
                                    <script>
                                         Swal.fire({
                                              icon: "error",
                                              title: "Error",
                                              text:"<?php echo $respuesta1; ?>",
                                              showConfirmButton: false,
                                          timer: 2500
                                            });
                                     </script>
                                    <?php
                                    }
                                 ?>
                                <form action="InsertaAsignar.php" method="POST">
                                    <div class="row mb-3">
                                        <input type="hidden" id="id" name="id">
                                        <div class="col-md-4">
                                            <label for="tutor" class="form-label"><strong>Seleccionar Tutor:</strong></label>
                                            <select class="form-select" id="tutor" name="tutor" required>
                                                <option value="">Seleccione un tutor</option>
                                                <!-- Opciones llenadas dinámicamente con PHP -->
                                               <?php
                                                    include("conexion.php");
                                                    $con = conectar();
                                                    $sql = $con->query("SELECT * FROM tutor");
                                                    while ($resultado = $sql->fetch_assoc()) {
                                                        echo "<option value='" . $resultado['ID_Tutor'] . "'>" . $resultado['Nombre'] . "</option>";
                                                    }
                                                ?>
                                            </select>
                                        </div>

                                        <div class="col-md-4">
                                            <label for="materia" class="form-label"><strong>Seleccionar Materia:</strong></label>
                                            <select class="form-select" id="materia" name="materia" required>
                                                <option value="">Seleccione una materia</option>
                                                <option value="Tutorias 1">Tutorias 1</option>
                                                <option value="Tutorias 2">Tutorias 2</option>
                                                <option value="Tutorias 3">Tutorias 3</option>
                                                <option value="Tutorias 4">Tutorias 4</option>
                                                <option value="Tutorias 5">Tutorias 5</option>
                                                <option value="Tutorias 6">Tutorias 6</option>
                                                <option value="Tutorias 7">Tutorias 7</option>
                                                <option value="Tutorias 8">Tutorias 8</option>
                                                <option value="Tutorias 9">Tutorias 9</option>
                                                <option value="Tutorias 10">Tutorias 10</option>
                                                <option value="Tutorias 11">Tutorias 11</option>
                                                <option value="Tutorias 12">Tutorias 12</option>
                                            </select>
                                        </div>

                                        
                                        <div class="col-md-4">
                                            <label for="carrera" class="form-label"><strong>Carrera</strong></label>
                                            <input type="text" class="form-control" id="carrera" name="carrera" readonly>
                                        </div>
                                        <div class="col-md-4 mt-4">
                                            <label for="semestre" class="form-label"><strong>Semestre</strong></label>
                                            <select class="form-control" name="semestre" id="semestre" style="background-color:#e9ecef ;">
                                                <option value="" selected disabled>-- SEMESTRE --</option>
                                                <option value="1ero">1ero</option>
                                                <option value="2do">2do</option>
                                                <option value="3ero">3ero</option>
                                                <option value="4to">4to</option>
                                                <option value="5to">5to</option>
                                                <option value="6to">6to</option>
                                                <option value="7mo">7mo</option>
                                                <option value="8vo">8vo</option>
                                                <option value="9no">9no</option>
                                                <option value="10mo">10mo</option>
                                                <option value="11vo">11vo</option>
                                                <option value="12vo">12vo</option>
                                            </select>
                                        </div>
                                         <!-- Grupo -->
                                        <div class="col-md-3 mt-4">
                                            <label for="grupo" class="form-label" id="grupoContainer"><strong>Grupo</strong></label>
                                            <select class="form-select" name="grupo" id="grupo" required >
                                                <option value="" selected disabled>-- GRUPOS --</option>
                                                <option value="A">A</option>
                                                <option value="B">B</option>
                                                <option value="C">C</option>
                                                <option value="D">D</option>
                                                <option value="E">E</option>
                                            </select>
                                        </div> 
                                    </div>
                                    <div class="text-center">
                                    <button type="submit" class="btn btn-primary" name="asignar" id="btnAsignar" >Asignar</button>
                                    </di