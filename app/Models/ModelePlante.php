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

        public function getPlantesDUneRegion()
    {
        return $this->join('region', 'region.noregion = p.noregion', 'inner')
        ->select('noplante, nomplante, region.noregion');
    }

     public function find($noRegion = null)
    {
        $builder = $this->builder();
        return $builder->where(['noregion' => $noRegion])->get()->getResult();
    }
}