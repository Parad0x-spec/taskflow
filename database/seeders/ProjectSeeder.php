<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            [
                'name'        => 'Projet Laravel ESGI',
                'description' => 'Application web de gestion de tâches type Trello développée en Laravel 12 dans le cadre du cours de développement web ESGI. Inclut authentification Breeze, CRUD complet, relations Eloquent et interface Tailwind CSS.',
            ],
            [
                'name'        => 'Lab Proxmox Cybersec',
                'description' => 'Infrastructure de laboratoire virtuel sur Proxmox VE pour pratiquer la cybersécurité. Environnement isolé avec machines vulnérables (Metasploitable, DVWA), firewall pfSense et monitoring avec Wazuh.',
            ],
            [
                'name'        => 'Préparation TryHackMe',
                'description' => 'Parcours d\'apprentissage et de pratique sur la plateforme TryHackMe. Objectif : atteindre le rang "Hacker" et valider les paths Web Fundamentals, Jr Penetration Tester et SOC Level 1.',
            ],
            [
                'name'        => 'Scripts Python Pentest',
                'description' => 'Collection de scripts Python pour l\'automatisation de tâches de pentesting : scanners de ports, fuzzer HTTP, brute-force SSH, extracteur de métadonnées et générateur de rapports.',
            ],
            [
                'name'        => 'Révisions Examens ESGI',
                'description' => 'Organisation des révisions pour les examens du semestre : cryptographie, réseaux TCP/IP, systèmes Linux, base de données et développement sécurisé. Fiches de synthèse et exercices pratiques.',
            ],
        ];

        foreach ($projects as $data) {
            Project::create(array_merge($data, ['user_id' => 1]));
        }
    }
}
