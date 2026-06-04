<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Anggaran extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'Anggaran';
    protected $primaryKey = '_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        '_id',
        'user_id',
        'cat_id',
        'jumlah',
        'frekuensi_angka',
        'frekuensi_satuan',
        'icon',
        'color',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $last       = static::orderBy('_id', 'desc')->first();
            $lastNumber = $last ? (int) substr($last->_id, 3) : 0;
            $model->_id = 'ANG' . str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
        });
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'cat_id', 'id');
    }
}