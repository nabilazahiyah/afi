<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class FirebaseMapping extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'firebase_mappings';

    protected $fillable = [
        'type',        // wallet / category / transaction
        'mongo_id',    // ACC013 / CAT003
        'firebase_id', // OuD7D6...
        'user_id'
    ];

    public $timestamps = true;
}