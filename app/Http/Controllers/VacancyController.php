<?php

namespace App\Http\Controllers;

use App\Models\Vacancy;
use Illuminate\Http\Request;

class VacancyController extends Controller
{
    public function index()
    {
         
        $vacancies = Vacancy::all();

        return view('vacancies', compact('vacancies'));
    }

    public function sendResume(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string',
            'email' => 'required|email',
            'position' => 'required|string',
            'message' => 'nullable|string',
            'resume' => 'required|mimes:pdf,doc,docx|max:5120',
        ]);

        $path = $request->file('resume')->store('resumes', 'public');

         
         

        return back()->with('success', 'Резюме отправлено! Мы свяжемся с вами.');
    }
}