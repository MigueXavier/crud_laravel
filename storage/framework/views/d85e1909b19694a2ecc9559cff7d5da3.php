<!DOCTYPE html>
<html>
<head>
    
</head>
<body>
    <h1>Lista de Tarefas</h1>

   
    <a href="<?php echo e(route('tasks.create')); ?>">Criar nova tarefa</a>

    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Título</th>
            <th>Descrição</th>
            <th>Status</th>
            <th>Criada em</th>
        </tr>
        <?php if($tasks): ?>
        <?php $__currentLoopData = $tasks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($task->id); ?></td>
                <td><?php echo e($task->title); ?></td>
                <td><?php echo e($task->description); ?></td>
                <td><?php echo e($task->status); ?></td>
                <td><?php echo e($task->created_at); ?></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php else: ?>
         <td>n</td>
                <td>n</td>
                <td>n</td>
                <td>n</td>
                <td>n</td>
        <?php endif; ?>
    </table>
</body>
</html>

<?php /**PATH C:\Users\User\OneDrive\Desktop\trabalho_php\mvc-crud-tpa\mvc-crud-tpa\resources\views/tasks/index.blade.php ENDPATH**/ ?>