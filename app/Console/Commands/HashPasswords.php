<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\UserModel;
use Illuminate\Support\Facades\Hash;

class HashPasswords extends Command
{
    protected $signature = 'hash:passwords';
    protected $description = 'Hash semua password user';

    public function handle()
    {
        $users = UserModel::all();
        foreach ($users as $user) {
            $user->password = Hash::make($user->password);
            $user->save();
        }
        $this->info('Done! ' . count($users) . ' password berhasil di-hash.');
    }
}