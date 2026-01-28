<?php

use Illuminate\Support\Facades\Route;
use App\Models\User;
use App\Models\Order;
use App\Models\Product;
use App\Models\Basket;


Route::get('/', function () {
    return view('index');
});

//Route::view(uri: "/", view: "index");

//Route::view(uri: "/second", view: "second");

Route::view(uri: "/register", view: "register");

Route::view(uri: "/profile", view: "profile");

Route::view(uri: "/about", view: "about");

Route::get(uri: "/orders",action: function () : string {    

    $orders = Order::all();
    dump($orders);

    return '';
});

Route::get(uri: '/orders/create', action: function () : string {
    
    $order = new Order();

    $order->user_id = 1;
    $order->total_amount = 100.20;
    $order->delivery_address = 'Тестовый';
    $order->comment_order = 'Тестовый заказ';
    $order->save();
   

    return 'done';

});

Route::get(uri: '/orders/edit/{order}', action: function (Order $order) : string {

    $order->delete();
    return 'delete';

});


Route::get(uri: '/product/factory', action: function () : string {

$product = Product::factory()->make();
dd($product,$product['name']);
return '';
});


Route::get(uri: '/orders/get', action: function () : string {

$orders = User::find(1)->orders;

    foreach ($orders as $order) {
    // ...
        dump($order);
    }

    return 'get order';

});

