<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DevOps Script Central</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>

    <header class="main-header">
        <h1>DevOps Script Central</h1>
        <p>Tu repositorio local de automatizaciones y comandos</p>
        <a href="index.php?action=create" class="btn-primary">Añadir Nuevo Script</a>
    </header>

    <main>
        
        <section class="grid-layout">
            <?php if (!empty($scripts)): ?>
                <?php foreach ($scripts as $script): ?>
                    <article class="script-card">
                        <div class="card-header">
                            <span class="badge"><?= htmlspecialchars($script['category_name']) ?></span>
                            <h2><?= htmlspecialchars($script['title']) ?></h2>
                        </div>
                        
                        <p class="description"><?= htmlspecialchars($script['description']) ?></p>
                        
                        <div class="terminal-box">
                            <pre><code><?= htmlspecialchars($script['code_content']) ?></code></pre>
                        </div>

                        <?php if (!empty($script['instructions'])): ?>
                            <div class="instructions-box">
                                <strong>Instrucciones de uso:</strong>
                                <p><?= htmlspecialchars($script['instructions']) ?></p>
                            </div>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-state">
                    <p>No hay scripts registrados todavía. ¡Comienza agregando uno nuevo!</p>
                    <br>
                    <a href="index.php?action=create" class="btn-primary ">Agregar mi primer script</a>
                </div>
            <?php endif; ?>
        </section>

    </main>
<script src="/assets/js/main.js"></script>
</body>
</html>