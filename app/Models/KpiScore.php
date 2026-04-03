<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KpiScore extends Model
{
    protected $connection = 'oracle';
    protected $table = 'HRMSIT.KPI_SCORE';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'EMPLOYEE_CODE', 'KPI_YEAR', 'KPI_ID', 'SEQ',
        'COPORATE_WEIGHT', 'DEVISION_WEIGHT', 'INDIVIDUAL_WEIGHT',
        'SCORE', 'CREATE_BY', 'CREATE_DATE', 'UPDATE_BY', 'UPDATE_DATE',
    ];

    public function header()
    {
        return $this->belongsTo(KpiHeader::class, 'KPI_ID', 'KPI_ID');
    }
}
