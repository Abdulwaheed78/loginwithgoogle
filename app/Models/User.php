<?php

namespace App\Models;

class User extends MongoModel
{
    protected $collectionName = 'users';
    protected $fillable = ['name', 'email', 'password', 'google_id', 'google_token', 'google_refresh_token', 'token_expires_at'];
    protected $hidden = ['password', 'remember_token'];
}
