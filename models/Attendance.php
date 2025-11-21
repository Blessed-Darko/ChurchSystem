<?php
/**
 * Attendance Model
 * Handles attendance-related database operations
 */

require_once __DIR__ . '/../config/database.php';

class Attendance {
    private $conn;
    private $table = "attendance_records";

    public $id;
    public $event_id;
    public $attendance_date;
    public $attendance_time;
    public $males;
    public $females;
    public $children;
    public $total_attendance;
    public $offering_amount;
    public $tithe_amount;
    public $notes;
    public $recorded_by;
    public $created_at;
    public $updated_at;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    /**
     * Check if attendance_records table exists
     * @return bool
     */
    private function tableExists() {
        try {
            $checkQuery = "SHOW TABLES LIKE '" . $this->table . "'";
            $checkStmt = $this->conn->prepare($checkQuery);
            $checkStmt->execute();
            return $checkStmt->rowCount() > 0;
        } catch (PDOException $e) {
            return false;
        }
    }

    /**
     * Create new attendance record
     * @return bool
     */
    public function create() {
        if (!$this->tableExists()) {
            return false;
        }

        // Calculate total attendance
        $this->total_attendance = (int)$this->males + (int)$this->females + (int)$this->children;

        $query = "INSERT INTO " . $this->table . "
                  SET event_id=:event_id, attendance_date=:attendance_date, attendance_time=:attendance_time,
                      males=:males, females=:females, children=:children, total_attendance=:total_attendance,
                      offering_amount=:offering_amount, tithe_amount=:tithe_amount, notes=:notes, recorded_by=:recorded_by";

        try {
            $stmt = $this->conn->prepare($query);

            $this->males = (int)$this->males;
            $this->females = (int)$this->females;
            $this->children = (int)$this->children;
            $this->offering_amount = floatval($this->offering_amount);
            $this->tithe_amount = floatval($this->tithe_amount);
            $this->notes = htmlspecialchars(strip_tags($this->notes));

            $stmt->bindParam(":event_id", $this->event_id);
            $stmt->bindParam(":attendance_date", $this->attendance_date);
            $stmt->bindParam(":attendance_time", $this->attendance_time);
            $stmt->bindParam(":males", $this->males);
            $stmt->bindParam(":females", $this->females);
            $stmt->bindParam(":children", $this->children);
            $stmt->bindParam(":total_attendance", $this->total_attendance);
            $stmt->bindParam(":offering_amount", $this->offering_amount);
            $stmt->bindParam(":tithe_amount", $this->tithe_amount);
            $stmt->bindParam(":notes", $this->notes);
            $stmt->bindParam(":recorded_by", $this->recorded_by);

            if ($stmt->execute()) {
                $this->id = $this->conn->lastInsertId();
                return true;
            }
        } catch (PDOException $e) {
            return false;
        }

        return false;
    }

    /**
     * Get attendance record by ID
     * @param int $id
     * @return array|false
     */
    public function getById($id) {
        if (!$this->tableExists()) {
            return false;
        }

        $query = "SELECT a.*, e.title as event_title, e.event_date as event_date, 
                         u.first_name as recorder_first_name, u.last_name as recorder_last_name
                  FROM " . $this->table . " a
                  LEFT JOIN events e ON a.event_id = e.id
                  LEFT JOIN users u ON a.recorded_by = u.id
                  WHERE a.id = :id
                  LIMIT 1";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":id", $id);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                return $stmt->fetch();
            }
        } catch (PDOException $e) {
            return false;
        }

        return false;
    }

    /**
     * Get all attendance records
     * @param int|null $eventId Filter by event ID
     * @return array
     */
    public function getAll($eventId = null) {
        if (!$this->tableExists()) {
            return [];
        }

        $query = "SELECT a.*, e.title as event_title, e.event_date as event_date,
                         u.first_name as recorder_first_name, u.last_name as recorder_last_name
                  FROM " . $this->table . " a
                  LEFT JOIN events e ON a.event_id = e.id
                  LEFT JOIN users u ON a.recorded_by = u.id";

        if ($eventId !== null) {
            $query .= " WHERE a.event_id = :event_id";
        }

        $query .= " ORDER BY a.attendance_date DESC, a.attendance_time DESC";

        try {
            $stmt = $this->conn->prepare($query);
            if ($eventId !== null) {
                $stmt->bindParam(":event_id", $eventId);
            }
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            return [];
        }
    }

    /**
     * Get attendance statistics
     * @return array
     */
    public function getStatistics() {
        if (!$this->tableExists()) {
            return [
                'total_records' => 0,
                'total_attendance' => 0,
                'total_males' => 0,
                'total_females' => 0,
                'total_children' => 0,
                'total_offering' => 0,
                'total_tithe' => 0,
                'avg_attendance' => 0
            ];
        }

        $query = "SELECT 
                    COUNT(*) as total_records,
                    SUM(total_attendance) as total_attendance,
                    SUM(males) as total_males,
                    SUM(females) as total_females,
                    SUM(children) as total_children,
                    SUM(offering_amount) as total_offering,
                    SUM(tithe_amount) as total_tithe,
                    AVG(total_attendance) as avg_attendance
                  FROM " . $this->table;

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetch();
        } catch (PDOException $e) {
            return [
                'total_records' => 0,
                'total_attendance' => 0,
                'total_males' => 0,
                'total_females' => 0,
                'total_children' => 0,
                'total_offering' => 0,
                'total_tithe' => 0,
                'avg_attendance' => 0
            ];
        }
    }

    /**
     * Get attendance by date range
     * @param string $startDate
     * @param string $endDate
     * @return array
     */
    public function getByDateRange($startDate, $endDate) {
        if (!$this->tableExists()) {
            return [];
        }

        $query = "SELECT a.*, e.title as event_title,
                         u.first_name as recorder_first_name, u.last_name as recorder_last_name
                  FROM " . $this->table . " a
                  LEFT JOIN events e ON a.event_id = e.id
                  LEFT JOIN users u ON a.recorded_by = u.id
                  WHERE a.attendance_date BETWEEN :start_date AND :end_date
                  ORDER BY a.attendance_date DESC, a.attendance_time DESC";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":start_date", $startDate);
            $stmt->bindParam(":end_date", $endDate);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            return [];
        }
    }

    /**
     * Update attendance record
     * @return bool
     */
    public function update() {
        if (!$this->tableExists()) {
            return false;
        }

        // Calculate total attendance
        $this->total_attendance = (int)$this->males + (int)$this->females + (int)$this->children;

        $query = "UPDATE " . $this->table . "
                  SET event_id=:event_id, attendance_date=:attendance_date, attendance_time=:attendance_time,
                      males=:males, females=:females, children=:children, total_attendance=:total_attendance,
                      offering_amount=:offering_amount, tithe_amount=:tithe_amount, notes=:notes
                  WHERE id=:id";

        try {
            $stmt = $this->conn->prepare($query);

            $this->males = (int)$this->males;
            $this->females = (int)$this->females;
            $this->children = (int)$this->children;
            $this->offering_amount = floatval($this->offering_amount);
            $this->tithe_amount = floatval($this->tithe_amount);
            $this->notes = htmlspecialchars(strip_tags($this->notes));

            $stmt->bindParam(":event_id", $this->event_id);
            $stmt->bindParam(":attendance_date", $this->attendance_date);
            $stmt->bindParam(":attendance_time", $this->attendance_time);
            $stmt->bindParam(":males", $this->males);
            $stmt->bindParam(":females", $this->females);
            $stmt->bindParam(":children", $this->children);
            $stmt->bindParam(":total_attendance", $this->total_attendance);
            $stmt->bindParam(":offering_amount", $this->offering_amount);
            $stmt->bindParam(":tithe_amount", $this->tithe_amount);
            $stmt->bindParam(":notes", $this->notes);
            $stmt->bindParam(":id", $this->id);

            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }

    /**
     * Delete attendance record
     * @return bool
     */
    public function delete() {
        if (!$this->tableExists()) {
            return false;
        }

        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":id", $this->id);
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }
}
?>

