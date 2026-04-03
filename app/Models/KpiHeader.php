<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KpiHeader extends Model
{
    protected $connection = 'oracle';
    protected $table = 'HRMSIT.KPI_HEADER';
    protected $primaryKey = 'KPI_ID';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'KPI_ID', 'KPI_YEAR', 'EMPLOYEE_CODE', 'EMP_NAME',
        'DIVISION', 'DEPT_CODE', 'COST_CENTER', 'COST_NAME',
        'POSITION_CODE', 'POSITION_GROUP', 'POSITION_LEVEL',
        'STATUS', 'APPROVE_CODE', 'APPROVE_DATE', 'CODCOMP',
        'PLANT', 'CREATE_BY', 'CREATE_DATE', 'NOTE', 'SEQ_DOC',
    ];

    public function individuals()
    {
        return $this->hasMany(KpiIndividual::class, 'KPI_ID', 'KPI_ID');
    }

    public function score()
    {
        return $this->hasOne(KpiScore::class, 'KPI_ID', 'KPI_ID');
    }
}
