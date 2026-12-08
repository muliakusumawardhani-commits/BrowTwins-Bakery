<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pesanan extends Model
{
    protected $table = 'pesanans';

    protected $primaryKey = 'id_pesanan';

    
protected $fillable = [
    'kode_pesanan',
    'id_user',
    'nama_pelanggan',
    'no_hp',
    'tanggal_pesanan',
    'tanggal_pickup',
    'batch',
    'jam_pickup',
    'total_harga',
    'status_pesanan',
    'metode_pembayaran',
    'snap_token',
    'midtrans_transaction_id',
];


    protected function casts(): array
    {
        return [
            'tanggal_pesanan' => 'datetime',
            'tanggal_pickup' => 'date',
            'total_harga' => 'decimal:2',
        ];
    }

    public function detailPesanans(): HasMany
    {
        return $this->hasMany(
            DetailPesanan::class,
            'id_pesanan',
            'id_pesanan'
        );
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'id_user',
            'id_user'
        );
    }
}
