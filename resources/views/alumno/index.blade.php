<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Document</title>
</head>
<body>
    <h1>Lista de alumnos</h1>
<a href="alumno/create">Crear Alumno</a>
 <table>
    <thead>
        <tr>
            <td>Id</td>
            <td>Nombre</td>
            <td>Apellido</td>
            <td>Edad</td>
            <td>Editar</td>
            <td>Eliminar</td>
            <td>Eliminar 2</td>
        </tr>


    </thead>

    <body>
    @foreach($resultado as $alumno)
    <tr>
            <td>{{$alumno->id}}</td>
            <td>{{$alumno->nombre}}</td>
            <td>{{$alumno->apellido}}</td>
            <td>{{$alumno->edad}}</td>
            <td><a href="/alumno/{{$alumno->id}}/edit">Editar</a></td>
            <td><a href="/alumno/{{$alumno->id}}">Eliminar</td>
         <td>
            <form action="{{route ('alumno.destroy',$alumno->id)}}" method="POST">
                @csrf
                <button type="submit">Eliminar {{$alumno->id}}</button>
            </form>
         </td>

        </tr>


    @endforeach


    </body>

</table>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>