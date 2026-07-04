<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\ResultModel;
use App\Models\QuestionModel;
use App\Models\PersonalityTypeModel;

class Dashboard extends BaseController
{
    public function index(): string
    {
        $userModel        = new UserModel();
        $resultModel      = new ResultModel();
        $questionModel    = new QuestionModel();
        $personalityModel = new PersonalityTypeModel();

        // Count stats
        $totalUsers     = $userModel->where('role', 'user')->countAllResults();
        $totalTests     = $resultModel->countAllResults();
        $totalQuestions = $questionModel->countAllResults();
        $totalTypes     = $personalityModel->countAllResults();

        // Recent results
        $recentResults = $resultModel->select('results.*, users.name as user_name, personality_types.type_name, personality_types.icon')
                                     ->join('users', 'users.id = results.user_id')
                                     ->join('personality_types', 'personality_types.id = results.personality_type_id')
                                     ->orderBy('results.created_at', 'DESC')
                                     ->limit(5)
                                     ->findAll();

        $data = [
            'title'          => 'Dashboard Admin - MoodGenre',
            'totalUsers'     => $totalUsers,
            'totalTests'     => $totalTests,
            'totalQuestions' => $totalQuestions,
            'totalTypes'     => $totalTypes,
            'recentResults'  => $recentResults,
        ];

        return view('admin/dashboard', $data);
    }
}
