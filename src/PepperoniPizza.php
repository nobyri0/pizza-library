<?php
namespace PizzaLibrary;

class PepperoniPizza extends Pizza
{
    public function __construct()
    {
        parent::__construct(
            "Пепперони",
            "Томатный соус",
            ["Моцарелла", "Пепперони", "Перец"]
        );
    }
}
