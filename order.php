<?php
require __DIR__.'/config/config.php';require __DIR__.'/includes/functions.php';require_login();verify_csrf();
if($_SERVER['REQUEST_METHOD']!=='POST')redirect('restaurant.php');
$item=(int)($_POST['menu_item_id']??0);$qty=(int)($_POST['quantity']??1);
if($qty<1||$qty>20){flash('error','Quantity must be between 1 and 20.');redirect('restaurant.php');}
$st=$pdo->prepare('SELECT * FROM menu_items WHERE id=? AND is_available=1');$st->execute([$item]);$menu=$st->fetch();
if(!$menu){flash('error','That menu item is not currently available.');redirect('restaurant.php');}
$total=(float)$menu['price']*$qty;$pdo->beginTransaction();
try{$code='FO-' . strtoupper(bin2hex(random_bytes(4)));$st=$pdo->prepare("INSERT INTO restaurant_orders(order_code,user_id,order_type,total_amount) VALUES(?,?,'takeaway',?)");$st->execute([$code,current_user()['id'],$total]);$oid=(int)$pdo->lastInsertId();$st=$pdo->prepare('INSERT INTO restaurant_order_items(order_id,menu_item_id,item_name,unit_price,quantity,line_total) VALUES(?,?,?,?,?,?)');$st->execute([$oid,$menu['id'],$menu['name'],$menu['price'],$qty,$total]);$pdo->commit();flash('success','Order placed: '.$code.'.');redirect('my-orders.php');}catch(Throwable $e){$pdo->rollBack();throw $e;}
