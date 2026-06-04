<?php
namespace App\Models;

use App\Models\Kategori;
use MongoDB\Laravel\Auth\User as Authenticatable; 
use Illuminate\Notifications\Notifiable;
use App\Models\Pemasukan;
use App\Models\Pengeluaran;
use App\Models\Rekening;
use App\Models\Wishlist;
use App\Models\ItemRutin;

class UserModel extends Authenticatable
{
    use Notifiable;

    protected $connection = 'mongodb';
    protected $collection = 'User';
    protected $table = 'User';
    protected $primaryKey = '_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [ # Daftar field yang boleh diisi massal
        '_id', 
        'nama_lengkap',
        'username',
        'email',
        'password',
        'foto',
        'api_token'
    ];

    protected $hidden = [
        'password'
    ];

    public function pemasukan(){
        return $this->hasMany(Pemasukan::class, 'user_id', "_id");
    }

    public function pengeluaran(){
        return $this->hasMany(Pengeluaran::class, 'user_id', "_id");
    }

    public function rekening(){
        return $this->hasMany(Rekening::class, 'user_id', "_id");
    }

    public function kategori(){
        return $this->hasMany(Kategori::class, 'user_id', "_id");
    }

    public function wishlist(){
        return $this->hasMany(Wishlist::class, 'user_id', '_id');
    }

    public function itemRutin(){
        return $this->hasMany(ItemRutin::class, 'user_id', '_id');
    }
}