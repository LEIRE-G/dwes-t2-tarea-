<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Academy</title>
</head>
<body>
 
<h1>Academia</h1>
 
<?php
require "./clases/miembro.php";
require "./clases/ALUMNO.php";
require "./clases/profesor.php";
require "./clases/asignatura.php";
 
// ✅ Crear los datos de ejemplo usando las clases, no variables sin definir
$alumnos = Alumno::crearAlumnoDeMuestra();
$profesores = Profesor::crearProfesoresDeMuestra();
$asignaturas = Asignatura::crearAsignaturaDeMuestra();
 
// ✅ Matricular alumnos en asignaturas
$alumnos[0]->matricularEnAsignatura($asignaturas[0]);
$alumnos[1]->matricularEnAsignatura($asignaturas[0]);
$alumnos[1]->matricularEnAsignatura($asignaturas[1]);
$alumnos[2]->matricularEnAsignatura($asignaturas[0]);
$alumnos[2]->matricularEnAsignatura($asignaturas[2]);
$alumnos[3]->matricularEnAsignatura($asignaturas[0]);
$alumnos[4]->matricularEnAsignatura($asignaturas[0]);
$alumnos[4]->matricularEnAsignatura($asignaturas[1]);
$alumnos[4]->matricularEnAsignatura($asignaturas[2]);
$alumnos[5]->matricularEnAsignatura($asignaturas[0]);
$alumnos[6]->matricularEnAsignatura($asignaturas[1]);
$alumnos[6]->matricularEnAsignatura($asignaturas[2]);
$alumnos[7]->matricularEnAsignatura($asignaturas[2]);
$alumnos[8]->matricularEnAsignatura($asignaturas[1]);
$alumnos[9]->matricularEnAsignatura($asignaturas[0]);
 
// ✅ Filtrar alumnos menores de 23 años
$alumnosMenores23 = array_filter($alumnos, function($alumno){
    return $alumno->getEdad() < 23;
});
 
// ✅ Filtrar alumnos con 2 o más asignaturas
$alumnosConMasDeDosAsignaturas = array_filter($alumnos, function($alumno){
    return count($alumno->getAsignatura()) >= 2;
});
 
// ✅ Filtrar asignaturas con al menos un alumno matriculado
$asignaturasConAlumnos = array_filter($asignaturas, function($asignatura) use ($alumnos){
    foreach($alumnos as $alumno){
        foreach($alumno->getAsignatura() as $asignaturaAlumno){
            if($asignaturaAlumno == $asignatura){
                return true;
            }
        }
    }
    return false;
});
?>
 
<!-- ======== Sección de alumnos ======== -->
<h2>Listado de Alumnos</h2>
<ul>
<?php foreach($alumnos as $alumno): ?>
    <li><?php echo $alumno; ?></li>
<?php endforeach; ?>
</ul>
 
<!-- ======== Sección de alumnos menores de 23 ======== -->
<h2>Alumnos menores de 23 años</h2>
<ul>
<?php foreach($alumnosMenores23 as $alumno): ?>
    <li><?php echo $alumno; ?></li>
<?php endforeach; ?>
</ul>
 
<!-- ======== Sección de alumnos con 2+ asignaturas ======== -->
<h2>Alumnos con 2 o más asignaturas</h2>
<ul>
<?php foreach($alumnosConMasDeDosAsignaturas as $alumno): ?>
    <li><?php echo $alumno; ?></li>
<?php endforeach; ?>
</ul>
 
<!-- ======== Sección de profesores ======== -->
<h2>Profesores</h2>
<ul>
<?php foreach($profesores as $profesor): ?>
    <li><?php echo $profesor; ?></li>
<?php endforeach; ?>
</ul>
 
<!-- ======== Sección de asignaturas con alumnos ======== -->
<h2>Asignaturas con algún alumno matriculado</h2>
<ul>
<?php foreach($asignaturasConAlumnos as $asignatura): ?>
    <li><?php echo $asignatura; ?></li>
<?php endforeach; ?>
</ul>
 
</body>
</html>
 
 