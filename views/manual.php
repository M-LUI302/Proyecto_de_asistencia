<!DOCTYPE html>
<html lang="es"><head><meta charset="UTF-8"><title>Manual EPO2</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"><style>@media print{.no-print{display:none} body{font-size:12px}} h2{color:#0d47a1; border-bottom:3px solid #0d47a1; padding-bottom:5px; margin-top:30px} .paso{background:#f8f9fa; border-left:4px solid #0d47a1; padding:10px 15px; margin:10px 0}</style></head>
<body class="bg-white">
<div class="container my-4" style="max-width:800px">
<div class="text-center border-bottom pb-3 mb-4">
<h1 class="fw-bold" style="color:#0d47a1">SISTEMA DE CONTROL DE ASISTENCIA</h1><h4>EPO No. 2 Nezahualcóyotl</h4><p class="text-muted">Manual de Usuario - Ciclo 2024-2025 - Versión 2.0</p>
<button onclick="window.print()" class="btn btn-primary no-print">🖨️ Guardar como PDF</button>
</div>

<h2>1. Introducción</h2>
<p>El Sistema de Asistencia EPO2 permite a profesores pasar lista desde cualquier dispositivo y a dirección obtener reportes oficiales de la SEP en segundos. Sustituye las listas de papel y evita pérdida de información.</p>

<h2>2. Instalación</h2>
<div class="paso"><strong>Paso 1:</strong> Copiar carpeta <code>asistencia_ins</code> a <code>C:/xampp/htdocs/</code><br><strong>Paso 2:</strong> Iniciar Apache y MySQL en XAMPP<br><strong>Paso 3:</strong> Crear BD <code>bd_asistencia</code> e importar <code>bd_asistencia.sql</code><br><strong>Paso 4:</strong> Entrar a <code>http://localhost/asistencia_ins/install.php</code> para crear tablas faltantes<br><strong>Paso 5:</strong> Login en <code>http://localhost/asistencia_ins/views/login.php</code></div>

<h2>3. Cuentas de Acceso</h2>
<table class="table table-bordered"><tr><th>Rol</th><th>Correo</th><th>Contraseña</th><th>Permisos</th></tr>
<tr><td>👑 Administrador</td><td>admin@epo2.edu.mx</td><td>admin123</td><td>Todo el sistema, usuarios, reportes</td></tr>
<tr><td>👨‍🏫 Profesor</td><td>profesor@epo2.edu.mx</td><td>prof123</td><td>Pasar lista de sus grupos asignados</td></tr>
</table>

<h2>4. Rol Administrador</h2>
<h5>4.1 Dashboard</h5><p>Ve el total de alumnos, grupos, profesores y faltas del día. Desde aquí accede a todos los módulos.</p>
<h5>4.2 Gestión de Grupos</h5><p>Crear grupos con grado, grupo, turno, capacidad. Asignar profesor titular y tutor.</p>
<h5>4.3 Gestión de Alumnos</h5><p>Alta con matrícula, CURP, grupo y estado activo/inactivo.</p>
<h5>4.4 Reportes</h5>
<ul><li><strong>Reporte General:</strong> Filtra por grupo, fecha, estado. Incluye gráfica y exporta a Excel.</li>
<li><strong>Boleta Individual:</strong> Selecciona un alumno y rango de fechas para ver todas sus faltas.</li>
<li><strong>Concentrado Mensual SEP:</strong> Tabla de 1 al 31 días con Faltas y Retardos por grupo. Listo para imprimir.</li></ul>

<h2>5. Rol Profesor</h2>
<div class="paso"><strong>1. Entrar a Mis Grupos:</strong> El profesor solo ve los grupos donde está asignado como profesor o tutor.<br><strong>2. Pasar Lista:</strong> Clic en "Pasar Lista Hoy" → Seleccionar materia → Marcar Presente/Falta/Retardo/Justificado → Guardar.<br><strong>3. Editar lista:</strong> Si ya tomó lista hoy, el sistema carga los estados previos y puede corregirlos.<br><strong>4. Historial:</strong> Consulta por grupo y fechas qué alumnos faltaron.</div>

<h2>6. Estructura de la Base de Datos</h2>
<table class="table table-sm table-bordered"><tr><th>Tabla</th><th>Descripción</th></tr>
<tr><td>usuarios</td><td>Profesores y administradores</td></tr>
<tr><td>grupos</td><td>Grado, grupo, turno, id_profesor, id_tutor</td></tr>
<tr><td>alumnos</td><td>Matrícula, nombre, id_grupo</td></tr>
<tr><td>materias</td><td>clave, nombre, id_grupo, id_profesor</td></tr>
<tr><td>asistencias</td><td>id_alumno, id_grupo, id_materia, fecha, estado</td></tr>
</table>

<h2>7. Solución de Problemas</h2>
<p><strong>Error foreign key id_grupo en materias:</strong> La tabla materias requiere id_grupo. Usar el install.php que ya lo corrige.<br><strong>No veo grupos como profesor:</strong> Ejecutar <code>UPDATE grupos SET id_profesor=2 WHERE id_grupo=1</code><br><strong>No exporta Excel:</strong> Verificar que haya al menos 1 asistencia registrada.</p>

<h2>8. Créditos</h2>
<p>Desarrollado para la Escuela Preparatoria Oficial No. 2 Nezahualcóyotl.<br> Tecnologías: PHP 8, MySQL, Bootstrap 5, Chart.js<br> 2025</p>

<div class="text-center mt-5 p-3 bg-light"><strong>¡Sistema listo para presentar!</strong><br>El Salvador - Ecatepec de Morelos</div>
</div>
</body></html>