<?php
require_once "config/database.php";
require_once "models/script.php";

class ScriptController {
private $db;
private $scriptModel;
public function __construct() {
    $database = new Database();
    $this->db = $database->getConnection();
    $this->scriptModel = new Script($this->db);
}

//renderiza la pagina principal con la lista de scripts
public function index() {
    $stmt = $this->scriptModel->readAll();
    $scripts = $stmt->fetchAll(PDO::FETCH_ASSOC);
    require_once "views/index.php";

}

public function store() {
    if($_SERVER['REQUEST_METHOD'] === 'POST') {
        $this->scriptModel->title = $_POST['title'];
        $this->scriptModel->description = $_POST['description'];
        $this->scriptModel->code_content = $_POST['code_content'];
        $this->scriptModel->instructions = $_POST['instructions'];
        $this->scriptModel->category_id = $_POST['category_id'];

        if($this->scriptModel->create()) {
            header("Location: index.php?success=1");
            exit();
        } else {
            header("Location: index.php?error=1");
            exit();
        }
    }
}



}
?>