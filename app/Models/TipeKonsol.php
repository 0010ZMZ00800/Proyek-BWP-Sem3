<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipeKonsol extends Model
{
    protected $table = "tipe_konsol";
    protected $primaryKey = "id";

    protected $fillable = ["nama_tipe", "tarif_per_jam"];

    // Satu tipe (misal PS5) punya banyak unit konsol
    public function konsol()
    {
        return $this->hasMany(Konsol::class, "tipe_konsol_id", "id");
    }
}
