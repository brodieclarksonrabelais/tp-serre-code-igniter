<?php
namespace App\Models;
use CodeIgniter\Model;
 
class ModelePlante extends Model
{
    protected $table = 'plante';
    protected $primaryKey = 'noplante';
    protected $useAutoIncrement = false;
    protected $returnType = 'object';
    protected $allowedFields = ['noplante', 'nomplante', 'noregion'];
}