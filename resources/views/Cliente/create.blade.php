<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Document</title>
</head>
<body>
     <h1>Crear Cliente</h1>
    
    <form action="/cliente" method="POST">
        @csrf
    <label for="nombre">Codigo Cliente</label>
    <input type="text" name="codigoCliente" id="codigoCliente">

    <label for="nombre">Nombre Cliente</label>
    <input type="text" name="nombreCliente" id="nombreCliente">

    <label for="apellido">Apellido Cliente</label>
    <input type="text" name="apellidoCliente" id="apellidoCliente">

    <label for="apellido">Ciudad Cliente</label>
    <input type="text" name="ciudadCliente" id="cliudadCliente">

    

    <button type="submit">Guardar Alumno</button>



</form>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>