<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Complains extends Model
{
    use HasFactory;

    protected $table = 'complains';

    protected $fillable = [
        'user_id',
        'category_id',
        'no_aduan',
        'judul',
        'image',
        'keterangan',
        'lokasi_aduan',
        'tanggal_aduan',
        'status'
    ];

    public function kategori(){
        // ManyToOne
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }

    public function pengadu(){
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

}
