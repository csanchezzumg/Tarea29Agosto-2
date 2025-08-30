<?php

namespace App\Controllers;
use App\Models\CursoModel;

class CursoController extends BaseController
{
    protected $cursoModel;

    public function __construct()
    {
        $this->cursoModel = new CursoModel();
    }

    public function create()
    {
        return view('cursos/create');
    }

    public function store()
    {
        $this->cursoModel->save([
            'nombre' => $this->request->getPost('nombre'),
            'profesor' => $this->request->getPost('profesor'),
            'inactivo' => $this->request->getPost('inactivo') ?? 0
        ]);

        return redirect()->to('/cursos');
    }
}
