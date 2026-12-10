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

        for ($i = 0; $i < 6; $i++) {
            $month = strtotime("-$i months", $today);

            $firstDay = date("Y-m-01", $month);
            $lastDay = date("Y-m-t", $month );

            $orders[] = $orderModel->totalOrdersChart($firstDay, $lastDay);
            
            //echo "$firstDay - $lastDay  <br>";

        } 
        
        $orders = array_reverse($orders);
        //var_dump($orders);
       // exit;
       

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