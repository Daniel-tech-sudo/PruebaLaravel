<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis Tareas</title>
    <style>
        body { font-family: sans-serif; margin: 40px; background: #f4f4f4; }
        .container { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        ul { list-style: none; padding: 0; }
        li { padding: 10px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; }
        .completada { text-decoration: line-through; color: gray; }
        .btn-borrar { color: red; text-decoration: none; margin-left: 10px; }
    </style>
</head>
<body>
<div class="container">
    <h1>Lista de Tareas</h1>
    @if(session('status'))
        <div style="padding: 15px; background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; border-radius: 4px; margin-bottom: 20px;">
            {{ session('status') }}
        </div>
    @endif
    <form action="/crear" method="POST" style="margin-bottom: 20px; display: flex; flex-direction: column; gap: 5px;">
        @csrf

        <div style="display: flex; gap: 10px;">
            <input type="text" name="titulo" value="{{ old('titulo') }}" placeholder="¿Qué hay que hacer?"
                   style="padding: 10px; flex-grow: 1; border: 1px solid #ddd; border-radius: 4px;">

            <button type="submit" style="padding: 10px 20px; background-color: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer;">
                Añadir
            </button>
        </div>

        @error('titulo')
        <div style="color: red; font-size: 0.8rem;">
            {{ $message }}
        </div>
        @enderror
    </form>
    <ul>
        @foreach($tasks as $task)
            <li>
                    <span class="{{ $task->is_completed ? 'completada' : '' }}">
                        {{ $task->title }}
                    </span>
                <div>
                    @if(!$task->is_completed)
                        <a href="/completar/{{ $task->id }}">✅</a>
                    @endif
                    <a href="/borrar/{{ $task->id }}" class="btn-borrar">🗑️</a>
                </div>
            </li>
        @endforeach
    </ul>
</div>
</body>
</html>
