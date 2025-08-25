<?php

$route['default_controller'] = 'auth/login';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// ---------- AUTH ROUTES ----------
$route['login'] = 'auth/login';
$route['auth/login'] = 'auth/login';
$route['auth/process'] = 'auth/process';
$route['auth/logout'] = 'auth/logout';


// ---------- DASHBOARD / SECTIONS ----------
$route['dashboard'] = 'dashboard/index';

// ---------- USERS ----------
$route['users'] = 'users/index';
$route['users/add'] = 'users/add';
$route['users/edit/(:num)'] = 'users/edit/$1';
$route['users/delete/(:num)'] = 'users/delete/$1';

// ---------- PRODUCTS ----------
$route['products'] = 'products/index';
$route['products/add'] = 'products/add';
$route['products/edit/(:num)'] = 'products/edit/$1';
$route['products/delete/(:num)'] = 'products/delete/$1';

// ---------- PURCHASE ORDERS ----------
$route['purchase_orders'] = 'purchaseorders/index';
$route['purchase_orders/add'] = 'purchaseorders/add';
$route['purchase_orders/get_summary_ajax/(:num)'] = 'purchaseorders/get_summary_ajax/$1';

// ---------- STRIPE PAYMENT ----------
$route['stripe/checkout/(:num)'] = 'StripeController/checkout/$1';
$route['stripe/create_payment_intent'] = 'StripeController/create_payment_intent';
$route['stripe/payment_success'] = 'StripeController/payment_success';
$route['stripe/payment_failed'] = 'StripeController/payment_failed';
$route['stripe/view_receipt/(:num)'] = 'StripeController/view_receipt/$1';
$route['stripe/webhook'] = 'StripeController/webhook';
$route['stripe/get_all_receipt'] = 'StripeController/get_all_receipts';


// ---------- INVOICES ----------
$route['payment_receipts'] = 'PaymentReceipts/index';

// ---------- APIs ----------
$route['api/get_receipt'] = 'ApiController/get_receipt';
$route['api/get_invoice'] = 'ApiController/get_invoice';