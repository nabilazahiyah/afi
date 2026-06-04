<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class ItemRutin extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'ItemRutin';
    protected $primaryKey = '_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        '_id',
        'user_id',
        'item_name',
        'amount',
        'frequency',
        'start_date',
        'end_date',
        'due_day',
        'cat_id',
        'icon',
        'color',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $last       = static::orderBy('_id', 'desc')->first();
            $lastNumber = $last ? (int) substr($last->_id, 3) : 0;
            $model->_id = 'REC' . str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
        });
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'cat_id', 'id');
    }
}