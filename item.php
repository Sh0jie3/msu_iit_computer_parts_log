<?php
class Item {
    private $conn;
    private $table_name = "items";

    public $item_id;
    public $name;
    public $type;
    public $quantity;
    public $description;
    public $borrowed_by;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function readAll($search, $user_id, $is_admin) {
        $query = "SELECT i.*, u.username AS borrowed_by_username
                  FROM items i
                  LEFT JOIN users u ON i.borrowed_by = u.user_id";

        $conditions = [];

        if (!$is_admin && $user_id !== null) {
            $conditions[] = "i.borrowed_by = :user_id";
        }

        if (!empty($search)) {
            $conditions[] = "(i.name LIKE :search OR i.type LIKE :search)";
        }

        if (!empty($conditions)) {
            $query .= " WHERE " . implode(' AND ', $conditions);
        }
        
        $stmt = $this->conn->prepare($query);

        if (!empty($search)) {
            $stmt->bindValue(':search', "%{$search}%");
        }

        if (!$is_admin && $user_id !== null) {
            $stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);
        }

        $stmt->execute();
        return $stmt;
    }

    public function readSingle($item_id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE item_id = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $item_id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);  // Fetch and return the result
    }

    public function create($name, $type, $quantity, $description, $borrowed_by = null, $date_borrowed = null) {
        $query = "INSERT INTO items (name, type, quantity, description, borrowed_by, date_borrowed) 
                  VALUES (:name, :type, :quantity, :description, :borrowed_by, :date_borrowed)";
    
        $stmt = $this->conn->prepare($query);
    
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':type', $type);
        $stmt->bindParam(':quantity', $quantity);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':borrowed_by', $borrowed_by, PDO::PARAM_INT);

        if ($date_borrowed === null) {
            $date_borrowed = date('Y-m-d H:i:s'); // Default to current date and time
        }
        $stmt->bindParam(':date_borrowed', $date_borrowed, PDO::PARAM_STR);

        return $stmt->execute();
    }


    public function update($item_id, $name, $type, $quantity, $description) {
        $query = "UPDATE " . $this->table_name . " 
                  SET name = :name, type = :type, quantity = :quantity, description = :description 
                  WHERE item_id = :item_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':type', $type);
        $stmt->bindParam(':quantity', $quantity);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':item_id', $item_id);
        
        return $stmt->execute();
    }

    public function delete($item_id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE item_id = :item_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':item_id', $item_id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
?>
