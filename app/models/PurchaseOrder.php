<?php
class PurchaseOrder {
    private $conn;
    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function create($user_id, $description, $amount) {
        $stmt = $this->conn->prepare("INSERT INTO purchase_orders (user_id, description, amount) VALUES (?, ?, ?)");
        $stmt->bind_param("isd", $user_id, $description, $amount);
        $stmt->execute();
    }

    public function listPending() {
        return $this->conn->query("SELECT o.id, o.description, o.amount, u.name FROM purchase_orders o JOIN users u ON o.user_id = u.id WHERE status = 'pending'");
    }

    public function updateStatus($order_id, $status) {
        $stmt = $this->conn->prepare("UPDATE purchase_orders SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $order_id);
        $stmt->execute();
    }
}
?>