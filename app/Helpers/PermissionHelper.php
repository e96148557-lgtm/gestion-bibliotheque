<?php

namespace App\Helpers;

class PermissionHelper
{
    /**
     * Vérifier si l'utilisateur peut accéder à une fonctionnalité
     */
    public static function can($permission): bool
    {
        if (!auth()->check()) {
            return false;
        }

        $user = auth()->user();
        $permissions = self::getPermissionsByRole($user->role);

        return $permissions[$permission] ?? false;
    }

    /**
     * Obtenir toutes les permissions pour un rôle
     */
    public static function getPermissionsByRole($role): array
    {
        $permissions = [
            'gestionnaire_principal' => [
                'manage_agents' => true,
                'manage_libraries' => true,
                'manage_books' => true,
                'manage_categories' => true,
                'manage_stock' => true,
                'manage_subscribers' => true,
                'manage_loans' => true,
                'view_reports' => true,
                'manage_salles' => true,
                'manage_etageres' => true,
                'manage_tiroirs' => true,
            ],
            'charge_enregistrement' => [
                'manage_agents' => false,
                'manage_libraries' => false,
                'manage_books' => true,
                'manage_categories' => true,
                'manage_stock' => true,
                'manage_subscribers' => false,
                'manage_loans' => false,
                'view_reports' => true,
                'manage_salles' => true,
                'manage_etageres' => true,
                'manage_tiroirs' => true,
            ],
            'charge_emprunts' => [
                'manage_agents' => false,
                'manage_libraries' => false,
                'manage_books' => false,
                'manage_categories' => false,
                'manage_stock' => false,
                'manage_subscribers' => true,
                'manage_loans' => true,
                'view_reports' => true,
                'manage_salles' => false,
                'manage_etageres' => false,
                'manage_tiroirs' => false,
            ],
            'agent' => [
                'manage_agents' => false,
                'manage_libraries' => false,
                'manage_books' => false,
                'manage_categories' => false,
                'manage_stock' => false,
                'manage_subscribers' => false,
                'manage_loans' => false,
                'view_reports' => false,
                'manage_salles' => false,
                'manage_etageres' => false,
                'manage_tiroirs' => false,
            ],
        ];

        return $permissions[$role] ?? [];
    }

    /**
     * Obtenir le nom affiché d'un rôle
     */
    public static function getRoleLabel($role): string
    {
        $labels = [
            'gestionnaire_principal' => 'Gestionnaire Principal',
            'charge_enregistrement' => 'Chargé de l\'enregistrement',
            'charge_emprunts' => 'Chargé des emprunts et retours',
            'agent' => 'Agent',
        ];

        return $labels[$role] ?? ucfirst($role);
    }

    /**
     * Obtenir la couleur d'un rôle
     */
    public static function getRoleColor($role): string
    {
        $colors = [
            'gestionnaire_principal' => 'bg-purple-100 text-purple-800',
            'charge_enregistrement' => 'bg-blue-100 text-blue-800',
            'charge_emprunts' => 'bg-green-100 text-green-800',
            'agent' => 'bg-gray-100 text-gray-800',
        ];

        return $colors[$role] ?? 'bg-gray-100 text-gray-800';
    }
}
