<?php
class Order {
    public string $customer; public string $email; public string $phone; public string $address;
    public string $id; public string $created; public array $items;
    public function __construct(string $customer='', string $email='', string $phone='', string $address='', string $id='', string $created='', array $items=[]) {
        $this->customer=$customer; $this->email=$email; $this->phone=$phone; $this->address=$address;
        $this->id=$id; $this->created=$created; $this->items=$items;
    }
}
