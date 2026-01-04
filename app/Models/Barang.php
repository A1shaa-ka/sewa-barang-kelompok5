<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Barang extends Model
{
    protected $fillable = ['nama', 'kategori', 'stok', 'keterangan'];

    public function sewas(): HasMany
    {
        return $this->hasMany(Sewa::class);
    }
}

