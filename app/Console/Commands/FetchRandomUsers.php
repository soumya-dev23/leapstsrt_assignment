<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;

class FetchRandomUsers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:fetch-random-users';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        DB::transaction(function () {

            for ($i = 0; $i < 5; $i++) {

                $response = Http::get('https://randomuser.me/api/')->json();
                $user = $response['results'][0];

                $dbUser = User::firstOrCreate(
                    ['email' => $user['email']],
                    ['name' => $user['name']['first'].' '.$user['name']['last']]
                );

                $dbUser->detail()->updateOrCreate([], [
                    'gender' => $user['gender'],
                ]);

                $dbUser->location()->updateOrCreate([], [
                    'city'    => $user['location']['city'],
                    'country' => $user['location']['country'],
                ]);
            }
        });
    }
}
