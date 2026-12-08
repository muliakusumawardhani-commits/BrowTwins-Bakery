<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class StokMenipisNotification extends Notification
{
    use Queueable;

    protected $produk;
    protected $stok;

    public function __construct($produk, $stok)
    {
        $this->produk = $produk;
        $this->stok = $stok;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'jenis' => 'stok_menipis',
            'judul' => 'Stok Produk Menipis',
            'pesan' => 'Stok ' . $this->produk->nama_produk .
                       ' tersisa ' . $this->stok . ' produk.',
            'id_produk' => $this->produk->id_produk,
            'nama_produk' => $this->produk->nama_produk,
            'stok' => $this->stok,
        ];
    }
}
