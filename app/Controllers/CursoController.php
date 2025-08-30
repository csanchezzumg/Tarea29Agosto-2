<?php

namespace App\Controllers;

use App\Models\CursoModel;
use CodeIgniter\Controller;

class CursoController extends Controller
{
    protected $cursoModel;

    public function __construct()
    {
        $this->cursoModel = new CursoModel();
    }

    public function index()
    {
        $data['cursos'] = $this->cursoModel->findAll();
        $data['titulo'] = "Listado de cursos";
        return view('cursos/index', $data);
    }
	
	public function create() {
    $this->load->view('cursos/create');
	}

	public function store() {
    $data = [
        'nombre' => $this->input->post('nombre'),
        'descripcion' => $this->input->post('descripcion'),
        'estado' => $this->input->post('estado')
    ];
    $this->CursoModel->insert($data);
    redirect('cursos');
	}
	
	public function edit($id){
    $curso = $this->cursoModel->find($id);
    if (!$curso) {
        return redirect()->to('/cursos')->with('error', 'Curso no encontrado.');
    }

    return view('cursos/edit', ['curso' => $curso]);
	}

	public function update($id){
    $this->cursoModel->update($id, [
        'nombre' => $this->request->getPost('nombre'),
        'profesor' => $this->request->getPost('profesor'),
        'inactivo' => $this->request->getPost('inactivo') ?? 0
    ]);

    return redirect()->to('/cursos')->with('success', 'Curso actualizado correctamente.');
	}
	
	public function delete($id){
    $curso = $this->cursoModel->find($id);
    if (!$curso) {
        return redirect()->to('/cursos')->with('error', 'Curso no encontrado.');
    }

    $this->cursoModel->delete($id);
    return redirect()->to('/cursos')->with('success', 'Curso eliminado correctamente.');
	}


}

?>