<?php

define('BASE_URL', 'http://localhost:8080/');

$router = new Router();

$router->get('', 'HomeController@index');
$router->get('products', 'management/ProductController@index');
$router->get('products/show', 'management/ProductController@show');
$router->get('products/create', 'management/ProductController@create');
$router->post('products/store', 'management/ProductController@store');
$router->get('products/edit', 'management/ProductController@edit');  
$router->post('products/delete', 'management/ProductController@delete');
$router->post('products/update', 'management/ProductController@update'); // Salvare modificări
$router->get('users', 'management/UserController@index');
$router->get('users/create', 'management/UserController@create');
$router->post('users/store', 'management/UserController@store');
$router->get('users/edit', 'management/UserController@edit');
$router->post('users/update', 'management/UserController@update'); 
$router->post('users/delete', 'management/UserController@delete');
$router->get('categories', 'management/CategoryController@index');
$router->get('categories/create', 'management/CategoryController@create');
$router->post('categories/store', 'management/CategoryController@store');
$router->get('categories/edit', 'management/CategoryController@edit');
$router->post('categories/update', 'management/CategoryController@update'); 
$router->post('categories/delete', 'management/CategoryController@delete');
$router->get('orders', 'OrderController@index');
$router->get('orders/create', 'OrderController@create');
$router->post('orders/store', 'OrderController@store');
$router->get('orders/edit', 'OrderController@edit');
$router->post('orders/update', 'OrderController@update'); 
$router->post('orders/delete', 'OrderController@delete');
$router->get('auth/login', 'AuthController@login');
$router->post('auth/authenticate', 'AuthController@authenticate');
$router->get('auth/logout', 'AuthController@logout');
$router->get('thankyou', 'HomeController@thankyou');
$router->get('dashboard', 'management/DashboardController@index');


// Demo educational page + endpoints for learning API basics
$router->get('demo-api', 'DemoApiController@index');
$router->get('api/demo/message', 'ApiDemoController@message');
$router->post('api/demo/echo', 'ApiDemoController@echo');

$router->get('mail/test', 'MailController@index');
$router->post('mail/send', 'MailController@send');
$router->get('vuecategories', 'CategoryController@vueindex');
$router->post('api/orderitems/delete', 'OrderController@deleteOrderItem');
$router->post('api/orderitems/update', 'ApiOrdercontroller@updateOrderItem');
$router->get('api/order/dashboard', 'ApiOrdercontroller@dashboard');
$router->get('api/order/dashboard/top_products', 'ApiOrdercontroller@topProducts');

$router->get('api/orders/updatetotal', 'OrderController@updateTotal');
$router->post('api/orders/delete', 'ApiOrderController@deleteOrder');
$router->get('/produse', 'management/ProduseController@index');
$router->get('categorii', 'management/CategoriiController@index');
$router->get('utilizatori', 'management/UtilizatoriController@index');

$router->get('cart', 'CartController@viewCart');
$router->get('cart/add', 'CartController@addToCart');
$router->get('cart/remove', 'CartController@removeFromCart');
$router->get('shipping', 'ShippingController@index');
$router->post('api/shipping/store', 'ApiShippingController@store'); 
$router->get('api/shipping', 'ApiShippingController@index');
$router->post('api/shipping/delete',  'ApiShippingController@delete');

$router->get('billing', 'billingController@index');
$router->post('api/billing/store', 'ApiBillingController@store'); 
$router->get('api/billing', 'ApiBillingController@index');
$router->post('api/billing/delete',  'ApiBillingController@delete');


$router->get('api/categories', 'ApiCategoryController@index');
$router->post('api/categories/store', 'management/ApiCategoryController@store');
$router->post('api/categories/edit', 'management/ApiCategoryController@edit');
$router->post('api/categories/delete', 'management/ApiCategoryController@delete');
$router->get('api/categories/search', 'management/ApiCategoryController@search');
$router->get('api/categories/search', 'management/ApiCategoryController@search');
$router->get('api/users', 'management/ApiUserController@index');
$router->post('api/users/store', 'management/ApiUserController@store');
$router->post('api/users/delete', 'management/ApiUserController@delete');
$router->post('api/users/edit', 'management/ApiUserController@edit');
$router->post('api/users/edit-parola', 'management/ApiUserController@editParola');
$router->get('api/users/search', 'management/ApiUserController@search');
$router->get('api/products', 'ApiProductController@index'); //link-ul pentru listare produs
$router->post('api/products/store', 'management/ApiProductController@store'); //link-ul pentru creare produs
$router->post('api/products/delete', 'management/ApiProductController@delete');
$router->post('api/products/edit', 'management/ApiProductController@edit');
$router->post('api/products/update-price', 'management/ApiProductController@updatePrice');
$router->get('api/cart', 'ApiCartController@viewCart');
$router->post('api/cart/remove', 'ApiCartController@removeFromCart');
$router->post('api/cart/update-qty', 'ApiCartController@updateQuantity'); // ← nou
$router->post('api/order/create', 'ApiOrderController@createOrder');
$router->get('api/cart', 'ApiCartController@viewCart');
$router->get('api/orders', 'ApiOrderController@index');
$router->get('api/total_order', 'ApiOrderController@sortByTotalOrders');
$router->post('api/orders/update-status', 'ApiOrderController@updateStatus');
$router->get('api/orderdetail', 'ApiOrderController@orderDetail');
$router->get('api/orderdetail8', 'ApiOrderController@orderDetail8');
$router->get('api/orderdetail9', 'ApiOrderController@orderDetail9');
$router->get('api/order-items', 'ApiOrderController@getOrderItems');
$router->get('schimbaparola', 'UserController@schimbaParola');
$router->get('resetareparola', 'ResetPasswordController@index');
$router->post('resetareparola', 'ResetPasswordController@resetpass');
$router->get('api/v2/products', 'ApiV2ProductController@index');
$router->get('api/v2/categories', 'ApiV2CategoryController@index');
$router->get('api/v2/users', 'ApiV2UsersController@index');
$router->get('api/v2/users/roles', 'ApiV2UsersController@roles');
$router->get('api/v2/orders', 'ApiV2OrdersController@index');
$router->get('api/v2/shipping_address', 'ApiV2ShippingAddressController@index');
$router->get('api/v2/billing_address', 'ApiV2BillingAddressController@index');
$router->get('api/v2/shipping_address/cities', 'ApiV2ShippingAddressController@cities');
$router->get('api/v2/billing_address/cities', 'ApiV2BillingAddressController@cities');
$router->get('v2/products', 'V2ProductController@index');
$router->get('v2/categories', 'V2CategoriesController@index');
$router->get('v2/users', 'V2UsersController@index');
$router->get('v2/orders', 'V2OrdersController@index');
$router->get('v2/shipping_address', 'V2ShippingController@index');
$router->get('v2/billing_address', 'v2BillingController@index');
$router->get('v3/categories', 'V3CategoriesController@index');
$router->get('export/categories', 'ExportController@categories');
$router->get('export/users', 'ExportController@users');
$router->get('export/products', 'ExportController@products');
$router->get('export/orders', 'ExportController@orders');
$router->get('import/categories', 'ImportController@categories');
$router->post('import/categories', 'ImportController@importCategories');
$router->get('import/products', 'ImportController@products');
$router->post('import/products', 'ImportController@importProducts');




$router->get('test1', 'Test1Controller@index'); 
$router->get('test2', 'Test2Controller@index');

$router->get('/pdf/test', 'PdfController@test');
$router->get('orders/download-invoice', 'DownloadInvoiceController@index');


return $router;
