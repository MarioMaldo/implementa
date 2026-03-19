<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Document</title>
</head>
<body>
     <h1>Eliminar Alumno</h1>

     <form action="/alumno/{{$alumnoE->id}}" method="POST">
        @csrf
        @method('DELETE')


    <label for="nombre">ID</label>
    <input type="text" name="id" id="id" value="{{$alumnoE->id}}">
        
    <label for="nombre">Nombre</label>
    <input type="text" name="nombre" id="nombre" value="{{$alumnoE->nombre}}">
    <label for="apellido">Apellido</label>
    <input type="text" name="apellido" id="apellido" value="{{$alumnoE->apellido}}">

    <label for="edad">Edad</label>
    <input type="text" name="edad" id="edad" value="{{$alumnoE->edad}}">

    <button type="submit">Actualizar Alumno</button>



</form>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>