<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Console\View\Components\Alert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;

class ExportDatabaseController extends Controller
{
    public function export(){
        try {
            // start the backup process
            Artisan::call('backup:run --only-db --disable-notifications');
            $output = Artisan::output();
            // log the results
            Log::info("Backpack\BackupManager -- new backup started from admin interface \r\n".$output);
            // return the results as a response to the ajax call
            $path = storage_path('app/'.config('backup.backup.name').'/*'); // save in storage/app/Laravel-Admin
            $latest_ctime = 0;
            $latest_filename = '';
            $files = glob($path);
            foreach ($files as $file) {
                if (is_file($file) && filectime($file) > $latest_ctime) {
                    $latest_ctime = filectime($file);
                    $latest_filename = $file;
                }
            }
            return response()->download($latest_filename);
        } catch (Exception $e) {
            info($e);
            print_r($e->getMessage());
        }
    }
}
