<?php

namespace App\Controllers;

use App\Models\QuestionModel;
use App\Models\AnswerModel;
use App\Models\PersonalityTypeModel;
use App\Models\ResultModel;

class Test extends BaseController
{
    public function index(): string
    {
        $data = [
            'title' => 'Pilih Tes - MoodGenre',
        ];

        return view('test/index', $data);
    }

    public function start(string $mediaType): string
    {
        // Validate media type
        if (!in_array($mediaType, ['anime', 'film', 'drama'])) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $questionModel = new QuestionModel();
        $questions = $questionModel->getByMediaType($mediaType);

        if (empty($questions)) {
            return redirect()->to('/test')->with('error', 'Belum ada pertanyaan untuk kategori ini.');
        }

        $mediaLabels = [
            'anime' => 'Anime',
            'film'  => 'Film',
            'drama' => 'Drama',
        ];

        $data = [
            'title'      => 'Tes ' . $mediaLabels[$mediaType] . ' - MoodGenre',
            'mediaType'  => $mediaType,
            'mediaLabel' => $mediaLabels[$mediaType],
            'questions'  => $questions,
        ];

        return view('test/start', $data);
    }

    public function submit()
    {
        $mediaType = $this->request->getPost('media_type');
        $answers   = $this->request->getPost('answers');

        if (!$mediaType || !$answers || !is_array($answers)) {
            return redirect()->to('/test')->with('error', 'Data tes tidak valid.');
        }

        $answerModel = new AnswerModel();

        // Calculate scores per personality type
        $scores = [];
        foreach ($answers as $questionId => $answerId) {
            $answer = $answerModel->find($answerId);
            if ($answer) {
                $ptId = $answer['personality_type_id'];
                if (!isset($scores[$ptId])) {
                    $scores[$ptId] = 0;
                }
                $scores[$ptId] += (int) $answer['score'];
            }
        }

        if (empty($scores)) {
            return redirect()->to('/test')->with('error', 'Jawaban tidak valid.');
        }

        // Find personality type with highest score
        $winnerTypeId = array_keys($scores, max($scores))[0];
        $totalScore   = max($scores);

        // Save result
        $resultModel = new ResultModel();
        $resultModel->save([
            'user_id'             => session()->get('userId'),
            'personality_type_id' => $winnerTypeId,
            'media_type'          => $mediaType,
            'total_score'         => $totalScore,
        ]);

        $resultId = $resultModel->getInsertID();

        return redirect()->to('/test/result/' . $resultId);
    }

    public function result(int $id): string
    {
        $resultModel = new ResultModel();
        $result = $resultModel->select('results.*, personality_types.type_name, personality_types.description as type_description, personality_types.icon')
                              ->join('personality_types', 'personality_types.id = results.personality_type_id')
                              ->where('results.id', $id)
                              ->where('results.user_id', session()->get('userId'))
                              ->first();

        if (!$result) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $mediaLabels = [
            'anime' => 'Anime',
            'film'  => 'Film',
            'drama' => 'Drama',
        ];

        $data = [
            'title'      => 'Hasil Tes - MoodGenre',
            'result'     => $result,
            'mediaLabel' => $mediaLabels[$result['media_type']] ?? $result['media_type'],
        ];

        return view('test/result', $data);
    }

    public function history(): string
    {
        $resultModel = new ResultModel();
        $results = $resultModel->getByUser(session()->get('userId'));

        $data = [
            'title'   => 'Riwayat Tes - MoodGenre',
            'results' => $results,
        ];

        return view('test/history', $data);
    }
}
