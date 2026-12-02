<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear empleado</title>
    <link rel="stylesheet" href="{{asset('assets/styles/style.css')}}">
</head>
<body>
    <header>
        <h1 class="centrado">Añadir nuevo empleado</h1>        
    </header>
    <main>
        <form action="{{route('employees.store')}}" method="post">
            @csrf
            <label for="emp_id">Id</label>
            <input type="number" name="emp_id" id="emp_id">
            <label for="emp_firstname">Nombre</label>
            <input type="text" name="emp_firstname" id="emp_firstname">
            <label for="emp_lastname">Apellido</label>
            <input type="text" name="emp_lastname" id="emp_lastname">
            <label for="emp_birth_date">Nacimiento</label>
            <input type="date" name="emp_birth_date" id="emp_birth_date">
            <label for="emp_hire_date">Contratación</label>
            <input type="date" name="emp_hire_date" id="emp_hire_date">
            <label for="salary">Salario</label>
            <input type="number" step="0.01" name="salary" id="salary">            
            <button type="submit">Crear</button>
            <a class="boton" href="{{route('employees.index')}}">Regresar</a>
        </form>        
    </main>
</body>
</html>