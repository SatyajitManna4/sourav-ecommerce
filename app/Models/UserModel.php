<?php namespace App\Models;

use CodeIgniter\Model;
class UserModel extends Model
{
    protected $primaryKey = 'user_id';
    protected $table = 'users';
    protected $useSoftDeletes = true;
    protected $deletedField = 'deleted_at';
    protected $allowedFields = [
        'user_name',
        'user_email',
        'user_password',
        'user_phone',
        'created_at',
        'updated_at',
        'deleted_at',
        'confirm_password'
    ];
}