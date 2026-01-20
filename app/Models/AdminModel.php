<?php

namespace App\Models;

use CodeIgniter\Model;

class AdminModel extends Model
{
    protected $table = 'admin';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'firstname',
        'lastname',
        'email',
        'phone',
        'password',
        'user_type',
        'created_at',
        'updated_at'
    ];

    // Automatically manage timestamps
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $beforeInsert = ['hashPassword'];
    protected $beforeUpdate = ['hashPassword'];

    protected function hashPassword(array $data)
    {
        // Hash password only if it exists and is not already hashed
        if (isset($data['data']['password'])) {

            // prevent double hashing
            if (! password_get_info($data['data']['password'])['algo']) {
                $data['data']['password'] = password_hash(
                    $data['data']['password'],
                    PASSWORD_DEFAULT
                );
            }
        }

        return $data;
    }
}
