<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\QuestionModel;
use App\Models\AnswerModel;
use App\Models\PersonalityTypeModel;

class Questions extends BaseController
{
    public function index(): string
    {
        $questionModel = new QuestionModel();
        $questions = $questionModel->orderBy('media_type', 'ASC')
                                   ->orderBy('id', 'ASC')
                                   ->findAll();

        $data = [
            'title'     => 'Kelola Pertanyaan - MoodGenre',
            'questions' => $questions,
        ];

        return view('admin/questions/index', $data);
    }

    public function create(): string
    {
        $personalityModel = new PersonalityTypeModel();

        $data = [
            'title'            => 'Tambah Pertanyaan - MoodGenre',
            'personalityTypes' => $personalityModel->findAll(),
        ];

        return view('admin/questions/form', $data);
    }

    public function store()
    {
        $rules = [
            'question_text' => 'required|min_length[10]',
            'media_type'    => 'required|in_list[anime,film,drama]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $questionModel = new QuestionModel();
        $questionModel->save([
            'question_text' => $this->request->getPost('question_text'),
            'media_type'    => $this->request->getPost('media_type'),
        ]);

        $questionId = $questionModel->getInsertID();

        // Save answers
        $answerModel   = new AnswerModel();
        $answerTexts   = $this->request->getPost('answer_text');
        $answerTypes   = $this->request->getPost('answer_personality_type_id');
        $answerScores  = $this->request->getPost('answer_score');

        if ($answerTexts) {
            foreach ($answerTexts as $i => $text) {
                if (!empty($text)) {
                    $answerModel->save([
                        'question_id'         => $questionId,
                        'answer_text'         => $text,
                        'personality_type_id' => $answerTypes[$i] ?? 1,
                        'score'               => $answerScores[$i] ?? 3,
                    ]);
                }
            }
        }

        return redirect()->to('/admin/questions')->with('success', 'Pertanyaan berhasil ditambahkan.');
    }

    public function edit(int $id): string
    {
        $questionModel    = new QuestionModel();
        $answerModel      = new AnswerModel();
        $personalityModel = new PersonalityTypeModel();

        $question = $questionModel->find($id);
        if (!$question) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'title'            => 'Edit Pertanyaan - MoodGenre',
            'question'         => $question,
            'answers'          => $answerModel->where('question_id', $id)->findAll(),
            'personalityTypes' => $personalityModel->findAll(),
        ];

        return view('admin/questions/form', $data);
    }

    public function update(int $id)
    {
        $rules = [
            'question_text' => 'required|min_length[10]',
            'media_type'    => 'required|in_list[anime,film,drama]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $questionModel = new QuestionModel();
        $questionModel->update($id, [
            'question_text' => $this->request->getPost('question_text'),
            'media_type'    => $this->request->getPost('media_type'),
        ]);

        // Delete old answers and re-insert
        $answerModel = new AnswerModel();
        $answerModel->where('question_id', $id)->delete();

        $answerTexts  = $this->request->getPost('answer_text');
        $answerTypes  = $this->request->getPost('answer_personality_type_id');
        $answerScores = $this->request->getPost('answer_score');

        if ($answerTexts) {
            foreach ($answerTexts as $i => $text) {
                if (!empty($text)) {
                    $answerModel->save([
                        'question_id'         => $id,
                        'answer_text'         => $text,
                        'personality_type_id' => $answerTypes[$i] ?? 1,
                        'score'               => $answerScores[$i] ?? 3,
                    ]);
                }
            }
        }

        return redirect()->to('/admin/questions')->with('success', 'Pertanyaan berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $questionModel = new QuestionModel();
        $questionModel->delete($id);

        return redirect()->to('/admin/questions')->with('success', 'Pertanyaan berhasil dihapus.');
    }
}
