<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Užduočių sąrašas + Kanban
     */
    public function index(Request $request)
    {
        $query = Task::with(['creator', 'assignee'])
            ->orderByDesc('created_at');

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('title', 'like', "%$q%")
                    ->orWhere('description', 'like', "%$q%");
            });
        }

        if ($request->filled('assignee_id')) {
            $query->where('assignee_id', $request->assignee_id);
        }

        if ($request->boolean('my')) {
            $query->where('assignee_id', $request->user()->id);
        }

        $tasks = $query->get();

        $columns = [ //PASKIRSTYMAS Į KANBAN STULPELIUS
            'todo' => $tasks->where('status', 'todo'),
            'doing' => $tasks->where('status', 'doing'),
            'done' => $tasks->where('status', 'done'),
        ];

        $users = User::orderBy('name')->get();

        return view('tasks.index', compact('columns', 'users'));
    }

    /**
     *  UŽDUOTIES DETALĖS (REIKALINGA KOMENTARAMS)
     */
    public function show(Task $task)
    {
        $task->load(['creator', 'assignee', 'comments.user']);
        $users = User::orderBy('name')->get();

        return view('tasks.show', compact('task', 'users'));
    }

    /**
     * Naujos užduoties sukūrimas
     */
    public function store(Request $request)
    {
        $data = $request->validate([ //patikrina (validuoja) duomenis
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'assignee_id' => ['nullable', 'exists:users,id'],
            'due_date' => ['nullable', 'date'],
            'priority' => ['nullable', 'integer', 'in:1,2,3,4'],
        ]);

        Task::create([ //sukuria naują užduotį duomenų bazėje
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'creator_id' => $request->user()->id,
            'assignee_id' => $data['assignee_id'] ?? null,
            'due_date' => $data['due_date'] ?? null,
            'priority' => $data['priority'] ?? 2,
            'status' => 'todo',
        ]);

        return redirect()->route('tasks.index');
    }

    /**
     * Statuso keitimas (todo / doing / done)
     */
    public function updateStatus(Request $request, Task $task)
    {
        $data = $request->validate([
            'status' => ['required', 'in:todo,doing,done'],
        ]);

        $task->status = $data['status'];
        $task->completed_at = $data['status'] === 'done' ? now() : null;
        $task->save();

        return back();
    }

    /**
     * Užduoties redagavimas
     */
    public function update(Request $request, Task $task)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'assignee_id' => ['nullable', 'exists:users,id'],
            'due_date' => ['nullable', 'date'],
            'priority' => ['required', 'integer', 'in:1,2,3,4'],
            'status' => ['required', 'in:todo,doing,done'],
        ]);

        $task->update($data);

        $task->completed_at = $data['status'] === 'done' ? now() : null;
        $task->save();

        return back();
    }

    /**
     * Užduoties trynimas (soft delete)
     */
    public function destroy(Task $task)
    {
        $task->delete();
        return back();
    }

    /**
     *  KOMENTARO PRIDĖJIMAS
     */
    public function storeComment(Request $request, Task $task)
    {
        $data = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
        ]);

        $task->comments()->create([
            'body' => $data['body'],
            'user_id' => $request->user()->id,
        ]);

        return back();
    }
}
