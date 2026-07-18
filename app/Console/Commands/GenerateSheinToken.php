<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;

class GenerateSheinToken extends Command
{
    protected $signature = 'shein:token';
    protected $description = 'Generate API token for Shein Chrome Extension';

    public function handle()
    {
        $user = User::first();
        
        if (!$user) {
            $this->error('No user found in database');
            return 1;
        }

        $token = $user->createToken('shein-extension');
        
        $this->info('API Token generated successfully!');
        $this->info('Token: ' . $token->plainTextToken);
        $this->info('User ID: ' . $user->id);
        $this->info('User Email: ' . $user->email);
        
        return 0;
    }
}
