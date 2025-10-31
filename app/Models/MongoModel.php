<?php

namespace App\Models;

use MongoDB\Client;

abstract class MongoModel
{
    protected $collectionName; // define in child model
    protected $collection;
    protected $client;

    public function __construct()
    {
        // Automatically resolve MongoDB client from the service container
        $this->client = app(Client::class);

        if (!$this->collectionName) {
            throw new \Exception("Collection name not defined in model.");
        }

        $database = env('DB_DATABASE', 'mydatabase');
        $this->collection = $this->client->$database->{$this->collectionName};
    }

    // Example CRUD methods
    public function create(array $data)
    {
        return $this->collection->insertOne($data);
    }

    public function findOne(array $criteria)
    {
        return $this->collection->findOne($criteria);
    }

    public function update(array $criteria, array $data)
    {
        return $this->collection->updateOne($criteria, ['$set' => $data]);
    }
}
