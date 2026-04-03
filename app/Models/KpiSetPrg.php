<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KpiSetPrg extends Model
{
    protected $connection = 'oracle';
    protected $table = 'HRMSIT.KPI_SET_PRG';
    protected $primaryKey = 'S_ID';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'S_ID', 'S_SYSTEM_PRG', 'STATUS',
    ];
}
