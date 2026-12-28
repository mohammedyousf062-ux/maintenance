<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ExportController extends Controller
{
    public function history(Request $request)
    {
        abort_unless($request->user()->household_id, 403);

        // Includes deleted tasks, so no history is lost
        $rows = DB::table('completion_entries as c')
            ->join('tasks as t', 't.id', '=', 'c.task_id')
            ->join('users as u', 'u.id', '=', 'c.user_id')
            ->where('t.household_id', $request->user()->household_id)
            ->orderBy('c.done_on')->orderBy('c.id')
            ->get(['t.name as task', 't.category', 'c.done_on', 'u.name as member', 'c.cost', 'c.note']);

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // lets Excel read Arabic
            fputcsv($out, ['Task', 'Category', 'Date', 'Done by', 'Cost', 'Note'], ',', '"', '');
            foreach ($rows as $row) {
                // Stop spreadsheet programs running typed text as a formula
                $safe = array_map(
                    fn ($v) => preg_match('/^[=+\-@\t\r]/', (string) $v) ? "'".$v : $v,
                    (array) $row
                );
                fputcsv($out, $safe, ',', '"', '');
            }
            fclose($out);
        }, 'maintenance-history.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
