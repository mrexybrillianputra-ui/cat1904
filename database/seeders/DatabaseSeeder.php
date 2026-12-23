<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Activity;
use Illuminate\Support\Facades\Hash;
class DatabaseSeeder extends Seeder {
 public function run():void {
  User::firstOrCreate(['username'=>'admin'],['name'=>'Administrator','password'=>Hash::make('password'),'role'=>'admin','is_active'=>true]);
  Activity::firstOrCreate(['access_code'=>'DEMO1904'],['name'=>'Kegiatan Demo CAT 1904','description'=>'Kegiatan contoh untuk uji coba','is_active'=>true]);
 }
}
