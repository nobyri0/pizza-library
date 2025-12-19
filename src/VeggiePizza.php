<?php
namespace PizzaLibrary;

class VeggiePizza extends Pizza
{
    public function __construct()
    {
        parent::__construct(
            "Вегетарианская пицца",
            "Белый соус",
            ["Помидоры", "Перец", "Грибы", "Оливки", "Лук"]
        );
    }
}