<?php

namespace App\Models;

use CodeIgniter\Model;

class PersonalityTypeModel extends Model
{
    protected $table            = 'personality_types';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['type_name', 'description', 'icon'];
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';
}
