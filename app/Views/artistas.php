<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artistas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body>
    <h1>Artistas</h1>

    <table class="table">
        <!-- Button trigger modal -->
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
            Agregar Artista
        </button>

        <!-- Modal -->
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Agregar Artista</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="<?=base_url('agregar_artista');?>" method="post">
                            <label for="" class="form-label">ID del artista</label>
                            <input type="number" name="txt_codigo" id="txt_codigo" class="form-control">
                            <label for="" class="form-label">Nombre</label>
                            <input type="text" name="txt_nombre" id="txt_nombre" class="form-control">
                            <label for="" class="form-label">Apellido</label>
                            <input type="text" name="txt_apellido" id="txt_apellido" class="form-control">
                            <label for="" class="form-label">Fecha de Nacimiento</label>
                            <input type="date" name="txt_fecha_nacimiento" id="txt_fecha_nacimiento" class="form-control">
                            <label for="" class="form-label">Fecha de Muerte</label>
                            <input type="date" name="txt_fecha_muerte" id="txt_fecha_muerte" class="form-control">
                            <label for="" class="form-label">Pais ID</label>
                            <input type="number" name="txt_pais_id" id="txt_pais_id" class="form-control">

                            <button type="submit" class="form-control btn btn-primary mt-2">Guardar</button>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>
        <thead>
            <tr>
                <th>ID del Artista</th>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Fecha de Nacimiento</th>
                <th>Fecha de Muerte</th>
                <th>ID del Pais</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php
                foreach ($datos as $artista) {  
            ?>
            <tr>
                <td> <?=$artista['artista_id'];?> </td>
                <td> <?=$artista['nombre'];?> </td>
                <td> <?=$artista['apellido'];?> </td>
                <td> <?=$artista['fecha_nacimiento'];?> </td>
                <td> <?=$artista['fecha_muerte'];?> </td>
                <td> <?=$artista['pais_id'];?> </td>
                <td>
                    <a href="<?=base_url('eliminar_artista/').$artista['artista_id'];?>" class="btn btn-danger"><i
                            class="bi bi-trash"></i>Eliminar</a>
                    <a href="<?=base_url('buscar_artista/').$artista['artista_id'];?>" class="btn btn-info"><i
                            class="bi bi-pencil-square"></i>Editar</i> </a>
                </td>
            </tr>
            <?php
            
            }//fin del ciclo
            ?>
        </tbody>
    </table>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous">
    </script>
</body>

</html>