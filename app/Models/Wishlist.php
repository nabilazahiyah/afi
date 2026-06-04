<?php
namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;
use App\Models\UserModel;

class Wishlist extends Model{
    protected $connection = 'mongodb';
    protected $table = 'Wishlist';

    protected $primaryKey = '_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;
    protected $fillable = [
        '_id',
        'user_id',
        'goal_name',
        'target_amount',
        'start_saving_date',
        'target_date',
        'saving_frequency',
        'current_amount',
        'recommended_saving',
        'color'
    ];

    public function user(){
        return $this->belongsTo(UserModel::class, 'user_id', '_id');
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $last       = static::orderBy('_id', 'desc')->first();
            $lastNumber = $last ? (int) substr($last->_id, 4) : 0;
            $model->_id = 'GOAL' . str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
        });
    }
}
