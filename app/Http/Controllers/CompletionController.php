<?php

namespace App\Http\Controllers;

use App\Models\CompletionEntry;
use App\Models\Household;
use App\Models\Task;
use App\Services\DueDate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CompletionController extends Controller
{
    public function index(Request $request, Task $task)
    {
        $this->own($request, $task);
        $entries = CompletionEntry::with('user')->where('task_id', $task->id)
            ->orderByDesc('done_on')->orderByDesc('id')->get();

        return view('tasks.history', ['task' => $task, 'entries' => $entries]);
    }

    public function store(Request $request, Task $task)
    {
        $this->own($request, $task);
        $today = now(Household::findOrFail($task->household_id)->timezone)->toDateString();
        $data = $request->validate([
            'done_on' => 'required|date_format:Y-m-d|before_or_equal:'.$today,
            'cost' => 'nullable|numeric|min:0|max:99999999',
            'note' => 'nullable|string|max:1000',
        ]);

        // Both changes are saved, or neither is
        DB::transaction(function () use ($request, $task, $data) {
            $locked = Task::lockForUpdate()->findOrFail($task->id);
            CompletionEntry::create($data + ['task_id' => $locked->id, 'user_id' => $request->user()->id]);

            // An older date is logged but never moves the task backwards
            if ($data['done_on'] >= $locked->last_done_date) {
                $locked->update([
                    'last_done_date' => $data['done_on'],
                    'next_due_date' => DueDate::next($data['done_on'], (int) $locked->interval_value, $locked->interval_type),
                ]);
            }
        });

        return redirect()->route('dashboard');
    }

    private function own(Request $request, Task $task): void
    {
        abort_unless($task->household_id === $request->user()->household_id, 404);
    }
}
