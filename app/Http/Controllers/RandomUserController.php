<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;

class RandomUserController extends Controller
{
    public function fetch()
    {
        DB::transaction(function () {

            for ($i = 0; $i < 5; $i++) {

                $response = Http::get('https://randomuser.me/api/')->json();
                $user = $response['results'][0];

                // Create user
                $dbUser = User::firstOrCreate(
                    ['email' => $user['email']],
                    ['name' => $user['name']['first'].' '.$user['name']['last']]
                );

                // Gender
                $dbUser->detail()->updateOrCreate([], [
                    'gender' => $user['gender'],
                ]);

                // Location
                $dbUser->location()->create([
                    'city'    => $user['location']['city'],
                    'country' => $user['location']['country'],
                ]);
            }
        });

        return response()->json([
            'status'  => true,
            'message' => '5 random users fetched and saved successfully'
        ]);
    }
}
