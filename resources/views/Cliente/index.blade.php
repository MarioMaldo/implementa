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
<a href="/cliente/create">Crear Alumno</a>
 <table>
    <thead>
        <tr>
            <td>Id</td>
            <td>Codigo Cliente</td>
            <td>Nombre Cliente</td>
            <td>Apellido Cliente</td>
            <td>Ciudad Cliente</td>
            <td>Editar</td>
            <td>Eliminar</td>
            <td>Agregar Telefono</td>
        </tr>


    </thead>

    <body>
    @foreach($dClientes as $cliente)
    <tr>
            <td>{{$cliente->id}}</td>
            <td>{{$cliente->codigoCliente}}</td>
            <td>{{$cliente->nombreCliente}}</td>
            <td>{{$cliente->ApellidoCliente}}</td>
            <td>{{$cliente->ciudadCliente}}</td>
            <td><a href="/cliente/{{$cliente->id}}/edit">Editar</a></td>
            <td><a href="/cliente/{{$cliente->id}}">Eliminar</a></td>
         <td><a href="/telefono/{{$cliente->id}}">Agregar Telefono</a></td>

        </tr>


    @endforeach


    </body>

</table>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>