<?php

namespace App\Models\WorkFlow;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Safe extends Model
{
    use HasFactory;

    protected $table = 'safes';

    protected $fillable = [
        'code',
        'safe_name',
        'custodian',
        'location',
        'currency',
        'chart_account_id',
        'opening_balance',
        'opening_date',
        'current_balance',
        'is_active',
        'note',
        'user_id',
        'approved_by',
        'sync',
        'updated',
    ];

    protected $casts = [
        'opening_balance' => 'decimal:2',
        'current_balance' => 'decimal:2',
        'opening_date' => 'date',
        'is_active' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function chartAccount()
    {
        return $this->belongsTo(ChartAccount::class, 'chart_account_id');
    }

    public function transactions()
    {
        return $this->hasMany(SafeTransaction::class, 'safe_id');
    }
}
