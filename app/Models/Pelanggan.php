<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    protected $table = "pelanggan";
    protected $primaryKey = "id";

    protected $fillable = ["nama", "no_hp", "alamat"];

    // Satu pelanggan bisa menyewa berkali-kali
    public function sewa()
    {
        return $this->hasMany(Sewa::class, "pelanggan_id", "id");
    }
}
