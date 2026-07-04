<?php

namespace App\Models;

use CodeIgniter\Model;

class AnswerModel extends Model
{
    protected $table            = 'answers';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['question_id', 'answer_text', 'personality_type_id', 'score'];
    protected $useTimestamps    = false;
    protected $createdField     = 'created_at';
}
