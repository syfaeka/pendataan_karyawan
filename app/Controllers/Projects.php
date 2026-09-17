<?php

namespace App\Controllers;

use App\Models\ProjectModel;

class Projects extends BaseController
{
    protected $projectModel;

    public function __construct()
    {
        $this->projectModel = new ProjectModel();
    }

    public function index()
    {
        $data = [
            'title'    => 'Data Proyek',
            'projects' => $this->projectModel->orderBy('id_project', 'DESC')->findAll(),
        ];
        return view('projects/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Data Proyek',
        ];
        return view('projects/create', $data);
    }

    public function store()
    {
        $rules = [
            'nama_project' => 'required|max_length[150]',
            'client'       => 'required|max_length[150]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->projectModel->insert($this->request->getPost());
        return redirect()->to('/projects')->with('success', 'Data proyek berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $project = $this->projectModel->find($id);
        if (!$project) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'title'   => 'Edit Data Proyek',
            'project' => $project,
        ];
        return view('projects/edit', $data);
    }

    public function update($id)
    {
        $rules = [
            'nama_project' => 'required|max_length[150]',
            'client'       => 'required|max_length[150]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->projectModel->update($id, $this->request->getPost());
        return redirect()->to('/projects')->with('success', 'Data proyek berhasil diubah.');
    }

    public function delete($id)
    {
        $project = $this->projectModel->find($id);
        if ($project) {
            $this->projectModel->delete($id);
        }
        return redirect()->to('/projects')->with('success', 'Data proyek berhasil dihapus.');
    }
}
