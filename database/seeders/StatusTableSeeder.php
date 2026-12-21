<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Status;
use Carbon\Carbon;

class StatusTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
         if (!Status::where('type','active')->exists()) {

            $status = new Status();
            $status->id = 1;
            $status->title = "Active";
            $status->type = 'active';
            $status->colour_code ='#0eda4bff';
            $status->created_at = Carbon::now();
            $status->save();
        }
        if (!Status::where('type','inactive')->exists()) {
            $status = new Status();
            $status->id = 2;
            $status->title = "In Active";
            $status->type = 'inactive';
            $status->colour_code ='#860000ff';
            $status->created_at = Carbon::now();
            $status->save();
        }
    }
}
