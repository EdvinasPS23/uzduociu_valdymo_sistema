<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskApiController extends Controller
{
    /**
     * @OA\Get(
     *   path="/api/tasks",
     *   tags={"Tasks"},
     *   summary="Gauti visas užduotis",
     *   security={{"bearerAuth":{}}},
     *   @OA\Response(response=200, description="OK"),
     *   @OA\Response(response=401, description="Unauthenticated")
     * )
     */
    public function index()
    {
        return response()->json(
            Task::with(['comments', 'creator', 'assignee'])->get(),
            200
        );
    }

    /**
     * @OA\Post(
     *   path="/api/tasks",
     *   tags={"Tasks"},
     *   summary="Sukurti užduotį",
     *   security={{"bearerAuth":{}}},
     *   @OA\RequestBody(
     *     required=true,
     *     @OA\JsonContent(
     *       required={"title"},
     *       @OA\Property(property="title", type="string", example="API task"),
     *       @OA\Property(property="description", type="string", example="Aprašymas"),
     *       @OA\Property(property="priority", type="integer", example=2),
     *       @OA\Property(property="status", type="string", example="todo")
     *     )
     *   ),
     *   @OA\Response(response=201, description="Created"),
     *   @OA\Response(response=401, description="Unauthenticated"),
     *   @OA\Response(response=422, description="Validation error")
     * )
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'assignee_id' => 'nullable|exists:users,id',
            'due_date' => 'nullable|date',
            'priority' => 'nullable|integer|in:1,2,3,4',
            'status' => 'nullable|in:todo,doing,done',
        ]);

        $validated['creator_id'] = $request->user()->id;

        $task = Task::create($validated);

        return response()->json($task, 201);
    }

    /**
     * @OA\Get(
     *   path="/api/tasks/{task}",
     *   tags={"Tasks"},
     *   summary="Gauti vieną užduotį",
     *   security={{"bearerAuth":{}}},
     *   @OA\Parameter(
     *     name="task",
     *     in="path",
     *     required=true,
     *     @OA\Schema(type="integer")
     *   ),
     *   @OA\Response(response=200, description="OK"),
     *   @OA\Response(response=401, description="Unauthenticated"),
     *   @OA\Response(response=404, description="Not found")
     * )
     */
    public function show(Task $task)
    {
        $this->authorize('view', $task);

        return response()->json(
            $task->load(['comments', 'creator', 'assignee']),
            200
        );
    }

    /**
     * @OA\Put(
     *   path="/api/tasks/{task}",
     *   tags={"Tasks"},
     *   summary="Atnaujinti užduotį",
     *   security={{"bearerAuth":{}}},
     *   @OA\Parameter(
     *     name="task",
     *     in="path",
     *     required=true,
     *     @OA\Schema(type="integer")
     *   ),
     *   @OA\RequestBody(
     *     required=false,
     *     @OA\JsonContent(
     *       @OA\Property(property="title", type="string", example="New title"),
     *       @OA\Property(property="description", type="string", example="New desc"),
     *       @OA\Property(property="priority", type="integer", example=3),
     *       @OA\Property(property="status", type="string", example="doing")
     *     )
     *   ),
     *   @OA\Response(response=200, description="OK"),
     *   @OA\Response(response=401, description="Unauthenticated"),
     *   @OA\Response(response=403, description="Forbidden")
     * )
     */
    public function update(Request $request, Task $task)
    {
        $this->authorize('update', $task);

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'assignee_id' => 'nullable|exists:users,id',
            'due_date' => 'nullable|date',
            'priority' => 'nullable|integer|in:1,2,3,4',
            'status' => 'nullable|in:todo,doing,done',
        ]);

        $task->update($validated);

        return response()->json($task, 200);
    }

    /**
     * @OA\Delete(
     *   path="/api/tasks/{task}",
     *   tags={"Tasks"},
     *   summary="Ištrinti užduotį",
     *   security={{"bearerAuth":{}}},
     *   @OA\Parameter(
     *     name="task",
     *     in="path",
     *     required=true,
     *     @OA\Schema(type="integer")
     *   ),
     *   @OA\Response(response=204, description="No Content"),
     *   @OA\Response(response=401, description="Unauthenticated"),
     *   @OA\Response(response=403, description="Forbidden")
     * )
     */
    public function destroy(Task $task)
    {
        $this->authorize('delete', $task);

        $task->delete();

        return response()->json(null, 204);
    }

    /**
     * @OA\Get(
     *   path="/api/tasks-export/xml",
     *   tags={"Tasks"},
     *   summary="XML eksportas",
     *   security={{"bearerAuth":{}}},
     *   @OA\Response(response=200, description="OK (application/xml)"),
     *   @OA\Response(response=401, description="Unauthenticated")
     * )
     */
    public function exportXml()
    {
        $tasks = Task::all();

        $xml = new \SimpleXMLElement('<tasks/>');

        foreach ($tasks as $task) {
            $taskNode = $xml->addChild('task');
            $taskNode->addChild('id', $task->id);
            $taskNode->addChild('title', $task->title);
            $taskNode->addChild('description', $task->description ?? '');
            $taskNode->addChild('status', $task->status ?? '');
            $taskNode->addChild('priority', $task->priority ?? '');
            $taskNode->addChild('due_date', $task->due_date ?? '');
        }

        return response($xml->asXML(), 200)
            ->header('Content-Type', 'application/xml');
    }
}
