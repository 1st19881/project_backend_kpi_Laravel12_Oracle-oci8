<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KpiIndividual extends Model
{
    protected $connection = 'oracle';
    protected $table = 'HRMSIT.KPI_INDIVIDUAL';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'EMPLOYEE_CODE', 'KPI_YEAR', 'KPI_ID', 'RECORD_ID',
        'ITEM', 'EM_LEVEL', 'WEIGHT', 'TARGET', 'RESPONDSIBLE_BY',
        'Q1', 'Q2', 'Q3', 'Q4', 'RESULT', 'STATUS',
        'CALCULES', 'TARGET_VAL', 'GROUP_ITEM', 'RNUM', 'FORMULA',
    ];

    public function header()
    {
        return $this->belongsTo(KpiHeader::class, 'KPI_ID', 'KPI_ID');
    }
}
