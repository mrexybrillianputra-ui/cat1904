<?php
use Illuminate\Support\Facades\Route;
use App\Models\Quiz;
Route::get('/activities/{activity}/quizzes',function($activity){return Quiz::where('activity_id',$activity)->where('is_active',true)->get(['id','name','type']);});
