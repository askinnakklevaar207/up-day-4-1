<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplicationController extends Controller
{
    public function create()
    {
        $courses = Course::all();
        return view('applications.create', compact('courses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'start_date' => 'required|date|after_or_equal:today',
            'payment_method' => 'required|in:Банковская карта,СБП,Безналичный расчет',
        ]);

        Application::create([
            'user_id' => Auth::id(),
            'course_id' => $request->course_id,
            'start_date' => $request->start_date,
            'payment_method' => $request->payment_method,
            'status' => 'Новая',
        ]);

        return redirect()->route('dashboard')->with('success', 'Заявка успешно отправлена на согласование.');
    }
}