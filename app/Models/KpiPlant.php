<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KpiPlant extends Model
{
    protected $connection = 'oracle';
    protected $table = 'HRMSIT.KPI_PLANT';
    protected $primaryKey = 'PLANTNO';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'PLANTNO', 'PLANTNAME', 'PLANTSHORTNAME',
    ];
}
