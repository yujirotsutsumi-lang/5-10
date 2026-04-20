<?php
class Meal {
    public $name;
    public $price;

    public function __construct($name, $price){
        $this->name = $name;
        $this->price = $price;
    }
    public function getName(): string {
        return $this->name;
    }
    public function getPrice(): int {
        return $this->price;
    }
}

class Order {
    public $meals = []; 

    public function addMeal(Meal $meal): void {
        $this->meals[] = $meal;
    }

    public function getTotalPrice() {
        $total = 0;
        foreach($this->meals as $meal){
            $total += $meal->getPrice(); 
        }
        return $total;
    }
}

class Customer {
    public $name;
    public Order $order;
    
    function __construct(string $name, Order $order){
        $this->name = $name;
        $this->order = $order;
    }
    
    function priceOrder(): int {
        return $this->order->getTotalPrice();
    }
}

$curry = new Meal("ハンバーグ", 800);
$apple_juce = new Meal("りんごジュース", 200);

$myOrder = new Order();
$myOrder->addMeal($curry);
$myOrder->addMeal($apple_juce);

$customer = new Customer("田中さん", $myOrder);

echo $customer->name . "様の合計金額は " . $customer->priceOrder() . "円です。\n";