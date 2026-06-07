<?php
class Script{
    private $conn;
    private $table_name = "scripts";

    public $id;
    public $title;
    public $description;
    public $code_content;
    public $instructions;
    public $category_id;
    public $category_name;

    public function __construct($db){
        $this->conn = $db;
}
//OBTENER TODOS LOS SCRIPTS CON NOMBRES DE SU CATEGORIA 
public function readAll(){
    $query = "SELECT s.id, s.title, s.description, s.code_content, s.instructions, s.created_at, c.name as category_name
    FROM " . $this->table_name . " s
    JOIN categories c ON s.category_id = c.id
    ORDER BY s.created_at DESC";
    $stmt = $this->conn->prepare($query);
    $stmt->execute();
    return $stmt;
}
public function create() {
    $query = "INSERT INTO " . $this->table_name . " 
              SET title=:title, description=:description, code_content=:code_content, instructions=:instructions, category_id=:category_id";

    $stmt = $this->conn->prepare($query);

    // Sanitizamos SOLO el título y descripción para evitar HTML malicioso
    $this->title = htmlspecialchars(strip_tags($this->title));
    $this->description = htmlspecialchars(strip_tags($this->description));
    
    // El código de terminal y las instrucciones se quedan PUROS para que no se alteren los símbolos
    $this->code_content = $this->code_content; 
    $this->instructions = $this->instructions;
    $this->category_id = intval($this->category_id);

    $stmt->bindParam(":title", $this->title);
    $stmt->bindParam(":description", $this->description);
    $stmt->bindParam(":code_content", $this->code_content);
    $stmt->bindParam(":instructions", $this->instructions);
    $stmt->bindParam(":category_id", $this->category_id);

    if($stmt->execute()) {
        return true;
    }
    return false;
}
}


?>