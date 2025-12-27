<?php

namespace App\Http\Controllers\Task;

use App\Http\Controllers\Controller;
use App\Http\Resources\TaskResource;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Task;

class TaskController extends Controller
{

 public function index(Request $request)
{


    $request->validate([
        'filter' => 'nullable|in:today,upcoming,completed,inbox',
        'search' => 'nullable|string|max:255',
    ]);

     $query = Task::where('user_id', Auth::id());

    if ($request->filled('filter')) {
        switch ($request->filter) {

            case 'today':
                $query->whereDate('due_date', now())
                      ->orderBy('created_at', 'desc');
                break;

            case 'upcoming':
                $query->whereDate('due_date', '>', now())
                      ->orderBy('due_date', 'asc');
                break;

            case 'completed':
                $query->where('is_completed', true)
                      ->orderBy('created_at', 'desc');
                break;

            case 'inbox':
                $query->where('is_completed', false)
                      ->orderBy('created_at', 'desc');
                break;
        }
    }

      /* ---------- SEARCH ---------- */
    if ($request->filled('search')) {
        $search = $request->search;

        $query->where(function ($q) use ($search) {
            $q->where('title', 'LIKE', "%{$search}%")
              ->orWhere('description', 'LIKE', "%{$search}%");
        });
    }

    return TaskResource::collection(
        $query->get()
    );
}

   


    public function store(Request $request)
    {
        
        $validated = $request->validate([
        'title'=> 'required|string|max:255',
        'description'=> 'nullable|string',
        'is_completed'=> 'boolean',
        'due_date'=> 'nullable|date',
        'due_time'=> 'nullable|date_format:H:i', 
        'priority'=> 'integer|in:1,2,3',
        'is_recurring'=> 'boolean',
        'repeat_type'=> 'nullable|in:daily,weekly,monthly',
        'next_due_date'=> 'nullable|date|after_or_equal:due_date',
        'repeat_end_date'=> 'nullable|date|after:next_due_date',
      
        ]);

      
        
        $task = Task::create(array_merge($validated, ['user_id' => Auth::id()]));

        
        return response()->json([
            'message' => 'Task created successfully',
            'task' => new TaskResource($task)
        ], 201);
    }


    public function show(Request $request, $id)
    {
    }
    
    
    public function update(Request $request, string $id)
    {
        $task = Task::where('user_id', Auth::id())->findOrFail($id);

        $validated = $request->validate([
        'title'           => 'sometimes|required|string|max:255',
        'description'     => 'nullable|string',
        'is_completed'    => 'sometimes|boolean',
        'due_date'        => 'nullable|date',
        'due_time'        => 'nullable|date_format:H:i', 
        'priority'        => 'integer|in:1,2,3',
        'is_recurring'    => 'sometimes|boolean',
        'repeat_type'     => 'nullable|in:daily,weekly,monthly',
        'next_due_date'   => 'nullable|date|after_or_equal:due_date',
        'repeat_end_date' => 'nullable|date|after:next_due_date',
     
    ]);

   
    $task->update($validated);

    return response()->json([
        'message' => 'Task updated successfully',
        'task' => new TaskResource($task),
    ]);

        
    }


    public function destroy(string $id)
    {
        $task = Task::where('user_id', Auth::id())->findOrFail($id);
        $task->delete();

        return response()->json(['message' => 'Task deleted successfully']);
    }


}

