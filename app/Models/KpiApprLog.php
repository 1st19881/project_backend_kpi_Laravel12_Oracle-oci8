<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KpiApprLog extends Model
{
    protected $connection = 'oracle';
    protected $table = 'HRMSIT.KPI_APPR_LOG';
    protected $primaryKey = 'APP_LOG_ID';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'APP_LOG_ID', 'KPI_ID', 'APP1_ID', 'APP1_STATUS', 'APP1_DATE',
        'SEQ', 'CREATE_DATE', 'APP2_ID', 'APP2_STATUS', 'APP2_DATE',
        'APP3_ID', 'APP3_STATUS', 'APP3_DATE', 'APP_SCORE', 'APP_DEPT', 'APP_YEAR',
    ];

    public function header()
    {
        return $this->belongsTo(KpiHeader::class, 'KPI_ID', 'KPI_ID');
    }
}
