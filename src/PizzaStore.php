<?php
namespace PizzaLibrary;

abstract class PizzaStore
{
    public function orderPizza(string $type): Pizza
    {
        $pizza = $this->createPizza($type);
        
        echo "=== Заказ пиццы: {$pizza->getName()} ===\n";
        $pizza->prepare();
        $pizza->cut();
        echo "=== Пицца готова! ===\n\n";
        
        return $pizza;
    }

    abstract protected function createPizza(string $type): Pizza;
}