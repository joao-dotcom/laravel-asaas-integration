<?php

namespace App\Repositories;

use App\Models\Clients;

class ClientsRepository
{
    public static function getClient(): ?Clients
    {
        return Clients::where('id', auth('api')->user()->id)->first();
    }

    public static function clientUpdateCustomer(): ?Clients
    {
        return Clients::where('id', auth('api')->user()->id)->first();
    }
}
