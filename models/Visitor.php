<?php
/**
 * Visitor Model
 * Handles visitor-related database operations
 */

require_once __DIR__ . '/../config/database.php';

class Visitor {
    private $conn;
    private $table = "visitors";

    public $id;
    public $event_id;
    public $full_name;
    public $phone;
    public $address;
    public $visit_status;
    public $created_at;
    public $updated_at;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    /**
     * Create new visitor
     * @return bool
     */
    public function create() {
        $query = "INSERT INTO " . $this->table . "
                  SET event_id=:event_id, full_name=:full_name, phone=:phone,
                      address=:address, visit_status=:visit_status";

        try {
            $stmt = $this->conn->prepare($query);

            // Sanitize
            $this->full_name = htmlspecialchars(strip_tags($this->full_name));
            $this->phone = htmlspecialchars(strip_tags($this->phone));
            $this->address = htmlspecialchars(strip_tags($this->address));
            $this->visit_status = htmlspecialchars(strip_tags($this->visit_status));

            // Bind values
            $stmt->bindParam(":event_id", $this->event_id, PDO::PARAM_INT);
            $stmt->bindParam(":full_name", $this->full_name);
            $stmt->bindParam(":phone", $this->phone);
            $stmt->bindParam(":address", $this->address);
            $stmt->bindParam(":visit_status", $this->visit_status);

            if ($stmt->execute()) {
                $this->id = $this->conn->lastInsertId();
                return true;
            }
        } catch(Exception $e) {
            error_log("Error creating visitor: " . $e->getMessage());
        }

        return false;
    }

    /**
     * Get visitor by ID
     * @param int $id Visitor ID
     * @return array|false Visitor data or false if not found
     */
    public function getById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id LIMIT 1";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":id", $id, PDO::PARAM_INT);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                return $stmt->fetch();
            }
        } catch(Exception $e) {
            error_log("Error fetching visitor: " . $e->getMessage());
        }

        return false;
    }

    /**
     * Get all visitors for an event
     * @param int $event_id Event ID
     * @param string $orderBy Column to order by (default: created_at)
     * @return array
     */
    public function getByEventId($event_id, $orderBy = "created_at DESC") {
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE event_id = :event_id 
                  ORDER BY " . $orderBy;

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":event_id", $event_id, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetchAll();
        } catch(Exception $e) {
            error_log("Error fetching visitors: " . $e->getMessage());
        }

        return [];
    }

    /**
     * Get all visitors
     * @return array
     */
    public function getAll() {
        $query = "SELECT v.*, e.title as event_title FROM " . $this->table . " v
                  LEFT JOIN events e ON v.event_id = e.id
                  ORDER BY v.created_at DESC";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch(Exception $e) {
            error_log("Error fetching all visitors: " . $e->getMessage());
        }

        return [];
    }

    /**
     * Get visitor statistics for an event
     * @param int $event_id Event ID
     * @return array Statistics including total, first-timers, members, guests
     */
    public function getEventStatistics($event_id) {
        $stats = [
            'total' => 0,
            'first_timers' => 0,
            'members' => 0,
            'guests' => 0
        ];

        $query = "SELECT visit_status, COUNT(*) as count FROM " . $this->table . "
                  WHERE event_id = :event_id
                  GROUP BY visit_status";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":event_id", $event_id, PDO::PARAM_INT);
            $stmt->execute();

            $results = $stmt->fetchAll();
            foreach ($results as $row) {
                $stats['total'] += $row['count'];
                
                if ($row['visit_status'] === 'Just Visiting/First Timer') {
                    $stats['first_timers'] = $row['count'];
                } elseif ($row['visit_status'] === 'Staying/Member') {
                    $stats['members'] = $row['count'];
                } elseif ($row['visit_status'] === 'Guest') {
                    $stats['guests'] = $row['count'];
                }
            }
        } catch(Exception $e) {
            error_log("Error fetching visitor statistics: " . $e->getMessage());
        }

        return $stats;
    }

    /**
     * Update visitor
     * @return bool
     */
    public function update() {
        $query = "UPDATE " . $this->table . "
                  SET full_name=:full_name, phone=:phone, address=:address, visit_status=:visit_status
                  WHERE id=:id";

        try {
            $stmt = $this->conn->prepare($query);

            // Sanitize
            $this->full_name = htmlspecialchars(strip_tags($this->full_name));
            $this->phone = htmlspecialchars(strip_tags($this->phone));
            $this->address = htmlspecialchars(strip_tags($this->address));
            $this->visit_status = htmlspecialchars(strip_tags($this->visit_status));

            $stmt->bindParam(":full_name", $this->full_name);
            $stmt->bindParam(":phone", $this->phone);
            $stmt->bindParam(":address", $this->address);
            $stmt->bindParam(":visit_status", $this->visit_status);
            $stmt->bindParam(":id", $this->id, PDO::PARAM_INT);

            return $stmt->execute();
        } catch(Exception $e) {
            error_log("Error updating visitor: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Delete visitor
     * @return bool
     */
    public function delete() {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":id", $this->id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch(Exception $e) {
            error_log("Error deleting visitor: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Validate phone number
     * @param string $phone
     * @return bool
     */
    public static function isValidPhone($phone) {
        // Remove non-numeric characters for validation
        $cleaned = preg_replace('/[^0-9]/', '', $phone);
        // Phone number should be at least 7 digits
        return strlen($cleaned) >= 7;
    }

    /**
     * Validate required fields
     * @return array Errors array, empty if valid
     */
    public function validate() {
        $errors = [];

        if (empty($this->full_name)) {
            $errors[] = "Full name is required";
        }

        if (empty($this->phone)) {
            $errors[] = "Phone number is required";
        } elseif (!self::isValidPhone($this->phone)) {
            $errors[] = "Invalid phone number format";
        }

        if (empty($this->address)) {
            $errors[] = "Address is required";
        }

        if (empty($this->visit_status)) {
            $errors[] = "Visit status is required";
        }

        return $errors;
    }
}
?>
