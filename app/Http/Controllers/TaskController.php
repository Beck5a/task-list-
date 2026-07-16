<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
      // Get all tasks ordered, flase is default for archived, so we only want to show unarchived tasks
    $tasks = Task::where('archived', false)->orderBy('priority')->get();

    // Send the tasks to the page
    return view('tasks.index',  [
        'tasks' => $tasks]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //stores the task in the database

//  user entered a task name required validation
    $request->validate([
        'name' => 'required'
    ]);

   // create a new task instance
    $task = new Task();

    $task->name = $request->name;
// Give it the next priority number make sure its not archived 
   $task->priority = Task::where('archived', false)->count() + 1;
// Save it to the database
    $task->save();
// redirect to the home page
    return redirect('/');

    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
     public function edit(Task $task)
    {
        return view('tasks.edit',  [
        'task' => $task]);
    }       

    /**
     * Update the specified resource in storage.
     */
  
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        //
    }

    public function archive(Task $task)
{
    $task->archived = true;
    $task->save();

    return redirect('/');
}
  public function update(Request $request, Task $task)
{
    $request->validate([
        'name' => 'required'
    ]);

    $task->name = $request->name;
    $task->save();

  return redirect()->route('tasks.index');
}     
public function reorder(Request $request)
{
    $taskIds = json_decode($request->tasks);

    foreach ($taskIds as $index => $taskId)
    {
        $task = Task::find($taskId);

        if ($task)
        {
            $task->priority = $index + 1;
            $task->save();
        }
    }

    return redirect()->route('tasks.index');
}
}
