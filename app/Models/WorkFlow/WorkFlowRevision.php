<?php

namespace App\Models\WorkFlow;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/** One earlier version of a flow work document (see App\Services\WorkFlow\WorkFlowRevisionService). */
class WorkFlowRevision extends Model
{
    protected $fillable = [
        'document_type',
        'document_id',
        'revision_no',
        'snapshot',
        'replaced_by',
    ];

    protected $casts = [
        'revision_no' => 'integer',
        'snapshot' => 'array',
    ];

    public function replacedBy()
    {
        return $this->belongsTo(User::class, 'replaced_by');
    }
}
