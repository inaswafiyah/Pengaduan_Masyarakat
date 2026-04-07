<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Response extends Model
{
    use HasFactory;


    protected $table = 'responses';

    protected $fillable = [
        'admin_id',
        'complain_id',
        'response'
    ];

    public function dataKomplen(){
        return $this->belongsTo(Complains::class, 'complain_id', 'id');
    }
    public function namaAdmin(){
        return $this->belongsTo(User::class, 'admin_id', 'id');
    }
}
