<?php

declare(strict_types=1);

// Petites fonctions de contrôle d'accès, appelées en tête des actions du tableau de bord

function estConnecte(): bool
{
    return isset($_SESSION['user_id']);
}

function estEmploye(): bool
{
    // Un admin est aussi un employé : seul le simple usager (citizen) est exclu
    return estConnecte() && $_SESSION['role'] !== 'citizen';
}

function estAdmin(): bool
{
    return estConnecte() && $_SESSION['role'] === 'admin';
}

function exigerConnexion(): void
{
    if (!estConnecte()) {
        $_SESSION['flash'] = 'Connectez-vous pour accéder à cette page.';
        header('Location: index.php?url=connexion');
        exit;
    }
}

function exigerEmploye(): void
{
    exigerConnexion();

    if (!estEmploye()) {
        $_SESSION['flash'] = 'Le tableau de bord est réservé aux employés.';
        header('Location: index.php?url=velos');
        exit;
    }
}

function exigerAdmin(): void
{
    exigerEmploye();

    if (!estAdmin()) {
        $_SESSION['flash'] = 'Action réservée à l\'administrateur.';
        header('Location: index.php?url=admin');
        exit;
    }
}
