<?php
class Basket {
    private static array $basket=[];
    public static function init(): void { self::$basket = isset($_COOKIE['eshop']) ? self::read() : self::create(); if (empty(self::$basket['order-id'])) self::$basket=self::create(); }
    public static function create(): array { return ['order-id'=>bin2hex(random_bytes(8))]; }
    public static function read(): array { $data=json_decode($_COOKIE['eshop'] ?? '', true); return is_array($data) ? $data : self::create(); }
    public static function add(int $id): void { if ($id>0) self::$basket[$id]=(int)(self::$basket[$id] ?? 0)+1; self::save(); }
    public static function remove(int $id): void { unset(self::$basket[$id]); self::save(); }
    public static function save(): void { setcookie('eshop', json_encode(self::$basket, JSON_UNESCAPED_UNICODE), ['expires'=>time()+60*60*24*30,'path'=>'/','samesite'=>'Lax']); $_COOKIE['eshop']=json_encode(self::$basket); }
    public static function get(): array { return self::$basket; }
    public static function clear(): void { self::$basket=self::create(); self::save(); }
    public static function count(): int { return array_sum(array_filter(self::$basket,'is_int')); }
}
