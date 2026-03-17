<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;

class TaskController extends Controller{
    public function crearTarea(Request $request){
        $request->validate(['titulo'=>'required|min:1| max:50']);
        $nuevaTarea = new Task();
        // Usamos input() para leer datos del formulario POST
        $nuevaTarea->title = $request->input('titulo');
        $nuevaTarea->save();

        return redirect('/tareas')-> with('status', 'Tarea creada con exito');// <--- REDIRECCIÓN
    }

    public function listaTareas(){
        $tareas = Task::all();
        return view('tareas', ['tasks' => $tareas]);
    }

    public function borrarTarea($id){
        //Buscamos la tarea por el id
        $tarea = Task::find($id);
        //Si existe la tarea la borramos
        if($tarea){
            $tarea->delete();
            //return "Tarea con id:" . $id . "borrada correctamente";
        }
        /*Si no existe lo notificamos
        return "Tarea con id:" . $id . " no existe"*/
        return redirect('/tareas')-> with('status', 'Tarea eliminada con exito');
    }
    /**********************************************************/
    //MANERA DINAMICA
    // Al poner (Task $tarea), Laravel busca el ID de la URL automáticamente
    public function eliminarTarea(Task $tarea)
    {
        $tarea->delete();
        //return "Tarea borrada automáticamente."
        return redirect('/tareas')-> with('status', 'Tarea eliminada con exito');
    }
    /**********************************************************/

    public function completarTarea($id){
        $tarea = Task::find($id);
        if($tarea){
            $tarea->is_completed = true;
            $tarea->save();
            //return "La tarea '{$tarea->title}' ha sido marcada como completada.";
        }
        //return "La tarea '{$tarea->title}' no existe"
        return redirect('/tareas')-> with('status', 'Tarea completada con exito');
    }



}
