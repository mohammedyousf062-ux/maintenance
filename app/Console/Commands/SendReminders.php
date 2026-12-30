<?php

namespace App\Console\Commands;

use App\Models\Household;
use App\Models\Task;
use App\Services\PushSender;
use RuntimeException;
use Carbon\CarbonImmutable;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SendReminders extends Command
{
    protected $signature = 'reminders:send';
    protected $description = 'Send reminders for tasks that are due soon';

    public function handle(): int
    {
        $sent = $failed = 0;

        foreach (Household::with('members')->get() as $household) {
            $today = CarbonImmutable::now($household->timezone);

            foreach (Task::where('household_id', $household->id)->get() as $task) {
                // The assignee is reminded; an unassigned task reminds everyone
                $users = $household->members->filter(
                    fn ($u) => ! $task->assignee_id || $u->id === $task->assignee_id
                );

                foreach ($users as $user) {
                    $lead = DB::table('reminder_preferences')->where('user_id', $user->id)->value('lead_days') ?? 7;
                    if ($task->next_due_date > $today->addDays($lead)->toDateString()) {
                        continue;
                    }

                    // One record per task, member and due date prevents duplicates
                    $key = ['task_id' => $task->id, 'user_id' => $user->id, 'due_date' => $task->next_due_date];
                    DB::table('notifications')->insertOrIgnore($key + ['created_at' => now(), 'updated_at' => now()]);
                    if (DB::table('notifications')->where($key)->value('status') === 'sent') {
                        continue;
                    }

                    try {
                        $lang = $user->locale ?? 'en';
                        $text = __(':name is due on :date.', ['name' => $task->name, 'date' => $task->next_due_date], $lang);
                        $title = __('Reminder: :name', ['name' => $task->name], $lang);
                        $method = DB::table('reminder_preferences')->where('user_id', $user->id)->value('method') ?? 'email';
                        if ($method === 'browser') {
                            if (! app(PushSender::class)->send($user->id, $title, $text)) {
                                throw new RuntimeException("No browser accepted the reminder for user {$user->id}");
                            }
                        } else {
                            Mail::raw($text, fn ($m) => $m->to($user->email)->subject($title));
                        }
                        $status = 'sent';
                        $sent++;
                    } catch (Throwable $e) {
                        report($e);
                        $status = 'failed'; // tried again on the next run
                        $failed++;
                    }
                    DB::table('notifications')->where($key)->update(['status' => $status, 'updated_at' => now()]);
                }
            }
        }
        $this->info("Sent: $sent, failed: $failed");

        return self::SUCCESS;
    }
}
