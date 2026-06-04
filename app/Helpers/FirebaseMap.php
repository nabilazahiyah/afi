<?php

use App\Models\FirebaseMapping;

function getFirebaseWalletId($mongoId)
{
    return FirebaseMapping::where('type', 'wallet')
        ->where('mongo_id', $mongoId)
        ->first()
        ?->firebase_id;
}

function getFirebaseCategoryId($mongoId)
{
    return FirebaseMapping::where('type', 'category')
        ->where('mongo_id', $mongoId)
        ->first()
        ?->firebase_id;
}