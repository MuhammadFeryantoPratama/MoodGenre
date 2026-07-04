<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\ResultModel;

class Home extends BaseController
{
    public function index(): string
    {
        $userModel   = new UserModel();
        $resultModel = new ResultModel();

        $data = [
            'title'       => 'MoodGenre - Tes Kepribadian dari Genre Tontonan',
            'totalUsers'  => $userModel->countAllResults(),
            'totalTests'  => $resultModel->countAllResults(),
        ];

        return view('home/index', $data);
    }
}
