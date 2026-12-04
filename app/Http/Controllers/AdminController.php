<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $applications = Application::with(['user', 'course'])->latest()->get();
        return view('admin.index', compact('applications'));
    }

    public function updateStatus(Request $request, Application $application)
    {
        $request->validate([
            'status' => 'required|in:Новая,Идет обучение,Обучение завершено',
        ]);

        $application->update(['status' => $request->status]);

        return back()->with('success', 'Статус заявки изменён.');
    }
}