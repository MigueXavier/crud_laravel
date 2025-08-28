<!DOCTYPE html>
<html>
<head>
   
</head>
<body>
    <h1>Criar Nova Tarefa</h1>

   

    <form method="POST" action="<?php echo e(route('tasks.store')); ?>">
        <?php echo csrf_field(); ?>
        <label for="title">Título:</label>
        <input type="text" name="title" required><br><br>

        <label for="description">Descrição:</label>
        <textarea name="description"></textarea><br><br>

        <label for="status">Status:</label>
        <select name="status">
            <option value="pendente">Pendente</option>
            <option value="em progresso">Em Progresso</option>
            <option value="concluída">Concluída</option>
        </select><br><br>

        <button type="submit">Salvar</button>
    </form>

    <br>
    <a href="<?php echo e(route('tasks.index')); ?>">Voltar à lista</a>
</body>
</html>

<?php /**PATH C:\Users\User\OneDrive\Desktop\trabalho_php\mvc-crud-tpa\mvc-crud-tpa\resources\views/tasks/create.blade.php ENDPATH**/ ?>