<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelLogmasuk extends Model
{
    protected $table = 'logmasuk';
    protected $primaryKey = 'id';
    protected $allowedFields = ['firstname', 'lastname', 'email', 'datelogin', 'datetimelogin', 'locationcode', 'level', 'locationname', 'ip'];
}
