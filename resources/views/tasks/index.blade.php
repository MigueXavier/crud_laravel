<!DOCTYPE html>
<html>
<head>
    
</head>
<body>
    <h1>Lista de Tarefas</h1>

   
    <a href="{{ route('tasks.create') }}">Criar nova tarefa</a>

    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Título</th>
            <th>Descrição</th>
            <th>Status</th>
            <th>Criada em</th>
        </tr>
        @if($tasks)
        @foreach($tasks as $task)
            <tr>
                <td>{{ $task->id }}</td>
                <td>{{ $task->title }}</td>
                <td>{{ $task->description }}</td>
                <td>{{ $task->status }}</td>
                <td>{{ $task->created_at }}</td>
            </tr>
        @endforeach
        @else
         <td>n</td>
                <td>n</td>
                <td>n</td>
                <td>n</td>
                <td>n</td>
        @endif
    </table>
</body>
</html>

