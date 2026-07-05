<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DailyLog;

class LogController extends Controller
{
    public function store(Request $request){
    
    $validatedData = $request->validate([
    "user_id" => "required|exists:users,id",
    "log_date" => "required|date",
    "cigarettes_smoked" => "required|integer|min:0",
    "mood" => "nullable|integer|min:1|max:5",
    "notes" => "nullable|string"
    ]);

    $newLog = DailyLog::create($validatedData);

    return response()->json([
        "message" => "Daily log created succesfully",
        "data" => $newLog
    ], 201);
    }

    public function index(){
        $AllLogs = DailyLog::all();

        return response()->json([
            "message" => "Daily logs showed succesfully",
            "data" => $AllLogs
        ]);
    }
}
