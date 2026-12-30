<?php

namespace App\Http\Controllers;

use App\Models\Household;
use App\Models\Task;
use App\Services\DueDate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TaskController extends Controller
{
    private const CATEGORIES = ['home', 'car', 'appliances', 'garden', 'other'];

    public function index(Request $request)
    {
        if (! $request->user()->household_id) {
            return redirect()->route('household.show');
        }
        $today = $this->today($request);
        $category = $request->query('category');

        $groups = Task::with('assignee')
            ->where('household_id', $request->user()->household_id)
            ->when(in_array($category, self::CATEGORIES, true), fn ($q) => $q->where('category', $category))
            ->orderBy('next_due_date')
            ->get()
            ->groupBy(fn ($task) => DueDate::status($task->next_due_date, $today));

        return view('dashboard', ['groups' => $groups, 'categories' => self::CATEGORIES, 'category' => $category]);
    }

    public function create(Request $request)
    {
        $template = DB::table('starter_templates')->find($request->integer('template'));
        $task = new Task($template ? [
            'name' => __($template->name),
            'category' => $template->category,
            'interval_value' => $template->interval_value,
            'interval_type' => $template->interval_type,
        ] : []);

        return $this->form($request, $task);
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->household_id, 403);
        Task::create($this->data($request) + ['household_id' => $request->user()->household_id]);

        return redirect()->route('dashboard');
    }

    public function edit(Request $request, Task $task)
    {
        $this->own($request, $task);

        return $this->form($request, $task);
    }

    public function update(Request $request, Task $task)
    {
        $this->own($request, $task);
        $task->update($this->data($request));

        return redirect()->route('dashboard');
    }

    public function destroy(Request $request, Task $task)
    {
        $this->own($request, $task);
        $task->delete();

        return redirect()->route('dashboard');
    }

    private function own(Request $request, Task $task): void
    {
        abort_unless($task->household_id === $request->user()->household_id, 404);
    }

    private function form(Request $request, Task $task)
    {
        $household = Household::with('members')->findOrFail($request->user()->household_id);

        return view('tasks.form', [
            'task' => $task,
            'members' => $household->members,
            'categories' => self::CATEGORIES,
            'today' => $this->today($request),
            'templates' => DB::table('starter_templates')->orderBy('name')->get(),
        ]);
    }

    private function today(Request $request): string
    {
        return now(Household::findOrFail($request->user()->household_id)->timezone)->toDateString();
    }

    private function data(Request $request): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'category' => ['required', Rule::in(self::CATEGORIES)],
            'interval_value' => 'required|integer|min:1|max:1000',
            'interval_type' => 'required|in:days,weeks,months',
            'last_done_date' => 'required|date_format:Y-m-d|before_or_equal:'.$this->today($request),
            'assignee_id' => ['nullable', Rule::exists('users', 'id')->where('household_id', $request->user()->household_id)],
        ]);
        $data['next_due_date'] = DueDate::next($data['last_done_date'], (int) $data['interval_value'], $data['interval_type']);

        return $data;
    }
}
