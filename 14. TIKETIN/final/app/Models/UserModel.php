<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $allowedFields = ['role_id', 'name', 'email', 'password', 'phone', 'status'];
    protected $useTimestamps = true;

    public function withRole(int $id): ?array
    {
        return $this->select('users.*, roles.role_name')->join('roles', 'roles.id = users.role_id')->find($id);
    }
}
