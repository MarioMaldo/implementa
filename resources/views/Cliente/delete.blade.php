<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Document</title>
</head>
<body>
     <h1>Eliminar Telefono</h1>

     <form action="/telefono/{{$telefonoE->id}}" method="POST">
        @csrf
        @method('DELETE')


   <label for="nombre">ID</label>
    <input type="text" name="id" id="id" value="{{$telefonoE->id}}">
        
    <label for="nombre">Codigo Cliente</label>
    <input type="text" name="codigoCliente" id="codigoCliente" value="{{$telefonoE->codigoCliente}}">

   <label for="apellido">Numero</label>
    <input type="text" name="numero" id="numero" value="{{$telefonoE->numero}}">


    <button type="submit">Eliminar Telefono</button>



</form>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>    
</body>
</html>