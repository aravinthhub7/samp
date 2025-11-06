<?php 
 require("razorpay-php-master/Razorpay.php");
 use Razorpay\Api\Api;

 $api_key = 'rzp_test_RBAanpXD67sutR';
 $api_secret = '2GJwFGLDL6Z9E0tOAw5S1uMa';

$plan = $_POST['plan'];
// $total = $_POST['total'];
// $amount = $_POST['amount'];

    try{
         $api = new Api($api_key, $api_secret);
         $order = $api->order->create(array(
        'receipt' => 'receipt_'.time(), 
         'amount' => 300 * 100, 
         'currency' => 'INR', 
         'notes'=> array(
            'plan'=> $plan)
            ));

            $order_id = $order['id'];
            $amount = $order['amount'];
            // $name = htmlspecialchars($_POST['full_name']);
            // $email = htmlspecialchars($_POST['email']);
            // $contact = htmlspecialchars($_POST['mobile_number']);
            echo json_encode(array("order_id" => $order_id, "amount" => $amount));

        }

    catch(Exception $e){
        die('Error: '.$e->getMessage());
    }   

?>