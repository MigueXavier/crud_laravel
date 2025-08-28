<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciador de Tarefas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <div class="row">
            <div class="col-lg-12">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2>Lista de Tarefas</h2>
                    <a class="btn btn-success" href="<?php echo e(route('tasks.create')); ?>">Nova Tarefa</a>
                </div>
            </div>
        </div>

        <?php if($message = Session::get('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <p><?php echo e($message); ?></p>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-body">
                <?php if($tasks->count() > 0): ?>
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Título</th>
                                <th>Descrição</th>
                                <th>Status</th>
                                <th>Criado em</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $tasks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo e($task->id); ?></td>
                                    <td><?php echo e($task->title); ?></td>
                                    <td><?php echo e(Str::limit($task->description ?? 'Sem descrição', 50)); ?></td>
                                    <td>
                                        <span class="badge 
                                            <?php if($task->status == 'pendente'): ?> bg-warning 
                                            <?php elseif($task->status == 'em progresso'): ?> bg-info 
                                            <?php else: ?> bg-success <?php endif; ?>">
                                            <?php echo e(ucfirst($task->status)); ?>

                                        </span>
                                    </td>
                                    <td><?php echo e($task->created_at->format('d/m/Y H:i')); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="text-center py-4">
                        <h5>Nenhuma tarefa encontrada</h5>
                        <p class="text-muted">Comece criando sua primeira tarefa!</p>
                        <a href="<?php echo e(route('tasks.create')); ?>" class="btn btn-primary">Criar Tarefa</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php /**PATH /Users/nato/Documents/mvc-crud-tpa/resources/views/tasks/index.blade.php ENDPATH**/ ?>