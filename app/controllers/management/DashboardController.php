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

        $today = time();


        $orders = [];

        $labels = [];

        for ($i = 0; $i < 6; $i++) {
            $month = strtotime("-$i months", $today);

            $firstDay = date("Y-m-01", $month);
            $lastDay = date("Y-m-t", $month );

            $orders[] = $orderModel->totalOrdersChart($firstDay, $lastDay);
            
            $labels[] = date("F", $month);

        } 
        
        $orders = array_reverse($orders);
        $labels = array_reverse($labels);
        //var_dump($orders);
       // exit;
       

        $chartData = [
            'labels' => $labels,
            'values' => $orders,  
        ];




        require_once APP_ROOT . '/app/views/admin/dashboard/index.php';
    }
}