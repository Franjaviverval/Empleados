<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Empleados</title>
    <link rel="stylesheet" href="{{asset('assets/styles/style.css')}}">
</head>
<body>
    <header>
        <h1 class="centrado">Empleados</h1>
    </header>
    <nav>
        <a href="{{route('employees.create')}}" class="boton">Crear nuevo</a>
    </nav>
    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif
    <table>
        <thead>
            <tr>
                <th>Id</th>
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
            @forelse($empleados as $empleado)
            <tr>
                <td><a href="{{route('employees.show', $empleado->emp_id)}}">{{$empleado->emp_id}}</a></td>
                <td>{{$empleado->emp_firstname}}</td>
                <td>{{$empleado->emp_lastname}}</td>
                <td>{{$empleado->emp_birth_date->format('Y-m-d')}}</td>
                <td>{{$empleado->emp_hire_date->format('Y-m-d')}}</td>
                <td>{{$empleado->salary}}</td>
                <td>
                    <form action="{{ route('employees.destroy', $empleado) }}" method="POST"
                            onsubmit="return confirm('¿Borrar este empleado?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Borrar</button>
                    </form>                        
                </td>
                <td>
                    <a href="{{route('employees.edit', $empleado->emp_id)}}" class="boton">Editar</a>
                </td>
            </tr>
            @empty
            @endforelse
        </tbody>
    </table>
    {{$empleados->links()}}
    
</body>
</html>