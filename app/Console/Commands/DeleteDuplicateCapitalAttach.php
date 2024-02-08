<?php

namespace App\Console\Commands;

use App\Models\BudgetPeriod;
use App\Models\Capital;
use App\Models\CapitalAttach;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class DeleteDuplicateCapitalAttach extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'delete:duplicate-capital-attach';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Deleting duplicate capital attachments';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $capital_attach_valid_ids = BudgetPeriod::where('capital_attach_id', '!=', null)->pluck('capital_attach_id');
        CapitalAttach::whereNotIn('id', $capital_attach_valid_ids->toArray())->delete();
    }
}
