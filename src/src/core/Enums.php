<?php
namespace App\Core;

/**
 * Constantes centralisées pour l'espace Éleveur.
 *
 * IMPORTANT — À VÉRIFIER AVANT MISE EN PRODUCTION :
 * Les types PostgreSQL "ProjectStatus", "AlertType", "AlertLevel" et
 * "LivestockCategory" existent déjà dans la base (vus dans les \d des tables)
 * mais leurs valeurs exactes ne figurent pas dans le contexte fourni.
 * Les valeurs ci-dessous sont des hypothèses raisonnables basées sur le
 * sitemap (ex: "Passage statut Brouillon → Actif", "niveaux Info / Warning /
 * Critical"). Si vos types enum PostgreSQL utilisent d'autres libellés,
 * il suffit de corriger les valeurs ICI — tout le code de l'espace Éleveur
 * s'appuie uniquement sur ces constantes (aucune chaîne en dur ailleurs).
 *
 * Pour vérifier les vraies valeurs côté PostgreSQL :
 *   SELECT enumlabel FROM pg_enum
 *   JOIN pg_type ON pg_type.oid = pg_enum.enumtypid
 *   WHERE pg_type.typname = 'ProjectStatus';
 */
class Enums
{
    // ── ProjectStatus ────────────────────────────────────────────
    public const STATUS_NOT_STARTED = 'notStarted';
    public const STATUS_IN_PROGRESS = 'inProgress';
    public const STATUS_FINISHED = 'finished';
    public const STATUS_SUSPENDED = 'suspended';

    public const STATUS_LABELS = [
        self::STATUS_NOT_STARTED => 'Brouillon',
        self::STATUS_IN_PROGRESS => 'En cours',
        self::STATUS_FINISHED => 'Terminé',
        self::STATUS_SUSPENDED => 'Suspendu',
    ];

    // ── AlertLevel ───────────────────────────────────────────────
    public const LEVEL_INFO     = 'info';
    public const LEVEL_WARNING  = 'warning';
    public const LEVEL_CRITICAL = 'critical';

    public const LEVEL_LABELS = [
        self::LEVEL_INFO     => 'Info',
        self::LEVEL_WARNING  => 'Attention',
        self::LEVEL_CRITICAL => 'Critique',
    ];

    // ── AlertType ────────────────────────────────────────────────
    public const ALERT_MORTALITY = 'high_mortality';
    public const ALERT_BUDGET    = 'budget_exceeded';
    public const ALERT_FOOD      = 'food_consumption';
    public const WEIGHT = 'insufficient_weight';
    public const DELAYED_SALES = 'delayed_sales';
    public const CYCLE_END_NEAR = 'cycle_end_near';

    public const ALERT_TYPE_LABELS = [
        self::ALERT_MORTALITY => 'Mortalité élevée',
        self::ALERT_BUDGET    => 'Budget dépassé',
        self::ALERT_FOOD      => 'Consommation d\'aliments',
        self::WEIGHT          => 'Poids insuffisant',
        self::DELAYED_SALES   => 'Ventes retardées',
        self::CYCLE_END_NEAR  => 'Fin de cycle proche',
    ];

    // ── LivestockCategory (aviculture, bovin, porcin, caprin...) ──
    public const CATEGORY_LABELS = [
        'poultry' => 'Volaille',
        'cattle'  => 'Bovin',
        'pigs'     => 'Porcin',
        'goats'    => 'Caprin',
        'rabbits'   => 'Lapin',
        'aquaculture' => 'Aquaculture',
    ];

    /**
     * PARAMÈTRES DE SIMULATION (UC-04)
     * Le schéma ne fournit pas de prix de marché ni de coût d'acquisition
     * par animal (P-29 "Gestion des données marché" gère normalement ces
     * prix de référence côté admin — hors périmètre demandé ici).
     * Ces constantes sont donc des valeurs par défaut modifiables,
     * en attendant que le module Admin (P-29) alimente une vraie table
     * de prix de référence.
     */
    public const DEFAULT_FOOD_PRICE_PER_KG      = 800;   // Ar / kg d'aliment
    public const DEFAULT_ACQUISITION_COST       = 5000;  // Ar / animal (achat/poussin/jeune animal)
    public const DEFAULT_SALE_PRICE_PER_KG      = 12000; // Ar / kg vif à la vente
}
