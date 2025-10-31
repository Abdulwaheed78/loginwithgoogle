<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use MongoDB\Client;

class MongoServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->singleton(Client::class, function ($app) {
            $host = env('MONGO_DB_HOST', '127.0.0.1');
            $port = env('MONGO_DB_PORT', 27017);
            $db = env('MONGO_DB_DATABASE', 'logingoogle');
            $user = env('MONGO_DB_USERNAME');
            $pass = env('MONGO_DB_PASSWORD');

            $uri = 'mongodb://';
            if ($user && $pass) {
                $uri .= "$user:$pass@";
            }
            $uri .= "$host:$port";

            return new Client($uri);
        });
    }

    public function boot()
    {
        //
    }
}
