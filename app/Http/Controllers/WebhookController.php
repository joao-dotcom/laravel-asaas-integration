<?php

namespace App\Http\Controllers;

use App\Services\WebhookService;
use Exception;
use Illuminate\Http\Request;

class WebhookController extends Controller
{
    protected $webhook_service;

    public function __construct()
    {
        $this->webhook_service = new WebhookService();
    }

    public function receive(Request $request){
        try{
            return $this->webhook_service->receive($request);
        }catch(Exception $e){
            return $e->getMessage();
        }
    }
}
