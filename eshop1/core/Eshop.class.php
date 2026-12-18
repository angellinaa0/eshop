<?php
class Eshop {
    private static ?PDO $db=null;
    public static function init(array $config): void {
        self::$db=new PDO('mysql:host='.$config['HOST'].';dbname='.$config['NAME'].';charset=utf8mb4',$config['USER'],$config['PASS'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
    }
    private static function db(): PDO { if (!self::$db) throw new RuntimeException('База данных не инициализирована'); return self::$db; }
    private static function call(string $sql, array $params=[]): array { $st=self::db()->prepare($sql); $st->execute($params); $rows=$st->fetchAll(); $st->closeCursor(); return $rows; }
    public static function addItemToCatalog(Book $book): bool { self::call('CALL spAddItemToCatalog(?,?,?,?)',[$book->title,$book->author,$book->price,$book->pubyear]); return true; }
    public static function getItemsFromCatalog(): IteratorIterator { return new IteratorIterator(new ArrayIterator(array_map(fn($r)=>new Book($r['title'],$r['author'],(float)$r['price'],(int)$r['pubyear'],(int)$r['id']),self::call('CALL spGetCatalog()')))); }
    public static function addItemToBasket(int $id): void { Basket::add($id); }
    public static function removeItemFromBasket(int $id): void { Basket::remove($id); }
    public static function getItemsFromBasket(): array { $b=Basket::get(); $ids=[]; foreach($b as $k=>$v) if ($k!=='order-id' && (int)$v>0) $ids[(int)$k]=(int)$v; if (!$ids) return []; $rows=self::call('CALL spGetItemsForBasket(?)',[json_encode($ids)]); return $rows; }
    public static function saveOrder(Order $order): bool {
        $db=self::db(); $db->beginTransaction();
        try { self::call('CALL spSaveOrder(?,?,?,?,?)',[$order->id,$order->customer,$order->email,$order->phone,$order->address]);
            foreach($order->items as $itemId=>$qty) self::call('CALL spSaveOrderedItems(?,?,?)',[$order->id,(int)$itemId,(int)$qty]);
            $db->commit(); Basket::clear(); return true;
        } catch(Throwable $e) { $db->rollBack(); throw $e; }
    }
    public static function getOrders(): IteratorIterator { return new IteratorIterator(new ArrayIterator(self::call('CALL spGetOrders()'))); }
    public static function getOrderedItems(string $orderId): array { return self::call('CALL spGetOrderedItems(?)',[$orderId]); }
    public static function createHash(string $password): string { return password_hash($password,PASSWORD_DEFAULT); }
    public static function userAdd(User $user): bool { self::call('CALL spSaveAdmin(?,?,?)',[$user->login,self::createHash($user->password),$user->email]); return true; }
    public static function userCheck(User $user): bool { return self::userGet($user)!==null; }
    public static function userGet(User $user): ?User { $r=self::call('CALL spGetAdmin(?)',[$user->login]); if (!$r) return null; return new User($r[0]['login'],$r[0]['password'],$r[0]['email'],(int)$r[0]['id'],$r[0]['created']); }
    public static function isAdmin(): bool { return !empty($_SESSION['admin']); }
    public static function logIn(User $user): bool { $found=self::userGet($user); if (!$found || !password_verify($user->password,$found->password)) return false; session_regenerate_id(true); $_SESSION['admin']=$found->login; return true; }
    public static function logOut(): void { unset($_SESSION['admin']); session_regenerate_id(true); }
}
