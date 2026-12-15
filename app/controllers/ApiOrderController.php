<?php
require_once APP_ROOT . '/config/database.php';
require_once APP_ROOT . '/app/models/OrderItem.php';
require_once APP_ROOT . '/app/models/Order.php';
require_once APP_ROOT . '/app/models/User.php';
require_once APP_ROOT . '/app/models/Product.php';

use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\PHPMailer;

class ApiOrderController
{
    public function createOrder()
    {


        try {
            // Verifică dacă există produse în coș
            $sessionCart = $_SESSION['cart'] ?? [];
            if (empty($sessionCart)) {
                echo json_encode(['error' => 'Coșul este gol.']);
                return;
            }

            $data = json_decode(file_get_contents('php://input'), true);

            $orderModel = new Order();
            $orderItemModel = new OrderItem();

            // Calculează totalul comenzii
            $total = 0;
            foreach ($sessionCart as $cartItem) {
                // Preia prețul produsului din baza de date
                $price = (float)($cartItem['price'] ?? 0);
                $total += $price * $cartItem['quantity'];
            }
            
            $total = round($total, 2);

            $shippingFee = 0;
            if ($total < 100){
                $shippingFee = 20;
            }

            $totalWithShipping = $total + $shippingFee;

            $userId = $_SESSION['user']['id' ] ?? null;
            // Creează comanda
            $orderId = $orderModel->create([
                'user_id' => $userId, // Poate fi null pentru utilizatori neautentificați
                'total_order'   => $totalWithShipping,
                'status'  => 'pending',
                'shipping_address' => $data['shippingAddress'],
                'billing_address' => $data['billingAddress'],
                'shipping_fee' => $shippingFee,

            ]);

            // Creează itemii comenzii

            $sessionCartMessage = '<table border="1"> 
                <tr><th>Denumire produs</th><th>cantitate</th></tr>
            ';
            $productModel = new Product;
            foreach ($sessionCart as $cartItem) {
                // Preia prețul produsului din baza de date
                $price = (float)($cartItem['price'] ?? 0);
                $price = round($price, 2);

                $orderItemModel->create([
                    'order_id'   => $orderId,
                    'product_id' => $cartItem['product_id'],
                    'qty'        => $cartItem['quantity'],
                    'price'      => $price,
                ]);

                $product = $productModel->find($cartItem['product_id']);
                $sessionCartMessage .= '<tr><td>' . $product['name'] . '</td><td>' . $cartItem['quantity'] . ' buc</td></tr> ';
            }
            $sessionCartMessage .= '</table>';

            
            // Golește coșul după creare comandă
            unset($_SESSION['cart']);
            $userModel = new User();
            $user = $userModel->find($userId);
            $this->trimiteEmailComandaNoua($orderId, $user['email'], $sessionCartMessage);

            echo json_encode(['success' => true, 'order_id' => $orderId]);


        } catch (Exception $e) {
            error_log("Order API Error: " . $e->getMessage());
            echo json_encode(['error' => 'Eroare: ' . $e->getMessage()]);
        }
    }

    protected function trimiteEmailComandaNoua($orderId, $email, $sessionCartMessage = '')
    {
        $to = $email;
        $subject = 'Comanda' . $orderId . ' a fost plasata cu succes';

        $message = '<h1> Salut! </h1> <h3> Comanda ta cu numarul ' . $orderId . ' a fost plasata cu succes!</h3>';
        $message .= $sessionCartMessage;

        $mailHost = getenv('MAIL_HOST') ?: 'smtp.gmail.com';
        $mailPort = (int) (getenv('MAIL_PORT') ?: 587);
        $mailUsername = getenv('MAIL_USERNAME') ?: '';
        $mailPassword = getenv('MAIL_PASSWORD') ?: '';
        $mailEncryption = getenv('MAIL_ENCRYPTION') ?: PHPMailer::ENCRYPTION_STARTTLS;
        $mailFromAddress = getenv('MAIL_FROM_ADDRESS') ?: $mailUsername;
        $mailFromName = getenv('MAIL_FROM_NAME') ?: 'MVC Tutorial';

        $mailer = new PHPMailer(true);

        try {
            $mailer->CharSet = 'UTF-8';
            $mailer->isHTML(true);
            $mailer->isSMTP();
            $mailer->Host = $mailHost;
            $mailer->SMTPAuth = true;
            $mailer->Username = $mailUsername;
            $mailer->Password = $mailPassword;
            $mailer->SMTPSecure = $mailEncryption;
            $mailer->Port = $mailPort;

            $mailer->setFrom($mailFromAddress, $mailFromName);
            $mailer->addAddress($to);
            $mailer->Subject = $subject;
            $mailer->Body = $message;
            //$mailer->isHTML(false);

            $mailer->send();
        } catch (Exception $e) {
            error_log('Eroare la trimitere email plasare comanda: ' . $mailer->ErrorInfo);
        }

    }

    public function index()
    {
        header('Content-Type: application/json');
        
        $user_id = $_GET['user_id'];
        $usermodel = new User();
        
        $user = $usermodel->find($user_id);
        
        $status = $_GET['status'] ?? null;
        $page = $_GET['page'] ?? 2;
        $order_column = $_GET['order_column'] ?? 'id';
        $order_direction = $_GET['order_direction'] ?? 'ASC';
        $perPage = isset($_GET['per_page']) ? (int)$_GET['per_page'] : 5;
        $currentPage = $_GET['currentPage'] ?? 1;
        //$perPage = 9;
        //$limit1 = 10;


        //var_dump($status);
        //var_dump($page);

        try {
            $orderModel = new Order();
            if ($user['role'] == 'client'){
                $orders = $orderModel->myOrders($user_id, $status, $page, $order_column, $order_direction, $perPage);  
                $totalOrders = $orderModel->myOrdersTotalOrders($user_id, $status);
            }
            else {
                //$totalPages = ($totalOrders > 0 && $perPage > 0) ? (int)ceil($totalOrders / $perPage) : 1;
                $orders = $orderModel->all($status, $page, $order_column, $order_direction, $perPage);
                $totalOrders = $orderModel->countAll();
                
            }
         
            $totalPages = ($totalOrders > 0 && $perPage > 0) ? (int)ceil($totalOrders / $perPage) : 1;
            
            echo json_encode([
                'orders' => $orders,
                'total_orders' => $totalOrders,
                'current_page' => $currentPage,
                'per_page' => $perPage,
                'total_pages' => $totalPages

            ]);
        } catch (Exception $e) {
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    public function sortByTotalOrders()
    {
        header('Content-Type: application/json');
        
        $user_id = $_GET['user_id'];
        $usermodel = new User();
        $user = $usermodel->find($user_id);
        $status = $_GET['status'] ?? null;

        //var_dump($status);

        try {
            $orderModel = new Order();
            if ($user['role'] == 'client'){
                $orders = $orderModel->myOrdersTotalOrders($user_id, $status);  
            }
            else {
                $orders = $orderModel->allTotalOrders($status);
                
            }
            echo json_encode([
                'orders' => $orders,
                'total_orders' => count($orders),
                'total_pages' => $totalPages
            ]);
        } catch (Exception $e) {
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    public function updateStatus()
    {
        $input = file_get_contents('php://input');
        $data = json_decode($input, true);
        $id = $data['id'] ?? null;
        $status = $data['status'] ?? null;
        $orderModel = new Order();

        //var_dump($status, $id);
        if ($id && $status) {
            try {
                $orderModel->updateStatus($id, $status);
                echo json_encode(['status' => 'success', 'message' => 'Statusul comenzii a fost actualizat cu succes.']);
            } catch (PDOException $e) {
                error_log("Error updating order status: " . $e->getMessage());
                echo json_encode(['status' => 'error', 'message' => 'Eroare la actualizarea statusului comenzii.']);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'ID-ul sau statusul comenzii sunt invalide.']);
        }
    }

    public function orderDetail()
    {
        header('Content-Type: application/json');

        $orderId = $_GET['order_id'];
        $orderItemModel = new OrderItem();
        $orderItems = $orderItemModel->findByOrder($orderId);

        $orderModel = new Order();
        $order = $orderModel->find($orderId);

        $response = [
            'order' => $order,
            'orderItems' => $orderItems,
        ];

        
        echo json_encode($response); 

    }

    public function getOrderItems() {

        header('Content-Type: application/json');

        try {
            // Verifică dacă order_id este prezent
            if (!isset($_GET['order_id'])) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => 'Order ID lipsește'
                ]);
                return;
            }
            
            $orderId = (int)$_GET['order_id'];
            
            // Încarcă modelul OrderDetail
            require_once __DIR__ . '/../models/OrderDetail.php';
            $orderDetailModel = new OrderDetail();
            
            // Obține produsele comenzii
            $orderItems = $orderDetailModel->getOrderDetailsByOrderId($orderId);
            
            if ($orderItems === false) {
                http_response_code(500);
                echo json_encode([
                    'success' => false,
                    'message' => 'Eroare la încărcarea produselor'
                ]);
                return;
            }
            
            // Returnează datele
            http_response_code(200);
            echo json_encode([
                'success' => true,
                'items' => $orderItems,
                'count' => count($orderItems)
            ]);
            
        } catch (Exception $e) {
            error_log('Eroare getOrderItems: ' . $e->getMessage());
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Eroare server: ' . $e->getMessage()
            ]);
        }


    }

    public function updateOrderItem(){
        $id = $_GET['id'] ?? null;
        //echo $id;
        $input = file_get_contents('php://input');
        $products = json_decode($input, true);
        //echo '<br>';
        $orderItemModel = new OrderItem();


        foreach ($products as $product) {
            $orderItemModel->update($product['id'], $product);
            //echo $product['id'] . '-' . $product['qty'] . '<br>' ;
        }
        //$orderModel = new OrderItem();
       // $orderModel->update($id);
        //header('Content-Type: application/json');
        //echo json_encode(['status' => 'success', 'message' => 'Comanda s-a actualizat cu succes.']);
        
    }

    public function deleteOrder()
    {
        $id = $_GET['id'] ?? null;

        $orderModel = new Order();
        $orderModel->delete($id);
        header('Content-Type: application/json');
        echo json_encode(['status' => 'success', 'message' => 'Comanda s-a șters cu succes.']);
    }

    public function dashboard()
    {
        ///$days = $_GET['days'] ?? null;
        $days = null;
        if (isset($_GET['days']) && $_GET['days'] <> ''){
            $days = $_GET['days'];
        }
        $orderModel = new Order();
        $totalOrder = $orderModel->countAll(null, $days);
        $valueOrder = $orderModel->sumAll(null, $days);
        


        echo json_encode([
            'total_order' => $totalOrder,
            'value_order' => $valueOrder
        ]);

    }

    public function topProducts()
    {
        $top = 10;
        if (isset($_GET['top']) && $_GET['top'] <> ''){
            $top = $_GET['top'];
        }
        $orderModel = new Order();
        $topProducts = $orderModel->topProducts($top);
        
        echo json_encode($topProducts);

    }
}