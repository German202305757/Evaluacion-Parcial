<?php

namespace App\Models;

use CodeIgniter\Model;

class ArtistasModel extends Model
{
    protected $table         = 'artistas';
    protected $primaryKey = 'artista_id';
    protected $allowedFields = [
        'artista_id', 'nombre', 'apellido', 'fecha_nacimiento', 'fecha_muerte', 'pais_id'
    ];
    // protected $returnType    = \App\Entities\User::class;
    // protected $useTimestamps = true;
}