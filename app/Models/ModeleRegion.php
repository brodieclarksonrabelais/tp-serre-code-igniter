<?php
namespace App\Models;
use CodeIgniter\Model;
 
class ModeleRegion extends Model
{
    protected $table = 'region';
    protected $primaryKey = 'noregion';
    protected $useAutoIncrement = false;
    protected $returnType = 'object';
    protected $allowedFields = ['noregion', 'nomregion'];
}