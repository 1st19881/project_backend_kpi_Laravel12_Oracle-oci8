<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KpiApprover extends Model
{
    protected $connection = 'oracle';
    protected $table = 'HRMSIT.KPI_APPROVER';
    protected $primaryKey = 'APP_ID';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'APP_ID', 'USER_ID', 'APP_LEVEL', 'COSTCENTER', 'DEPT',
        'STATUS', 'CREATE_BY', 'CREATE_DATE', 'UPDATE_BY', 'UPDATE_DATE',
        'PLANT', 'APRR_ROE', 'CODCOMP', 'COST_NAME', 'GRADE', 'BRAND',
    ];
}
