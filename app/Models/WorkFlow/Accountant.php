<?php

namespace App\Models\WorkFlow;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Accountant extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'job_request_id',
        'invoice_id',
        'payment_id',
        'posting_date',
        'entry_type',
        'debit_account_id',
        'credit_account_id',
        'amount',
        'currency',
        'reference_no',
        'status',
        'is_posted',
        'note',
        'user_id',
        'approved_by',
        'approved_at',
        'sync',
        'updated',
    ];

    protected $casts = [
        'posting_date' => 'date',
        'approved_at' => 'datetime',
        'is_posted' => 'integer',
        'amount' => 'decimal:2',
    ];

    public function jobRequest()
    {
        return $this->belongsTo(JobRequest::class, 'job_request_id');
    }

    public function invoice()
    {
        return $this->belongsTo(Invoice::class, 'invoice_id');
    }

    public function debitAccount()
    {
        return $this->belongsTo(ChartAccount::class, 'debit_account_id');
    }

    public function creditAccount()
    {
        return $this->belongsTo(ChartAccount::class, 'credit_account_id');
    }

    public function payment()
    {
        return $this->belongsTo(Payment::class, 'payment_id');
    }

    public function lines()
    {
        return $this->hasMany(AccountantEntryLine::class, 'accountant_id')
            ->orderBy('line_order')
            ->orderBy('id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function audits()
    {
        return $this->hasMany(AccountantAudit::class, 'accountant_id');
    }

    public static function nextTreeSequentialCode(
        ?int $debitAccountId = null,
        ?int $creditAccountId = null,
        ?string $postingDate = null,
        array $entryLines = []
    ): string {
        // Format: ACC-{year}-{month}-{serial}, e.g. ACC-26-11-0001 (serial restarts every month).
        $date = self::resolvePostingDate($postingDate);

        $prefix = 'ACC-'.$date->format('y').'-'.$date->format('m').'-';
        $next = self::resolveNextSequenceForPrefix($prefix);

        return $prefix.str_pad((string)$next, 4, '0', STR_PAD_LEFT);
    }

    private static function resolvePostingDate(?string $postingDate): Carbon
    {
        try {
            if ($postingDate !== null && trim((string)$postingDate) !== '') {
                return Carbon::parse($postingDate);
            }
        } catch (\Throwable $e) {
            // fallback to today
        }

        return Carbon::now();
    }

    private static function resolveNextSequenceForPrefix(string $prefix): int
    {
        $codes = self::query()
            ->where('code', 'like', $prefix.'%')
            ->pluck('code');

        $max = 0;
        foreach ($codes as $code) {
            $code = (string)$code;
            if (preg_match('/(\d+)$/', $code, $matches)) {
                $max = max($max, (int)$matches[1]);
            }
        }

        return $max + 1;
    }
}
