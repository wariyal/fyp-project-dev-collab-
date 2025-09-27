<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Task;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class CheckTaskDeadlines extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tasks:check-deadlines';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send warning, missed deadline, or completed task emails';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $now = Carbon::now();

        // 1. ⚠️ Send Warning (1 hour before deadline)
        $warningTime = $now->copy()->addHour();
        $warningTasks = Task::where('status', 'pending')
            ->whereBetween('deadline', [$now, $warningTime])
            ->get();

        foreach ($warningTasks as $task) {
            foreach ($task->team->members as $user) {
                Mail::send('owner.mail.task-warning', ['task' => $task, 'user' => $user], function ($message) use ($user) {
                    $message->to($user->email);
                    $message->subject('⚠️ 1 Hour Left to Complete Your Task');
                });
            }
        }

        // 2. ❗ Deadline Missed
        $missedTasks = Task::where('status', 'pending')
            ->where('deadline', '<', $now)
            ->get();

        foreach ($missedTasks as $task) {
            $task->update(['status' => 'overdue']);
            foreach ($task->team->members as $user) {
                Mail::send('owner.mail.task-deadline', ['task' => $task, 'user' => $user], function ($message) use ($user) {
                    $message->to($user->email);
                    $message->subject('❗ Task Deadline Missed');
                });
            }
        }
        // 3. ✅ Task Completed
        $completedTasks = Task::where('status', 'completed')
            ->where('deadline', '<=', $now)
            ->get();
        foreach ($completedTasks as $task) {
            foreach ($task->team->members as $user) {
                Mail::send('owner.mail.task-completed', ['task' => $task, 'user' => $user], function ($message) use ($user) {
                    $message->to($user->email);
                    $message->subject('✅ Task Completed');
                });
            }
        }
    }
}