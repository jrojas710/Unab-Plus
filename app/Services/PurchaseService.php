<?php
namespace App\Services;

class PurchaseService {
    private float $basePrice;
    private float $discountPercentage;
    private float $finalPrice;

    public function __construct(float $price, string $userType) {
        $this->basePrice = $price;
        $this->setDiscountByRole($userType);
        $this->calculate();
    }

    private function setDiscountByRole(string $type) {
        // Lógica: Estudiantes UNAB (active) pagan 50%, Egresados (alumni) 80%, Externos 100%
        $this->discountPercentage = match($type) {
            'active' => 0.50,
            'alumni' => 0.20,
            default => 0.0,
        };
    }

    private function calculate() {
        $this->finalPrice = $this->basePrice * (1 - $this->discountPercentage);
    }

    public function getFinalPrice(): float {
        return $this->finalPrice;
    }
}