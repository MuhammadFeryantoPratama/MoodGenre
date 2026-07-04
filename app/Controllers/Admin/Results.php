<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ResultModel;

class Results extends BaseController
{
    public function index(): string
    {
        $resultModel = new ResultModel();

        $data = [
            'title'   => 'Kelola Hasil Tes - MoodGenre',
            'results' => $resultModel->getAllWithDetails(),
        ];

        return view('admin/results/index', $data);
    }
}
