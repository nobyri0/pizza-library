<?php
namespace PizzaLibrary;

class CheesePizza extends Pizza
{
    public function __construct()
    {
        parent::__construct(
            "Сырная пицца",
            "Томатный соус",
            ["Моцарелла", "Пармезан", "Чеддер", "Горгонзола"]
        );
    }
}