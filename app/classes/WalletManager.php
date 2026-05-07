<?php
namespace App\Classes;

class WalletManager {
    private float $currentBalance;
    private float $amountToChange;

    public function __construct(float $balance) {
        $this->currentBalance = $balance;
    }

    // Setter con validación (Lógica de negocio)
    public function setAmountToChange(float $amount) {
        if ($amount < 0 && abs($amount) > $this->currentBalance) {
            throw new \Exception("Fondos insuficientes en la Wallet UNAB");
        }
        $this->amountToChange = $amount;
    }

    // Método para procesar
    public function getNewBalance(): float {
        return $this->currentBalance + $this->amountToChange;
    }
}