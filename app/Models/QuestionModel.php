<?php

namespace App\Models;

use CodeIgniter\Model;

class QuestionModel extends Model
{
    protected $table            = 'questions';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['question_text', 'media_type'];
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    /**
     * Get questions by media type with their answers
     */
    public function getByMediaType(string $mediaType): array
    {
        $questions = $this->where('media_type', $mediaType)->findAll();

        $answerModel = new AnswerModel();
        foreach ($questions as &$question) {
            $question['answers'] = $answerModel->where('question_id', $question['id'])->findAll();
        }

        return $questions;
    }
}
