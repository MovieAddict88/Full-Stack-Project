<?php
class Booking {
    private $conn;
    private $table_name = "bookings";

    public $id;
    public $user_id;
    public $vehicle_id;
    public $start_date;
    public $end_date;
    public $total_cost;
    public $status;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Create booking
    function create() {
        $query = "INSERT INTO " . $this->table_name . " SET
                    user_id=:user_id, vehicle_id=:vehicle_id, start_date=:start_date, end_date=:end_date, total_cost=:total_cost, status=:status";

        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->user_id = htmlspecialchars(strip_tags($this->user_id));
        $this->vehicle_id = htmlspecialchars(strip_tags($this->vehicle_id));
        $this->start_date = htmlspecialchars(strip_tags($this->start_date));
        $this->end_date = htmlspecialchars(strip_tags($this->end_date));
        $this->total_cost = htmlspecialchars(strip_tags($this->total_cost));
        $this->status = htmlspecialchars(strip_tags($this->status));

        // Bind values
        $stmt->bindParam(":user_id", $this->user_id);
        $stmt->bindParam(":vehicle_id", $this->vehicle_id);
        $stmt->bindParam(":start_date", $this->start_date);
        $stmt->bindParam(":end_date", $this->end_date);
        $stmt->bindParam(":total_cost", $this->total_cost);
        $stmt->bindParam(":status", $this->status);

        if ($stmt->execute()) {
            return true;
        }

        return false;
    }

    // Read all bookings
    function read() {
        $query = "SELECT b.*, u.username, v.make, v.model FROM " . $this->table_name . " b
                  LEFT JOIN users u ON b.user_id = u.id
                  LEFT JOIN vehicles v ON b.vehicle_id = v.id";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }
}
?>