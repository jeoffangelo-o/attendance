<?php

namespace App\Models;

use CodeIgniter\Model;

class AttendanceModel extends Model
{
    protected $table            = 'attendances';
    protected $primaryKey       = 'id';
   
    protected $allowedFields    = ['student_id', 'date', 'status'];

}
