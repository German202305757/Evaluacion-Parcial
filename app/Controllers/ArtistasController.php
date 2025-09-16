<?php

namespace App\Controllers;
use App\Models\ArtistasModel;

class ArtistasController extends BaseController
{
    public function index(): string
    {
        $artista = new ArtistasModel();
        $datos['datos'] = $artista->findAll();
        return view('artistas',$datos);
    }

    public function agregarArtista(){
        $artista = new ArtistasModel();
        $datos = [
            'artista_id'=>$this->request->getPost('txt_codigo'),
            'nombre'=>$this->request->getPost('txt_nombre'),
            'apellido'=>$this->request->getPost('txt_apellido'),
            'fecha_nacimiento'=>$this->request->getPost('txt_fecha_nacimiento'),
            'fecha_muerte'=>$this->request->getPost('txt_fecha_muerte'),
            'pais_id'=>$this->request->getPost('txt_pais_id')
        ];
        print_r($datos);
        $artista->insert($datos);
        return $this->index();
    }

    public function buscarArtista($codigo){
        echo "codigo seleccionado para busqueda: ".$codigo;
        $artista = new ArtistasModel();
        $datos['datos'] = $artista->where('artista_id',$codigo)->first();
        return view('form_editar_artista',$datos);
    }

    public function eliminarArtista($id)
    {
        $artista = new ArtistasModel();
        $artista->delete($id);
        return $this->index();
    }
     public function modificarArtista()
    {
        $artista = new ArtistasModel();
        $datos = [
            'nombre'=>$this->request->getPost('txt_nombre'),
            'apellido'=>$this->request->getPost('txt_apellido'),
            'fecha_nacimiento'=>$this->request->getPost('txt_fecha_nacimiento'),
            'fecha_muerte'=>$this->request->getPost('txt_fecha_muerte'),
            'pais_id'=>$this->request->getPost('txt_pais_id')
        ];
        $codigo = $this->request->getPost('txt_codigo');
        $artista->update($codigo, $datos);
        return $this->index();
    }
}
