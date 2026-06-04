<?php
namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;
use App\Models\Pemasukan;
use App\Models\Pengeluaran;

class Kategori extends Model{
    protected $connection = 'mongodb';
    protected $table = 'Kategori';

    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        '_id',
        'category_name',
        'type'
    ];

    public function pemasukan(){
        return $this->hasMany(Pemasukan::class, 'cat_id', '_id');
    }

    public function pengeluaran(){
        return $this->hasMany(Pengeluaran::class, 'cat_id', '_id');
    }
}