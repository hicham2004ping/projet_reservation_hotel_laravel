<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class affichermessage extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'message:afficher';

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
        $this->info('Message affiché toutes les minutes');
        return 0;
    }
}
