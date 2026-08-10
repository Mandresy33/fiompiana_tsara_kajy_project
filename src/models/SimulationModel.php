<?php
namespace App\Models;

use App\Core\Model;

class SimulationModel extends Model
{
    /**
     * UC-04 — Calcule une simulation à partir du budget initial de l'éleveur
     * et des caractéristiques du type d'élevage choisi.
     *
     * Hypothèses de calcul :
     *  - quantité d'aliment totale par animal = ratio_food_cost (indice de
     *    consommation) x target_sales_weight
     *  - coût total par animal = coût aliment + coût d'acquisition
     *  - nombre d'animaux optimal = budget initial / coût total par animal
     *  - survivants estimés = nombre d'animaux x (1 - taux de mortalité std)
     *  - revenu estimé = survivants x poids cible x prix de vente au kg
     *  - date de vente optimale = durée du cycle (en jours depuis le début)
     *
     * Les prix (aliment/kg, acquisition/animal, vente/kg) ne sont plus des
     * constantes codées en dur : ils sont lus dans la table
     * market_reference_prices (par type d'élevage, avec repli sur une valeur
     * globale), gérable depuis le dashboard Admin — voir MarketReferencePriceModel.
     */
    public function simulate(float $initialBudget, array $livestockType): array
    {
        $dayCycleDuration = (int)($livestockType['day_cycle_duration'] ?? 60);
        $ratioFoodCost    = (float)($livestockType['ratio_food_cost'] ?? 0);
        $targetWeight     = (float)($livestockType['target_sales_weight'] ?? 0);
        $mortalityPct     = (float)($livestockType['std_mortality_rate_pct'] ?? 0);

        $prices = (new MarketReferencePriceModel())->getForLivestockType(
            isset($livestockType['id']) ? (int)$livestockType['id'] : null
        );
        $foodPricePerKg  = (float)$prices['food_price_per_kg'];
        $acquisitionCost = (float)$prices['acquisition_cost'];
        $salePricePerKg  = (float)$prices['sale_price_per_kg'];

        $foodQtyPerAnimal  = $ratioFoodCost * $targetWeight;
        $foodCostPerAnimal = $foodQtyPerAnimal * $foodPricePerKg;
        $totalCostPerAnimal = $foodCostPerAnimal + $acquisitionCost;

        $numAnimalsOptimal = $totalCostPerAnimal > 0
            ? (int)floor($initialBudget / $totalCostPerAnimal)
            : 0;

        $expectedSurvivors = $numAnimalsOptimal * (1 - ($mortalityPct / 100));

        $estimatedTotalCost = $numAnimalsOptimal * $totalCostPerAnimal;
        $dailyCost          = $dayCycleDuration > 0 ? $estimatedTotalCost / $dayCycleDuration : 0;
        $estimatedIncome    = $expectedSurvivors * $targetWeight * $salePricePerKg;
        $estimatedProfit    = $estimatedIncome - $estimatedTotalCost;

        return [
            'num_animals_optimal' => $numAnimalsOptimal,
            'expected_survivors'  => round($expectedSurvivors, 1),
            'estimated_total_cost'=> round($estimatedTotalCost, 2),
            'daily_cost'          => round($dailyCost, 2),
            'estimated_income'    => round($estimatedIncome, 2),
            'estimated_profit'    => round($estimatedProfit, 2),
            'optimal_sale_date'   => $dayCycleDuration,
            'estimated_weight'    => (int)round($targetWeight),
            'is_feasible'         => $numAnimalsOptimal > 0 && $estimatedProfit > 0,
        ];
    }

    /** Enregistre le résultat de la simulation */
    public function create(int $userId, string $wording, array $result): int
    {
        $stmt = $this->db->getPdo()->prepare('
            INSERT INTO simulations
                (wording, "estimatedTotalCost", "dailyCost", "estimatedIncome",
                 "estimatedProfit", "optimalSaleDate", "estimatedWeight", "simulationDate", user_id)
            VALUES
                (:wording, :total_cost, :daily_cost, :income,
                 :profit, :sale_date, :weight, CURRENT_DATE, :user_id)
            RETURNING id
        ');
        $stmt->execute([
            'wording'    => $wording,
            'total_cost' => $result['estimated_total_cost'],
            'daily_cost' => $result['daily_cost'],
            'income'     => $result['estimated_income'],
            'profit'     => $result['estimated_profit'],
            'sale_date'  => $result['optimal_sale_date'],
            'weight'     => $result['estimated_weight'],
            'user_id'    => $userId,
        ]);
        return (int)$stmt->fetchColumn();
    }

    public function getById(int $id): array|false
    {
        $stmt = $this->db->getPdo()->prepare(
            'SELECT * FROM simulations WHERE id = :id'
        );
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
}
