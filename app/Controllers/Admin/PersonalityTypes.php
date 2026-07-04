<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PersonalityTypeModel;

class PersonalityTypes extends BaseController
{
    public function index(): string
    {
        $model = new PersonalityTypeModel();

        $data = [
            'title' => 'Kelola Tipe Kepribadian - MoodGenre',
            'types' => $model->orderBy('id', 'ASC')->findAll(),
        ];

        return view('admin/personality_types/index', $data);
    }

    public function create(): string
    {
        $data = [
            'title' => 'Tambah Tipe Kepribadian - MoodGenre',
        ];

        return view('admin/personality_types/form', $data);
    }

    public function store()
    {
        $rules = [
            'type_name'   => 'required|min_length[3]|max_length[50]',
            'description' => 'required|min_length[10]',
            'icon'        => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new PersonalityTypeModel();
        $model->save([
            'type_name'   => $this->request->getPost('type_name'),
            'description' => $this->request->getPost('description'),
            'icon'        => $this->request->getPost('icon'),
        ]);

        return redirect()->to('/admin/personality-types')->with('success', 'Tipe kepribadian berhasil ditambahkan.');
    }

    public function edit(int $id): string
    {
        $model = new PersonalityTypeModel();
        $type  = $model->find($id);

        if (!$type) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'title' => 'Edit Tipe Kepribadian - MoodGenre',
            'type'  => $type,
        ];

        return view('admin/personality_types/form', $data);
    }

    public function update(int $id)
    {
        $rules = [
            'type_name'   => 'required|min_length[3]|max_length[50]',
            'description' => 'required|min_length[10]',
            'icon'        => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new PersonalityTypeModel();
        $model->update($id, [
            'type_name'   => $this->request->getPost('type_name'),
            'description' => $this->request->getPost('description'),
            'icon'        => $this->request->getPost('icon'),
        ]);

        return redirect()->to('/admin/personality-types')->with('success', 'Tipe kepribadian berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $model = new PersonalityTypeModel();
        $model->delete($id);

        return redirect()->to('/admin/personality-types')->with('success', 'Tipe kepribadian berhasil dihapus.');
    }
}
