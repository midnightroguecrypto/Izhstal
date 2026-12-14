<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class AdminRequestController extends Controller
{
public function index(Request $request)
{
    $status = $request->input('status', 'all');
    $subject = $request->input('subject', 'all');
    
    $query = ContactMessage::orderBy('created_at', 'desc');
    
    // Фильтр по статусу (теперь есть 'new')
    if ($status !== 'all') {
        $query->where('status', $status);
    }
    
    // Фильтр по теме (исключаем "Все типы обращений" из базы)
    if ($subject !== 'all' && $subject !== 'Все типы обращений') {
        $query->where('subject', $subject);
    }
    
    $requests = $query->paginate(20)->appends($request->query());
    
    // Для селекта тем
    $subjects = ContactMessage::select('subject')->distinct()->pluck('subject');
    
    return view('admin.requests', compact('requests', 'status', 'subject', 'subjects'));
}
    public function updateStatus(Request $request, ContactMessage $requestModel)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,rejected',
        ]);
        
        $requestModel->update(['status' => $validated['status']]);
        return back()->with('success', 'Статус обновлён');
    }
    
    public function destroy(ContactMessage $requestModel)
    {
        $requestModel->delete();
        return back()->with('success', 'Заявка удалена');
    }
}