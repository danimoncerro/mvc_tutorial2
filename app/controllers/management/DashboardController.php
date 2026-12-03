<?php

//require_once APP_ROOT . '/app/models/Product.php';
//require_once APP_ROOT . '/app/models/Category.php';
require_once APP_ROOT . '/app/models/Order.php';


class DashboardController
{

    public function __construct()
    {
        // Verifică dacă utilizatorul este autentificat
        if (!isset($_SESSION['user'])) {
            header("Location: " . BASE_URL . "auth/login");
            exit;
        }

        if ($_SESSION['user']['role'] !== 'admin') {
            header("Location: " . BASE_URL);
            exit;
        }
    }

    public function index()
    {
        
        $orderModel = new Order();
        
        $orders = [
            10, 
            35, 
            6, 
            $orderModel->totalOrdersChart('2026-10-01', '2026-10-31'),  
            $orderModel->totalOrdersChart('2026-11-01', '2026-11-30'), 
            $orderModel->totalOrdersChart('2026-12-01', '2026-12-31'), 

        ];

        $chartData = [
            'labels' => [
                'Iulie',
                'August',
                'Septembrie',
                'Octombrie',
                'Noiembrie',
                'Decembrie'
            ],
            'values' => $orders,  
        ];




        require_once APP_ROOT . '/app/views/admin/dashboard/index.php';
    }
}