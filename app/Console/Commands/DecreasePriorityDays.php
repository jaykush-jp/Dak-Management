<?php

namespace App\Console\Commands;

use App\Models\Dak;
use Illuminate\Console\Command;

class DecreasePriorityDays extends Command
{
    protected $signature = 'app:decrease-priority-days';

    protected $description = 'Daily decrease priority_days by 1 for active (Pending/In Progress) daks';

    public function handle()
    {
        // ✅ '>' nahi, koi limit nahi - sirf active status wale
        $count = Dak::whereIn('status', ['Pending', 'In Progress'])
            ->whereNotNull('priority_days')
            ->decrement('priority_days', 1);

        $this->info("✅ Priority days decreased for {$count} active daks.");

        return Command::SUCCESS;
    }
}