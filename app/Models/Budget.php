<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Budget extends Model
{
    protected $fillable = ['user_id', 'category', 'limit_amount', 'month_year', 'description'];

    protected function casts(): array
    {
        return ['limit_amount' => 'decimal:2'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getSpentAmountAttribute(): float
    {
        [$year, $month] = explode('-', $this->month_year);

        return (float) Transaction::where('user_id', $this->user_id)->where('category', $this->category)->where('type', 'expense')
        ->whereYear('transaction_date', $year)->whereMonth('transaction_date', $month)->sum('amount');
    }
}
