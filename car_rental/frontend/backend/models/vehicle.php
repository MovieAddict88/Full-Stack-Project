<?php
class Vehicle {
    private $conn;
    private $table_name = "vehicles";

    public $id;
    public $make;
    public $model;
    public $year;
    public $license_plate;
    public $vin;
    public $status;
    public $daily_rate;
    public $image_url;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Read all vehicles
    function read() {
        $query = "SELECT * FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Create vehicle
    function create() {
        $query = "INSERT INTO " . $this->table_name . " SET
                    make=:make, model=:model, year=:year, license_plate=:license_plate, vin=:vin, status=:status, daily_rate=:daily_rate, image_url=:image_url";

        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->make = htmlspecialchars(strip_tags($this->make));
        $this->model = htmlspecialchars(strip_tags($this->model));
        $this->year = htmlspecialchars(strip_tags($this->year));
        $this->license_plate = htmlspecialchars(strip_tags($this->license_plate));
        $this->vin = htmlspecialchars(strip_tags($this->vin));
        $this->status = htmlspecialchars(strip_tags($this->status));
        $this->daily_rate = htmlspecialchars(strip_tags($this->daily_rate));
        $this->image_url = htmlspecialchars(strip_tags($this->image_url));

        // Bind values
        $stmt->bindParam(":make", $this->make);
        $stmt->bindParam(":model", $this->model);
        $stmt->bindParam(":year", $this->year);
        $stmt->bindParam(":license_plate", $this->license_plate);
        $stmt->bindParam(":vin", $this->vin);
        $stmt->bindParam(":status", $this->status);
        $stmt->bindParam(":daily_rate", $this->daily_rate);
        $stmt->bindParam(":image_url", $this->image_url);

        if ($stmt->execute()) {
            return true;
        }

        return false;
    }
}
?>