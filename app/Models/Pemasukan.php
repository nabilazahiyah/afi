<?php

namespace App\Models;

use App\Models\UserModel;
use App\Models\Rekening;
use App\Models\Kategori;
use MongoDB\Laravel\Eloquent\Model;

class Pemasukan extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'Pemasukan';

    protected $primaryKey = '_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        '_id',
        'user_id',
        'income_name',
        'amount',
        'account_id',
        'cat_id'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $last = static::orderBy('_id', 'desc')->first();

            if ($last) {
                $lastNumber = (int) substr($last->_id, 3);
                $newNumber  = $lastNumber + 1;
            } else {
                $newNumber = 1;
            }
            $model->_id = 'INC' . str_pad($newNumber, 3, '0', STR_PAD_LEFT);
        });
    }

    public function user(){
        return $this->belongsTo(UserModel::class, 'user_id', '_id');
    }

    public function rekening(){
        return $this->belongsTo(Rekening::class, 'account_id', '_id');
    }

    public function kategori(){
        return $this->belongsTo(Kategori::class, 'cat_id', 'id');
    }
}