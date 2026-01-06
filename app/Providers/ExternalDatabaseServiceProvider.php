<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use App\Models\ExternalUser;

class ExternalDatabaseService
{
    protected $connection;

    public function __construct()
    {
        $this->connection = DB::connection('external_mysql');
    }

    /**
     * Obține utilizatori din baza de date externă
     */
    public function getUsers($limit = 10)
    {
        try {
            return ExternalUser::limit($limit)->get();
        } catch (\Exception $e) {
            \Log::error('Eroare la conectarea la baza de date externă: ' . $e->getMessage());
            return collect([]);
        }
    }

    /**
     * Caută utilizatori după email
     */
    public function findUserByEmail($email)
    {
        try {
            return ExternalUser::where('email', $email)->first();
        } catch (\Exception $e) {
            \Log::error('Eroare la căutarea utilizatorului: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Execută query custom pe baza de date externă
     */
    public function executeCustomQuery($query, $params = [])
    {
        try {
            return $this->connection->select($query, $params);
        } catch (\Exception $e) {
            \Log::error('Eroare la executarea query-ului custom: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Testează conexiunea la baza de date externă
     */
    public function testConnection()
    {
        try {
            $this->connection->getPdo();
            return [
                'status' => 'success',
                'message' => 'Conexiunea la baza de date externă este funcțională'
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'error',
                'message' => 'Eroare la conectarea la baza de date externă: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Sincronizează date între bazele de date
     */
    public function syncUsers()
    {
        try {
            $externalUsers = $this->getUsers(100);
            $syncedCount = 0;

            foreach ($externalUsers as $externalUser) {
                // Verifică dacă utilizatorul există în baza principală
                $localUser = \App\Models\User::where('email', $externalUser->email)->first();
                
                if (!$localUser) {
                    // Creează utilizator nou în baza principală
                    \App\Models\User::create([
                        'name' => $externalUser->name,
                        'email' => $externalUser->email,
                        'password' => bcrypt('default_password'), // sau altă logică
                    ]);
                    $syncedCount++;
                }
            }

            return [
                'status' => 'success',
                'synced_users' => $syncedCount
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
        }
        
        return $next($request);
    }
}
