<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KpiHelpdesk extends Model
{
    protected $connection = 'oracle';
    protected $table = 'HRMSIT.KPI_HELPDESK';
    protected $primaryKey = 'HEL_ID';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'HEL_ID', 'HEL_EMPLOYEE_CODE', 'HEL_NAMETH', 'HEL_TEL',
        'HEL_DETAIL', 'HEL_IMG', 'CREATE_BY', 'CREATE_DATE',
        'HEL_TITLE', 'HEL_STATUS', 'HEL_REPLY', 'HEL_REPLY_DATE',
    ];
}
