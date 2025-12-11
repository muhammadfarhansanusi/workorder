<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    // Menggunakan trait HasFactory untuk factory model (opsional, tapi disarankan)
    use HasFactory;

    /**
     * Nama tabel yang terkait dengan model.
     * Biasanya diatur secara otomatis ke bentuk jamak dari nama model (settings).
     *
     * @var string
     */
    protected $table = 'settings';

    /**
     * Kunci utama (primary key) untuk model.
     * Biasanya diatur secara otomatis ke 'id'.
     *
     * @var string
     */
    protected $primaryKey = 'id';

    /**
     * Menunjukkan apakah primary key-nya adalah auto-incrementing.
     * Biasanya diatur secara otomatis ke true.
     *
     * @var bool
     */
    public $incrementing = true;

    /**
     * Tipe data untuk primary key.
     * Biasanya diatur secara otomatis ke 'int'.
     *
     * @var string
     */
    protected $keyType = 'int';

    /**
     * Atribut yang dapat diisi secara massal (mass assignable).
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'key',
        'value',
    ];

    /**
     * Atribut yang harus di-casting ke tipe native.
     * Berguna jika kolom 'value' menyimpan data JSON atau array yang perlu diolah.
     *
     * @var array<string, string>
     */
    protected $casts = [
        // 'value' => 'array', // Contoh jika 'value' menyimpan data JSON
    ];

    /**
     * Menunjukkan apakah model harus menggunakan kolom timestamps ('created_at' dan 'updated_at').
     * Model Laravel secara default mengaturnya ke true.
     *
     * @var bool
     */
    public $timestamps = true;

    // --- Definisi Relasi (jika ada) ---
    // public function user()
    // {
    //     return $this->belongsTo(User::class);
    // }
}