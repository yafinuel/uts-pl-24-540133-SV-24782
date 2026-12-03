<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RestockPlan extends Model
{
    protected $fillable = [
        'user_id',
        'product_id',
        'target_qty',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'target_qty' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
