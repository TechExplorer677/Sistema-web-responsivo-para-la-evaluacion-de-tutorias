<?php
require("conexion.php");
$con = conectar();
$ordenCarreras = "FIELD(a.Carrera_Alumno, 'ISC', 'IM', 'IG', 'IIA', 'IA', 'IIAS')";
$sql = $con->query("
    SELECT 
        a.No_Control, 
        a.Nombre_Alumno, 
        a.Ap_Alumno,
        a.Correo,
        a.Carrera_Alumno,
        a.Grupo_Alumno, 
        a.Semestre_Alumno,
        a.Contrasena
    FROM alumno a
    LEFT JOIN respuestas e ON a.No_Control = e.No_Control
    WHERE e.ID_Evaluacion IS NULL
    ORDER BY $ordenCarreras, a.Grupo_Alumno, a.Ap_Alumno, a.Nombre_Alumno
");

// Crear contenido XML
$xml = '<?xml version="1.0"?>
<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet"
 xmlns:x="urn:schemas-microsoft-com:office:excel"
 xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet"
 xmlns:html="http://www.w3.org/TR/REC-html40">
 <Worksheet ss:Name="Alumnos">
  <Table>
  <!-- Anchos de columnas -->
  <Column ss:Width="60"/>  <!-- No. Control -->
  <Column ss:Width="100"/> <!-- Nombre -->
  <Column ss:Width="100"/> <!-- Apellido -->
  <Column ss:Width="200"/> <!-- Correo -->
  <Column ss:Width="40"/>  <!-- Carrera -->
  <Column ss:Width="40"/>  <!-- Grupo -->
  <Column ss:Width="60"/>  <!-- Semestre -->
  <Column ss:Width="60"/> <!-- Contraseña -->

   <Row>
    <Cell><Data ss:Type="String">No. Control</Data></Cell>
    <Cell><Data ss:Type="String">Nombre</Data></Cell>
    <Cell><Data ss:Type="String">Apellido</Data></Cell>
    <Cell><Data ss:Type="String">Correo</Data></Cell>
    <Cell><Data ss:Type="String">Carrera</Data></Cell>
    <Cell><Data ss:Type="String">Grupo</Data></Cell>
    <Cell><Data ss:Type="String">Semestre</Data></Cell>
    <Cell><Data ss:Type="String">Contraseña</Data></Cell>
   </Row>';

while ($row = $sql->fetch_assoc()) {
    $xml .= '<Row>';
    $xml .= '<Cell><Data ss:Type="String">' . htmlspecialchars($row['No_Control']) . '</Data></Cell>';
    $xml .= '<Cell><Data ss:Type="String">' . htmlspecialchars($row['Nombre_Alumno']) . '</Data></Cell>';
    $xml .= '<Cell><Data ss:Type="String">' . htmlspecialchars($row['Ap_Alumno']) . '</Data></Cell>';
    $xml .= '<Cell><Data ss:Type="String">' . htmlspecialchars($row['Correo']) . '</Data></Cell>';
    $xml .= '<Cell><Data ss:Type="String">' . htmlspecialchars($row['Carrera_Alumno']) . '</Data></Cell>';
    $xml .= '<Cell><Data ss:Type="String">' . htmlspecialchars($row['Grupo_Alumno']) . '</Data></Cell>';
    $xml .= '<Cell><Data ss:Type="String">' . htmlspecialchars($row['Semestre_Alumno']) . '</Data></Cell>';
    $xml .= '<Cell><Data ss:Type="String">' . htmlspecialchars($row['Contrasena']) . '</Data></Cell>';
    $xml .= '</Row>';
}

$xml .= '</Table>
 </Worksheet>
</Workbook>';

// Configurar headers
header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment;filename="alumnos_sin_evaluar.xls"');
header('Cache-Control: max-age=0');

echo $xml;
exit;