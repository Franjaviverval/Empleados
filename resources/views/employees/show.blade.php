<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Empleado</title>
  <link rel="stylesheet" href="{{asset('assets/styles/style.css')}}">
</head>
<body>
    <header>
        <h1>
            {{$employee->emp_id}} - {{$employee->emp_firstname}} {{$employee->emp_lastname}}
        </h1>
    </header>
  <table>
        <thead>
            <tr>            
                <th>id</th>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Nacimiento</th>
                <th>Contratación</th>
                <th>Salario</th> 
                <th></th>
                <th></th>
            </tr>
        </thead>
        <tbody>            
            <tr> 
                <td>{{$employee->emp_id}}</td>
                <td>{{$employee->emp_firstname}}</td>
                <td>{{$employee->emp_lastname}}</td>
                <td>{{$employee->emp_birth_date->format('Y-m-d')}}</td>
                <td>{{$employee->emp_hire_date->format('Y-m-d')}}</td>
                <td>{{$employee->salary}}</td>   
                <td>
                    <form action="{{ route('employees.destroy', $employee) }}" method="POST"
                        onsubmit="return confirm('¿Borrar este empleado?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Borrar</button>
                    </form>
                </td>             
                <td>
                    <a href="{{route('employees.edit', $employee->emp_id)}}" class="boton">Editar</a>
                </td>
            </tr>            
        </tbody>  
    </table>
        <a class="boton" href="{{route('employees.index')}}">Regresar</a>
</body>
</html>