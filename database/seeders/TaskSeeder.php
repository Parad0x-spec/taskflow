<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Tag;
use App\Models\Task;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    private array $tasksByProject = [
        'Projet Laravel ESGI' => [
            ['title' => 'Créer les migrations (users, projects, tasks, tags)', 'description' => 'Définir le schéma de base de données avec les colonnes nécessaires et les contraintes de clés étrangères.', 'status' => 'done', 'tags' => ['feature']],
            ['title' => 'Implémenter l\'authentification avec Laravel Breeze', 'description' => 'Installer et configurer Breeze pour la gestion des sessions, inscription et connexion.', 'status' => 'done', 'tags' => ['feature']],
            ['title' => 'CRUD Projets avec vérification de propriété', 'description' => 'Implémenter les routes resourceful et s\'assurer qu\'un utilisateur ne peut accéder qu\'à ses propres projets.', 'status' => 'done', 'tags' => ['feature']],
            ['title' => 'CRUD Tâches avec relation tags (many-to-many)', 'description' => 'Créer le TaskController imbriqué et gérer la table pivot task_tag pour l\'association des tags.', 'status' => 'in_progress', 'tags' => ['feature', 'en-cours']],
            ['title' => 'Dashboard avec statistiques (projets, tâches, en cours)', 'description' => 'Afficher un résumé des activités de l\'utilisateur sur la page d\'accueil après connexion.', 'status' => 'in_progress', 'tags' => ['feature', 'en-cours']],
            ['title' => 'Badges de statut colorés sur les tâches', 'description' => 'Afficher todo en gris, in_progress en bleu et done en vert avec des badges Tailwind CSS.', 'status' => 'done', 'tags' => ['feature']],
            ['title' => 'Rédiger le README avec les instructions d\'installation', 'description' => 'Documenter les étapes d\'installation, les identifiants de test et les fonctionnalités de l\'application.', 'status' => 'todo', 'tags' => ['urgent']],
            ['title' => 'Corriger le bug de suppression en cascade des tâches', 'description' => 'Lorsqu\'un projet est supprimé, s\'assurer que les tâches associées et leurs pivots de tags sont aussi supprimés.', 'status' => 'todo', 'tags' => ['bug', 'urgent']],
        ],
        'Lab Proxmox Cybersec' => [
            ['title' => 'Installer Proxmox VE sur le serveur dédié', 'description' => 'Installer Proxmox 8.x, configurer le réseau bridge et le stockage LVM.', 'status' => 'done', 'tags' => ['lab']],
            ['title' => 'Déployer la VM Metasploitable 2', 'description' => 'Importer l\'OVA Metasploitable dans Proxmox et configurer le réseau isolé.', 'status' => 'done', 'tags' => ['lab', 'pentest']],
            ['title' => 'Configurer pfSense comme firewall de lab', 'description' => 'Installer pfSense, créer les VLANs attacker/target/management et configurer les règles de filtrage.', 'status' => 'in_progress', 'tags' => ['lab', 'réseau', 'en-cours']],
            ['title' => 'Déployer DVWA (Damn Vulnerable Web Application)', 'description' => 'Monter une VM avec Apache/PHP et installer DVWA pour s\'exercer aux vulnérabilités web.', 'status' => 'in_progress', 'tags' => ['lab', 'web', 'en-cours']],
            ['title' => 'Installer Wazuh SIEM pour la supervision', 'description' => 'Déployer le manager Wazuh et les agents sur les VMs du lab pour centraliser les logs.', 'status' => 'todo', 'tags' => ['lab', 'réseau']],
            ['title' => 'Documenter le schéma réseau du lab', 'description' => 'Créer un diagramme réseau avec les IPs, VLANs et rôles de chaque machine.', 'status' => 'todo', 'tags' => ['lab']],
        ],
        'Préparation TryHackMe' => [
            ['title' => 'Compléter le path "Pre-Security"', 'description' => 'Finir les modules fondamentaux : réseaux, Linux, web et sécurité offensive introductive.', 'status' => 'done', 'tags' => ['révision']],
            ['title' => 'Valider le path "Jr Penetration Tester"', 'description' => 'Compléter les salles sur Metasploit, Burp Suite, exploitation web et reporting de pentest.', 'status' => 'in_progress', 'tags' => ['pentest', 'en-cours']],
            ['title' => 'Finir les salles OWASP Top 10', 'description' => 'Pratiquer les 10 vulnérabilités OWASP les plus critiques avec les exercices guidés TryHackMe.', 'status' => 'in_progress', 'tags' => ['web', 'pentest', 'en-cours']],
            ['title' => 'Compléter le path "SOC Level 1"', 'description' => 'Apprendre l\'analyse des logs, la détection d\'intrusion et la réponse à incident.', 'status' => 'todo', 'tags' => ['révision']],
            ['title' => 'Rédiger des writeups pour les rooms complétées', 'description' => 'Documenter les méthodologies et solutions pour les machines résolues afin de consolider les apprentissages.', 'status' => 'todo', 'tags' => ['révision']],
        ],
        'Scripts Python Pentest' => [
            ['title' => 'Scanner de ports TCP avec socket et threading', 'description' => 'Script de scan de ports rapide utilisant le multi-threading Python pour paralléliser les connexions TCP.', 'status' => 'done', 'tags' => ['script', 'réseau']],
            ['title' => 'Fuzzer HTTP pour la découverte de répertoires', 'description' => 'Outil de directory busting utilisant requests et une wordlist pour découvrir les chemins cachés.', 'status' => 'done', 'tags' => ['script', 'web']],
            ['title' => 'Script de brute-force SSH avec Paramiko', 'description' => 'Outil d\'audit des mots de passe SSH avec gestion des timeouts et de la liste de credentials.', 'status' => 'in_progress', 'tags' => ['script', 'pentest', 'en-cours']],
            ['title' => 'Extracteur de métadonnées de fichiers (EXIF, PDF)', 'description' => 'Parser les métadonnées sensibles des images et PDFs avec les libs exifread et PyPDF2.', 'status' => 'todo', 'tags' => ['script', 'pentest']],
            ['title' => 'Générateur de rapport de pentest en HTML/PDF', 'description' => 'Template Jinja2 pour générer des rapports de tests d\'intrusion structurés depuis un fichier JSON de résultats.', 'status' => 'todo', 'tags' => ['script', 'feature']],
            ['title' => 'Corriger la gestion des exceptions dans le fuzzer', 'description' => 'Le fuzzer crash sur les timeouts réseau. Ajouter try/except et un système de retry.', 'status' => 'todo', 'tags' => ['bug', 'script']],
        ],
        'Révisions Examens ESGI' => [
            ['title' => 'Fiches de révision cryptographie (RSA, AES, hachage)', 'description' => 'Synthèse des algorithmes de chiffrement symétrique/asymétrique, fonctions de hachage et PKI.', 'status' => 'done', 'tags' => ['révision', 'urgent']],
            ['title' => 'Exercices réseaux TCP/IP (subnetting, protocoles)', 'description' => 'Pratiquer le découpage en sous-réseaux CIDR, comprendre les protocoles ARP, DNS, DHCP, HTTP.', 'status' => 'in_progress', 'tags' => ['révision', 'réseau', 'en-cours']],
            ['title' => 'Révision commandes Linux et administration système', 'description' => 'Revoir les permissions, gestion des processus, cron, systemd, gestion des utilisateurs et des logs.', 'status' => 'in_progress', 'tags' => ['révision', 'en-cours']],
            ['title' => 'Fiches SQL et sécurité des bases de données', 'description' => 'Réviser les injections SQL, les jointures complexes, les transactions et la gestion des droits utilisateurs.', 'status' => 'todo', 'tags' => ['révision', 'urgent']],
            ['title' => 'QCM d\'entraînement développement sécurisé', 'description' => 'S\'exercer sur les vulnérabilités applicatives : XSS, CSRF, IDOR, mauvaise gestion de session.', 'status' => 'todo', 'tags' => ['révision', 'web']],
        ],
    ];

    public function run(): void
    {
        $tags = Tag::all()->keyBy('name');

        Project::all()->each(function (Project $project) use ($tags) {
            $projectTasks = $this->tasksByProject[$project->name] ?? [];

            foreach ($projectTasks as $taskData) {
                $taskTags = $taskData['tags'];
                unset($taskData['tags']);

                $task = Task::create(array_merge($taskData, ['project_id' => $project->id]));

                $tagIds = collect($taskTags)
                    ->map(fn($name) => $tags->get($name)?->id)
                    ->filter()
                    ->values()
                    ->toArray();

                $task->tags()->attach($tagIds);
            }
        });
    }
}
