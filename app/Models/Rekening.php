<?php
namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;
use App\Models\UserModel;
use App\Models\Pemasukan;
use App\Models\Pengeluaran;

class Rekening extends Model{
    protected $connection = 'mongodb';
    protected $collection = 'Rekening';
    protected $table = 'Rekening';

    protected $primaryKey = '_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        '_id',
        'user_id',
        'account_name',
        'wallet_name',
        'balance',
        'color'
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
            $model->_id = 'ACC' . str_pad($newNumber, 3, '0', STR_PAD_LEFT);
        });
    }
    public function user(){
        return $this->belongsTo(UserModel::class, 'user_id', '_id');
    }

    public function pemasukan(){
        return $this->hasMany(Pemasukan::class, 'account_id', "_id");
    }

    public function pengeluaran(){
        return $this->hasMany(Pengeluaran::class, 'account_id', "_id");
    }
}