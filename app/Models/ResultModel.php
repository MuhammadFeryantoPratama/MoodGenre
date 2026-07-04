<?php

namespace App\Models;

use CodeIgniter\Model;

class ResultModel extends Model
{
    protected $table            = 'results';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['user_id', 'personality_type_id', 'media_type', 'total_score'];
    protected $useTimestamps    = false;
    protected $createdField     = 'created_at';

    /**
     * Get results with personality type info for a specific user
     */
    public function getByUser(int $userId): array
    {
        return $this->select('results.*, personality_types.type_name, personality_types.description as type_description, personality_types.icon')
                    ->join('personality_types', 'personality_types.id = results.personality_type_id')
                    ->where('results.user_id', $userId)
                    ->orderBy('results.created_at', 'DESC')
                    ->findAll();
    }

    /**
     * Get all results with user and personality type info (admin)
     */
    public function getAllWithDetails(): array
    {
        return $this->select('results.*, users.name as user_name, users.email as user_email, personality_types.type_name, personality_types.icon')
                    ->join('users', 'users.id = results.user_id')
                    ->join('personality_types', 'personality_types.id = results.personality_type_id')
                    ->orderBy('results.created_at', 'DESC')
                    ->findAll();
    }
}
