<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class SetupProjectCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'project:setup';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Configure le projet et initialise la base de données';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🚀 Configuration du projet Gestion Visiteurs...');
        $this->newLine();

        // 1. Générer la clé d'application
        $this->info('1️⃣  Génération de la clé d\'application...');
        Artisan::call('key:generate');
        $this->info('✓ Clé générée avec succès!');
        $this->newLine();

        // 2. Vérifier la connexion à la base de données
        $this->info('2️⃣  Vérification de la connexion à la base de données...');
        try {
            \DB::connection()->getPdo();
            $this->info('✓ Connexion à la base de données établie!');
        } catch (\Exception $e) {
            $this->error('✗ Erreur de connexion à la base de données!');
            $this->error('Vérifiez vos paramètres dans le fichier .env');
            return 1;
        }
        $this->newLine();

        // 3. Exécuter les migrations
        $this->info('3️⃣  Exécution des migrations...');
        if ($this->confirm('Voulez-vous réinitialiser la base de données (migrate:fresh)?', false)) {
            Artisan::call('migrate:fresh');
        } else {
            Artisan::call('migrate');
        }
        $this->info('✓ Migrations exécutées avec succès!');
        $this->newLine();

        // 4. Exécuter les seeders
        $this->info('4️⃣  Création de l\'utilisateur admin...');
        Artisan::call('db:seed', ['--class' => 'AdminUserSeeder']);
        $this->info('✓ Utilisateur admin créé!');
        $this->newLine();

        // 5. Nettoyer le cache
        $this->info('5️⃣  Nettoyage du cache...');
        Artisan::call('cache:clear');
        Artisan::call('config:clear');
        Artisan::call('view:clear');
        $this->info('✓ Cache nettoyé!');
        $this->newLine();

        // 6. Créer le lien de stockage
        $this->info('6️⃣  Création du lien symbolique de stockage...');
        try {
            Artisan::call('storage:link');
            $this->info('✓ Lien de stockage créé!');
        } catch (\Exception $e) {
            $this->warn('⚠ Le lien de stockage existe déjà ou n\'a pas pu être créé');
        }
        $this->newLine();

        // Résumé final
        $this->newLine();
        $this->info('🎉 Configuration terminée avec succès!');
        $this->newLine();
        
        $this->table(
            ['Information', 'Valeur'],
            [
                ['URL Application', config('app.url')],
                ['Email Admin', 'admin@evenement.com'],
                ['Mot de passe Admin', 'password123'],
                ['Page inscription', config('app.url') . '/visiteurs/inscription'],
                ['Dashboard Admin', config('app.url') . '/dashboard'],
                ['Scanner QR', config('app.url') . '/scanner'],
            ]
        );

        $this->newLine();
        $this->info('📌 Prochaines étapes :');
        $this->info('   1. Configurez votre service email dans le fichier .env');
        $this->info('   2. Lancez le serveur : php artisan serve');
        $this->info('   3. Accédez à l\'application dans votre navigateur');
        $this->newLine();
        
        $this->comment('💡 Conseil : Changez le mot de passe admin après la première connexion!');
        
        return 0;
    }
}