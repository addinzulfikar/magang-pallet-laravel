<?php

namespace App\Models;

use Database\Factories\CustomerFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'phone', 'address'])]
class Customer extends Model
{
    /** @use HasFactory<CustomerFactory> */
    use HasFactory;

    /**
     * @return HasMany<PalletTransaction, $this>
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(PalletTransaction::class);
    }

    /**
     * Palet yang sedang dipegang customer: total keluar dikurangi total kembali.
     */
    public function palletBalance(): int
    {
        $out = (int) $this->transactions()->where('type', 'out')->sum('quantity');
        $in = (int) $this->transactions()->where('type', 'in')->sum('quantity');

        return $out - $in;
    }
}
