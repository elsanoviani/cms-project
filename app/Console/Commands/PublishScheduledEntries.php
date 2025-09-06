<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Entry;
use Illuminate\Support\Carbon;

class PublishScheduledEntries extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'entries:publish-scheduled';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Publish scheduled entries whose publish_at <= now';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $affected = Entry::where('status','scheduled')
            ->whereNotNull('publish_at')
            ->where('publish_at','<=', Carbon::now())
            ->update(['status' => 'published']);

        $this->info("Published: {$affected}");
        return 0;
    }
}
