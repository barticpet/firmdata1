<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\ExternalDatabaseService;

class SyncExternalData extends Command
{
    protected $signature = 'external:sync {--test : Testează doar conexiunea}';
    protected $description = 'Sincronizează datele din baza de date externă';

    public function handle(ExternalDatabaseService $service)
    {
        if ($this->option('test')) {
            $result = $service->testConnection();
            $this->info($result['message']);
            return $result['status'] === 'success' ? 0 : 1;
        }

        $this->info('Începe sincronizarea...');
        $result = $service->syncUsers();
        
        if ($result['status'] === 'success') {
            $this->info("Sincronizare completă! {$result['synced_users']} utilizatori sincronizați.");
            return 0;
        } else {
            $this->error("Eroare la sincronizare: {$result['message']}");
            return 1;
        }
    }
}

