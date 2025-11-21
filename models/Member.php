<?php
/**
 * Member Model
 * Handles member-related database operations
 */

require_once __DIR__ . '/../config/database.php';

class Member {
    private $conn;
    private $table = "members";

    public $id;
    public $first_name;
    public $last_name;
    public $date_of_birth;
    public $hometown;
    public $father_name;
    public $father_location;
    public $mother_name;
    public $mother_location;
    public $created_by;
    public $created_at;
    public $updated_at;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    /**
     * Create new member
     * @return bool
     */
    public function create() {
        $query = "INSERT INTO " . $this->table . "
                  SET first_name=:first_name, last_name=:last_name, date_of_birth=:date_of_birth,
                      hometown=:hometown, father_name=:father_name, father_location=:father_location,
                      mother_name=:mother_name, mother_location=:mother_location, created_by=:created_by";

        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->first_name = htmlspecialchars(strip_tags($this->first_name));
        $this->last_name = htmlspecialchars(strip_tags($this->last_name));
        $this->hometown = htmlspecialchars(strip_tags($this->hometown));
        $this->father_name = htmlspecialchars(strip_tags($this->father_name));
        $this->father_location = htmlspecialchars(strip_tags($this->father_location));
        $this->mother_name = htmlspecialchars(strip_tags($this->mother_name));
        $this->mother_location = htmlspecialchars(strip_tags($this->mother_location));

        // Bind values
        $stmt->bindParam(":first_name", $this->first_name);
        $stmt->bindParam(":last_name", $this->last_name);
        $stmt->bindParam(":date_of_birth", $this->date_of_birth);
        $stmt->bindParam(":hometown", $this->hometown);
        $stmt->bindParam(":father_name", $this->father_name);
        $stmt->bindParam(":father_location", $this->father_location);
        $stmt->bindParam(":mother_name", $this->mother_name);
        $stmt->bindParam(":mother_location", $this->mother_location);
        $stmt->bindParam(":created_by", $this->created_by);

        if ($stmt->execute()) {
            $this->id = $this->conn->lastInsertId();
            return true;
        }

        return false;
    }

    /**
     * Get member by ID
     * @param int $id
     * @return array|false
     */
    public function getById($id) {
        $query = "SELECT m.*, u.first_name as creator_first_name, u.last_name as creator_last_name
                  FROM " . $this->table . " m
                  LEFT JOIN users u ON m.created_by = u.id
                  WHERE m.id = :id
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
     * Get all members
     * @return array
     */
    public function getAll() {
        $query = "SELECT m.*, u.first_name as creator_first_name, u.last_name as creator_last_name
                  FROM " . $this->table . " m
                  LEFT JOIN users u ON m.created_by = u.id
                  ORDER BY m.last_name ASC, m.first_name ASC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Update member
     * @return bool
     */
    public function update() {
        $query = "UPDATE " . $this->table . "
                  SET first_name=:first_name, last_name=:last_name, date_of_birth=:date_of_birth,
                      hometown=:hometown, father_name=:father_name, father_location=:father_location,
                      mother_name=:mother_name, mother_location=:mother_location
                  WHERE id=:id";

        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->first_name = htmlspecialchars(strip_tags($this->first_name));
        $this->last_name = htmlspecialchars(strip_tags($this->last_name));
        $this->hometown = htmlspecialchars(strip_tags($this->hometown));
        $this->father_name = htmlspecialchars(strip_tags($this->father_name));
        $this->father_location = htmlspecialchars(strip_tags($this->father_location));
        $this->mother_name = htmlspecialchars(strip_tags($this->mother_name));
        $this->mother_location = htmlspecialchars(strip_tags($this->mother_location));

        $stmt->bindParam(":first_name", $this->first_name);
        $stmt->bindParam(":last_name", $this->last_name);
        $stmt->bindParam(":date_of_birth", $this->date_of_birth);
        $stmt->bindParam(":hometown", $this->hometown);
        $stmt->bindParam(":father_name", $this->father_name);
        $stmt->bindParam(":father_location", $this->father_location);
        $stmt->bindParam(":mother_name", $this->mother_name);
        $stmt->bindParam(":mother_location", $this->mother_location);
        $stmt->bindParam(":id", $this->id);

        return $stmt->execute();
    }

    /**
     * Delete member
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




