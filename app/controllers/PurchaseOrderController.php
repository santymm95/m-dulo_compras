<?php
require_once __DIR__ . '/../models/PurchaseOrder.php';

class PurchaseOrderController {
    private $orderModel;

    public function __construct($conn) {
        $this->orderModel = new PurchaseOrder($conn);
    }

    public function create($user_id, $description, $amount) {
        $this->orderModel->create($user_id, $description, $amount);
        header("Location: ../public/index.php");
    }

    public function updateStatus($order_id, $status) {
        $this->orderModel->updateStatus($order_id, $status);
        header("Location: ../public/index.php");
    }
}
?>