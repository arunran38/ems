<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\attendance;
use App\Models\leave;
use Carbon\Carbon;

class MarkAbsentAttendance extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'attendance:mark-absent {date?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Mark employees as absent if they have not marked their attendance';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $date = $this->argument('date') ?: Carbon::today()->toDateString();
        $employees = User::where('role', 'employee')->get();

        $markedCount = 0;
        $absentCount = 0;
        $leaveCount = 0;

        foreach ($employees as $employee) {
            // Check if attendance already exists for this date
            $attendance = attendance::where('user_id', $employee->id)
                ->where('date', $date)
                ->first();

            if (!$attendance) {
                // Check if the employee has approved leave for this date
                $onLeave = leave::where('user_id', $employee->id)
                    ->where('status', 'approved')
                    ->whereDate('from_date', '<=', $date)
                    ->whereDate('to_date', '>=', $date)
                    ->exists();

                $status = $onLeave ? 'leave' : 'absent';

                attendance::create([
                    'user_id' => $employee->id,
                    'date' => $date,
                    'status' => $status,
                ]);

                if ($onLeave) {
                    $leaveCount++;
                } else {
                    $absentCount++;
                }
                $markedCount++;
            }
        }

        $this->info("Attendance marking completed for {$date}:");
        $this->info("- Total Marked: {$markedCount}");
        $this->info("- Absent: {$absentCount}");
        $this->info("- On Leave: {$leaveCount}");
    }
}
