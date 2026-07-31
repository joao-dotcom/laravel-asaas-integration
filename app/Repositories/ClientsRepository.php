<?php

namespace App\Repositories;

use App\Models\Clients;

class ClientsRepository
{
    public function getClient(): ?Clients
    {
        return Clients::where('id', auth('api')->user()->id)->first();
    }

    public function clientUpdateCustomer(): Clients
    {
        return Clients::where('id', auth('api')->user()->id)->first();
    }
}
