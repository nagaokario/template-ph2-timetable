<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class TimetableController extends Controller
{
    public function index()
    {
        // sql/w01.sql の「区画1：月曜日の授業」と「区画2：必修科目」の SQL を入れています
        $mondayCourses = DB::select('
        SELECT period, name, teacher, room
        FROM courses
        WHERE day = 1
        ORDER BY period ASC'
            );
        $requiredCourses = DB::select('
        SELECT name, credits
        FROM courses
        WHERE required = true
        ORDER BY code ASC');

        return view('timetable', [
            'mondayCourses' => $mondayCourses,
            'requiredCourses' => $requiredCourses,
        ]);
    }
}