<?php
class Database
{
    private $servername;
    private $username;
    private $password;
    private $dbname;
    private $conn;

    public function __construct($servername, $username, $password, $dbname)
    {
        $this->servername = $servername;
        $this->username = $username;
        $this->password = $password;
        $this->dbname = $dbname;
        $this->connect(); // Ensure that the connection is established upon object instantiation
    }

    public function connect()
    {
        try {
            $dsn = "mysql:host={$this->servername};dbname={$this->dbname};charset=utf8mb4";
            $this->conn = new PDO($dsn, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            // echo "Connected successfully"; // This will be printed if the connection is successful
        } catch (PDOException $e) {
            die("Connection failed: " . $e->getMessage());
        }
    }

    public function close()
    {
        $this->conn = null; // Close the connection by setting it to null
    }

    public function insertData($tableName, $data)
        {
            try {
                // Prepare the query
                $keys = implode(', ', array_keys($data));
                $values = ':' . implode(', :', array_keys($data));
                $stmt = $this->conn->prepare("INSERT INTO $tableName ($keys) VALUES ($values)");
        
                // Bind parameters
                foreach ($data as $key => $value) {
                    // Use htmlspecialchars to sanitize the input
                    $filteredValue = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
                    $stmt->bindValue(":$key", $filteredValue);
                }
        
                // Execute the statement
                $stmt->execute();
        
                return $this->conn->lastInsertId();
            } catch (PDOException $e) {
                die("Database error: " . $e->getMessage());
            }
        }


    public function updateData($tableName, $data, $conditions)
    {
        try {
            // Prepare SET part of the query
            $set = [];
            foreach ($data as $key => $value) {
                $set[] = "$key = :$key";
            }
            $setClause = implode(', ', $set);

            // Prepare WHERE part of the query
            $where = [];
            foreach ($conditions as $key => $value) {
                $where[] = "$key = :$key";
            }
            $whereClause = implode(' AND ', $where);

            // Prepare the update query
            $stmt = $this->conn->prepare("UPDATE $tableName SET $setClause WHERE $whereClause");

            // Bind parameters for SET clause
            foreach ($data as $key => $value) {
                $filteredValue = str_replace(['"', "'"], ['&#34;', '&#39;'], strip_tags((string)$value));
                $stmt->bindValue(":$key", $filteredValue);
            }

            // Bind parameters for WHERE clause
            foreach ($conditions as $key => $value) {
                $stmt->bindValue(":$key", $value);
            }

            // Execute the statement
            $stmt->execute();

            // Return number of rows affected (optional)
            return $stmt->rowCount();
        } catch (PDOException $e) {
            // Handle database errors gracefully
            die("Database error: " . $e->getMessage());
        }
    }

    // The column was made for 35 characters, a password hash needs 60.
    public function widenPasswordColumn()
    {
        $this->conn->exec('ALTER TABLE users MODIFY password varchar(255) NOT NULL');
    }

    // Visitor accounts. member_items links an account to its properties, favourites, and enquiries.
    public function createMemberTables()
    {
        $this->conn->exec("CREATE TABLE IF NOT EXISTS members (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            email VARCHAR(191) NOT NULL UNIQUE,
            mobile VARCHAR(20) NOT NULL,
            password VARCHAR(255) NOT NULL,
            active TINYINT(1) NOT NULL DEFAULT 1,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) DEFAULT CHARSET=utf8mb4");
        $this->conn->exec("CREATE TABLE IF NOT EXISTS member_items (
            member_id INT NOT NULL,
            kind VARCHAR(20) NOT NULL,
            item_id INT NOT NULL,
            PRIMARY KEY (member_id, kind, item_id)
        ) DEFAULT CHARSET=utf8mb4");
    }

    public function removeMemberItem($memberId, $kind, $itemId)
    {
        $this->conn->prepare('DELETE FROM member_items WHERE member_id = ? AND kind = ? AND item_id = ?')->execute([$memberId, $kind, $itemId]);
    }

    public function deleteMultipleData($tableName, $columnName, $ids)
    {
        try {
            // Prepare the placeholders for the IN clause
            $placeholders = implode(',', array_fill(0, count($ids), '?'));

            // Prepare the delete query
            $sql = "DELETE FROM $tableName WHERE $columnName IN ($placeholders)";

            // Prepare the statement
            $stmt = $this->conn->prepare($sql);

            // Bind parameters (ids)
            $stmt->execute($ids);

            // Return number of rows affected
            return $stmt->rowCount();
        } catch (PDOException $e) {
            die("Database error: " . $e->getMessage());
        }
    }

    public function selectData($tableName, $conditions = [], $columns = '*', $orderBy = '', $limit = '')
    {
        try {
            // Prepare the query
            $query = "SELECT $columns FROM $tableName";

            // Add conditions if provided
            if (!empty($conditions)) {
                $whereClause = implode(' AND ', array_map(function ($key) {
                    return "$key = :$key";
                }, array_keys($conditions)));
                $query .= " WHERE $whereClause";
            }

            // Add ORDER BY if provided
            if (!empty($orderBy)) {
                $query .= " ORDER BY $orderBy";
            }

            // Add LIMIT if provided
            if (!empty($limit)) {
                $query .= " LIMIT $limit";
            }

            // Prepare the statement
            $stmt = $this->conn->prepare($query);

            // Bind parameters
            foreach ($conditions as $key => $value) {
                $stmt->bindValue(":$key", $value);
            }

            // Execute the statement
            $stmt->execute();

            // Fetch data
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if (!$result) {
                return []; // Return an empty array if no results found
            }

            return $result;
        } catch (PDOException $e) {
            die("Database error: " . $e->getMessage());
        }
    }




    public function updateMultipleData($tableName, $data, $ids)
    {
        try {
            // Prepare the UPDATE query
            $updates = [];
            foreach ($data as $key => $value) {
                $updates[] = "$key = :$key";
            }
            $updates = implode(', ', $updates);

            // Construct the WHERE clause for IDs with named parameters
            $idPlaceholders = implode(', ', array_map(function ($id) {
                return ":id_$id";
            }, $ids));

            // Prepare the query
            $query = "UPDATE $tableName SET $updates WHERE id IN ($idPlaceholders)";
            $stmt = $this->conn->prepare($query);

            // Bind parameters for UPDATE values
            foreach ($data as $key => $value) {
                // Assuming $value is already filtered/sanitized if needed
                // Adjust PDO::PARAM_* based on your column type
                $stmt->bindValue(":$key", $value, PDO::PARAM_STR); // Assuming string type, adjust as needed
            }

            // Bind parameters for IDs in WHERE clause
            foreach ($ids as $id) {
                $stmt->bindValue(":id_$id", $id, PDO::PARAM_INT);
            }

            // Execute the statement
            $stmt->execute();

            // Return the number of affected rows
            return $stmt->rowCount();
        } catch (PDOException $e) {
            // Log or display detailed error message
            echo "Database error: " . $e->getMessage();
            // Optionally, you can re-throw the exception or handle it differently
            throw $e;
        }
    }

    public function uploadImage($file, $uploadDir, $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'], $maxFileSize = 520000042880)
    {
        try {
            // Check for errors
            if ($file['error'] !== UPLOAD_ERR_OK) {
                throw new Exception("1");
            }

            // Check file size
            if ($file['size'] > $maxFileSize) {
                throw new Exception("2");
            }

            // Get image info
            $imageInfo = getimagesize($file['tmp_name']);

            if (!$imageInfo) {
                throw new Exception("3");
            }

            // Check MIME type
            if (!in_array($imageInfo['mime'], $allowedTypes)) {
                throw new Exception("4");
            }

            // Generate unique filename
            $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
            $filename = uniqid('img_') . '_' . time() . '.' . $extension;

            // Move uploaded file to destination directory
            $destination = $uploadDir . '/' . $filename;
            if (!move_uploaded_file($file['tmp_name'], $destination)) {
                throw new Exception("5");
            }

            // Return the uploaded filename
            return $filename;
        } catch (Exception $e) {
            return $e->getMessage();
        }
    }

    public function createSlug($title)
    {
        // Convert title to lowercase
        $slug = strtolower($title);

        // Replace spaces with dashes
        $slug = str_replace(' ', '-', $slug);

        // Remove special characters
        $slug = preg_replace('/[^A-Za-z0-9\-]/', '', $slug);

        // Remove consecutive dashes
        $slug = preg_replace('/-+/', '-', $slug);

        // Trim dashes from beginning and end
        $slug = trim($slug, '-');

        return $slug;
    }

public function uploadVideo($file, $uploadDir, $allowedTypes = ['video/mp4', 'video/mpeg', 'video/quicktime'], $maxFileSize = 104857600) // 100 MB in bytes
    {
        try {
            // Check for errors
            if ($file['error'] !== UPLOAD_ERR_OK) {
                throw new Exception("1");
            }
    
            // Check file size
            if ($file['size'] > $maxFileSize) {
                throw new Exception("2");
            }
    
            // Check MIME type
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);
    
            if (!in_array($mime, $allowedTypes)) {
                throw new Exception("3");
            }
    
            // Generate unique filename
            $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
            $filename = uniqid('video_') . '_' . time() . '.' . $extension;
    
            // Move uploaded file to destination directory
            $destination = $uploadDir . '/' . $filename;
            if (!move_uploaded_file($file['tmp_name'], $destination)) {
                throw new Exception("4");
            }
    
            // Return the uploaded filename
            return $filename;
        } catch (Exception $e) {
            return $e->getMessage();
        }
    }
    
 
    public function deleteImage($filename, $uploadDir)
    {
        try {
            $filePath = $uploadDir . '/' . $filename;

            // Check if file exists
            if (!file_exists($filePath)) {
                throw new Exception("File not found.");
            }

            // Attempt to delete the file
            if (!unlink($filePath)) {
                throw new Exception("Error deleting the file.");
            }

            return true; // File deleted successfully
        } catch (Exception $e) {
            return $e->getMessage();
        }
    }
}
$hashedPassword = '$2y$10$Qe6.5F9vN4uiTrokiDZu4uhDD7UBVgHGc2tLcF5ULBOClB.TVimf.';

?>
