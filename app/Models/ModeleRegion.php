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

    public function getPlantesDUneRegion()
    {
        return $this->join('plante p', 'region.noregion = p.noregion', 'inner')
        ->select('nomplante');
    }

     public function find($noCommande = null)
    {
        $builder = $this->builder();
        return $builder->where(['noregion' => $noRegion])->get()->getResult();
    }
}