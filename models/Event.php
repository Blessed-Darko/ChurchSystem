<?php
/**
 * Event Model
 * Handles event-related database operations
 */

require_once __DIR__ . '/../config/database.php';

class Event {
    private $conn;
    private $table = "events";

    public $id;
    public $title;
    public $description;
    public $event_date;
    public $event_time;
    public $location;
    public $flyer_path;
    public $created_by;
    public $created_at;
    public $updated_at;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    /**
     * Check if flyer_path column exists
     * @return bool
     */
    private function hasFlyerPathColumn() {
        try {
            $checkQuery = "SHOW COLUMNS FROM " . $this->table . " LIKE 'flyer_path'";
            $checkStmt = $this->conn->prepare($checkQuery);
            $checkStmt->execute();
            return $checkStmt->rowCount() > 0;
        } catch (PDOException $e) {
            return false;
        }
    }

    /**
     * Create new event
     * @return bool
     */
    public function create() {
        $hasFlyerColumn = $this->hasFlyerPathColumn();
        
        if ($hasFlyerColumn) {
            $query = "INSERT INTO " . $this->table . "
                      SET title=:title, description=:description, event_date=:event_date,
                          event_time=:event_time, location=:location, flyer_path=:flyer_path, created_by=:created_by";
        } else {
            $query = "INSERT INTO " . $this->table . "
                      SET title=:title, description=:description, event_date=:event_date,
                          event_time=:event_time, location=:location, created_by=:created_by";
        }

        $stmt = $this->conn->prepare($query);

        $this->title = htmlspecialchars(strip_tags($this->title));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->location = htmlspecialchars(strip_tags($this->location));
        $this->flyer_path = $this->flyer_path ? htmlspecialchars(strip_tags($this->flyer_path)) : null;

        $stmt->bindParam(":title", $this->title);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":event_date", $this->event_date);
        $stmt->bindParam(":event_time", $this->event_time);
        $stmt->bindParam(":location", $this->location);
        if ($hasFlyerColumn) {
            $stmt->bindParam(":flyer_path", $this->flyer_path);
        }
        $stmt->bindParam(":created_by", $this->created_by);

        if ($stmt->execute()) {
            $this->id = $this->conn->lastInsertId();
            return true;
        }

        return false;
    }

    /**
     * Get event by ID
     * @param int $id
     * @return array|false
     */
    public function getById($id) {
        $query = "SELECT e.*, u.first_name, u.last_name
                  FROM " . $this->table . " e
                  LEFT JOIN users u ON e.created_by = u.id
                  WHERE e.id = :id
                  LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return $stmt->fetch();
        }

        return false;
    }

    /**
     * Get all events
     * @param string $filter 'upcoming', 'past', or 'all'
     * @return array
     */
    public function getAll($filter = 'upcoming') {
        $query = "SELECT e.*, u.first_name, u.last_name
                  FROM " . $this->table . " e
                  LEFT JOIN users u ON e.created_by = u.id";

        if ($filter === 'upcoming') {
            $query .= " WHERE e.event_date >= CURDATE()";
        } elseif ($filter === 'past') {
            $query .= " WHERE e.event_date < CURDATE()";
        }

        $query .= " ORDER BY e.event_date ASC, e.event_time ASC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Get events with flyers for slideshow
     * @return array
     */
    public function getEventsWithFlyers() {
        // Check if flyer_path column exists
        try {
            $checkQuery = "SHOW COLUMNS FROM " . $this->table . " LIKE 'flyer_path'";
            $checkStmt = $this->conn->prepare($checkQuery);
            $checkStmt->execute();
            
            // If column doesn't exist, return empty array
            if ($checkStmt->rowCount() === 0) {
                return [];
            }
        } catch (PDOException $e) {
            // If there's an error checking, return empty array
            return [];
        }

        $query = "SELECT e.*, u.first_name, u.last_name
                  FROM " . $this->table . " e
                  LEFT JOIN users u ON e.created_by = u.id
                  WHERE e.flyer_path IS NOT NULL 
                  AND e.flyer_path != ''
                  AND e.event_date >= CURDATE()
                  ORDER BY e.event_date ASC, e.event_time ASC";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            // Return empty array if query fails
            return [];
        }
    }

    /**
     * Update event
     * @return bool
     */
    public function update() {
        $hasFlyerColumn = $this->hasFlyerPathColumn();
        
        if ($hasFlyerColumn) {
            $query = "UPDATE " . $this->table . "
                      SET title=:title, description=:description, event_date=:event_date,
                          event_time=:event_time, location=:location, flyer_path=:flyer_path
                      WHERE id=:id";
        } else {
            $query = "UPDATE " . $this->table . "
                      SET title=:title, description=:description, event_date=:event_date,
                          event_time=:event_time, location=:location
                      WHERE id=:id";
        }

        $stmt = $this->conn->prepare($query);

        $this->title = htmlspecialchars(strip_tags($this->title));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->location = htmlspecialchars(strip_tags($this->location));
        $this->flyer_path = $this->flyer_path ? htmlspecialchars(strip_tags($this->flyer_path)) : null;

        $stmt->bindParam(":title", $this->title);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":event_date", $this->event_date);
        $stmt->bindParam(":event_time", $this->event_time);
        $stmt->bindParam(":location", $this->location);
        if ($hasFlyerColumn) {
            $stmt->bindParam(":flyer_path", $this->flyer_path);
        }
        $stmt->bindParam(":id", $this->id);

        return $stmt->execute();
    }

    /**
     * Delete event
     * @return bool
     */
    public function delete() {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id);
        return $stmt->execute();
    }
}
?>



