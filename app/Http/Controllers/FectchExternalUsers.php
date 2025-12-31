<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class FectchExternalUsers extends Controller
{
    use \App\Traits\ApiResponses;
    // Fectch external users logic here
    public function fetchUsers(Request $request)
    {
        // Example logic to fetch external users
        // This is just a placeholder; replace with actual implementation
        $response = Http::get('https://jsonplaceholder.typicode.com/users');
        if ($response->successful()) {
            return $this->success($response->json(), "External users fetched successfully");
        } else {
            return $this->error([$response->error_log()], "Failed to fetch external users", $response->status());
        }
    }
}
