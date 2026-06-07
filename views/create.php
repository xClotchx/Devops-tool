<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
    <div class="container">
            <header class="main-header">
                <h1>Añadir Nuevo Script</h1>
                <a href="index.php" class="btn-secondary">Volver a la lista</a>
            </header>


            <form action="index.php?action=store" method="POST" class="script-form">
                <div class="form-group">
                    <label for="title">Título del Script:</label>
                    <input type="text" id="title" name="title" placeholder="Ej: Backup MariaDB" required>
                </div>
                <div class="form-group">
                    <label for="category_id">Categoría:</label>
                    <select class="selects" id="category_id" name="category_id" required>
                        <option value="1">Configuracion de Entorno</option>
                        <option value="2">Seguridad y Pentesting</option>
                        <option value="3">Respaldo y Base de Datos</option>
                        <option value="4">Automatización / Bash</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="description">Para que sirve?</label>
                    <textarea id="description" name="description" placeholder="Breve descripción del script" required></textarea>
                </div>
                <div class="form-group">
                    <label for="code_content">Contenido del Script:</label>
                    <textarea id="code_content" name="code_content" class="code-area" placeholder="#!/bin/bash... " required></textarea>
                </div>
                <div class="form-group">
                    <label for="instructions">Instrucciones de Uso (opcional):</label>
                    <textarea id="instructions" name="instructions" placeholder="Ej: chmod +x script.sh && ./script.sh"></textarea>
                </div>
                <button type="submit" class="btn-primary">Guardar Script en el Repositorio</button>
            </form>
    </div>
</body>
</html>