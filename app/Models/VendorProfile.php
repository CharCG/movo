<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VendorProfile extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'bank_name',
        'bank_account_number',
        'bank_account_holder',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
