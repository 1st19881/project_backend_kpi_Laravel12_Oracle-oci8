<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KpiUser extends Model
{
    protected $connection = 'oracle';
    protected $table = 'HRMSIT.KPI_USERS';
    protected $primaryKey = 'USER_ID';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'USER_ID',
        'USERNAME',
        'PASSWORD',
        'NAMETH',
        'DEPT',
        'CODEMPID',
        'CREATE_DATE',
        'USER_LEVEL',
    ];

    protected $hidden = [
        'PASSWORD',
    ];

    /**
     * Check if user is admin level.
     */
    public function isAdmin(): bool
    {
        return strtolower($this->user_level) === 'admin';
    }
}
