<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\JsonResponse;

class ClientController extends Controller
{
    public function __invoke(): JsonResponse
    {
        return response()->json(
            Client::with('websites')->orderBy('email')->get()
        );
    }
}
