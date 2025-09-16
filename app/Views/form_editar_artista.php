<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Editar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <div class="container">
        <div class="row">
            <div class="col-4 offset-4">
                <h1>Editar Artista</h1>
                <form action="<?=base_url('modificar_artista')?>" method="post">
                    <label for="" class="form-label">Artista ID</label>
                    <input type="number" class="form-control" name="txt_codigo" id="txt_codigo" class="form-control"
                        value="<?=$datos['artista_id'];?>">
                    <label for="txt_nombre" class="form-label">Nombre</label>
                    <input type="text" name="txt_nombre" id="txt_nombre" class="form-control"
                        value="<?=$datos['nombre'];?>">
                    <label for="txt_apellido" class="form-label">Apellido</label>
                    <input type="text" class="form-control" name="txt_apellido" id="txt_apellido" class="form-control"
                        value="<?=$datos['apellido'];?>">
                    <label for="txt_fecha_nacimiento" class="form-label">Fecha de Nacimiento</label>
                    <input type="date" class="form-control" name="txt_fecha_nacimiento" id="txt_fecha_nacimiento"
                        class="form-control" value="<?=$datos['fecha_nacimiento'];?>">
                    <label for="txt_fecha_muerte" class="form-label">Fecha de Muerte</label>
                    <input type="date" class="form-control" name="txt_fecha_muerte" id="txt_fecha_muerte"
                        class="form-control" value="<?=$datos['fecha_muerte'];?>">
                    <label for="txt_pais_id" class="form-label">Pais ID</label>
                    <input type="number" class="form-control" name="txt_pais_id" id="txt_pais_id"
                        class="form-control" value="<?=$datos['pais_id'];?>">
                    <button type="submit" class="form-control btn btn-info mt-2">Guardar Cambios</button>
                </form>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
</body>

</html>