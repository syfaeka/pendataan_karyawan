<?php

namespace App\Controllers;

use App\Models\ProjectModel;
use App\Models\ProgressModel;

class Projects extends BaseController
{
    protected $projectModel;

    public function __construct()
    {
        $this->projectModel = new ProjectModel();
    }

    public function index()
    {
        $projects = $this->projectModel->orderBy('id_project', 'DESC')->findAll();
        $progressMap = (new ProgressModel())->getProjectProgressMap(array_column($projects, 'id_project'));

        $data = [
            'title'    => 'Data Proyek',
            'projects' => $projects,
            'progressMap' => $progressMap,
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
            'durasi_mulai' => 'required|valid_date',
            'durasi_akhir' => 'required|valid_date',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $projectData = $this->buildProjectData();
        if ($projectData === null) {
            return redirect()->back()->withInput()->with('errors', ['durasi_akhir' => 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.']);
        }

        $this->projectModel->insert($projectData);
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
            'durasi_mulai' => 'required|valid_date',
            'durasi_akhir' => 'required|valid_date',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $projectData = $this->buildProjectData();
        if ($projectData === null) {
            return redirect()->back()->withInput()->with('errors', ['durasi_akhir' => 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.']);
        }

        $this->projectModel->update($id, $projectData);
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

    /** Build trusted project data and calculate inclusive duration server-side. */
    private function buildProjectData(): ?array
    {
        $data = $this->request->getPost();
        $start = new \DateTimeImmutable($data['durasi_mulai']);
        $end = new \DateTimeImmutable($data['durasi_akhir']);

        if ($end < $start) {
            return null;
        }

        unset($data['persentase_pekerjaan']);
        $data['durasi'] = $start->diff($end)->days + 1;

        return $data;
    }
}
