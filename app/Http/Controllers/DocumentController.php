<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{public function index(Request $request)
{
    $query = Document::query();

     
    if ($request->has('category') && $request->category != 'all') {
        $query->where('category', $request->category);
    }

     
    if ($request->has('subcategory') && $request->subcategory != '') {
        $query->where('subcategory', $request->subcategory);
    }

     
    if ($request->has('search') && $request->search != '') {
        $query->where('title', 'like', '%' . $request->search . '%');
    }

    $documents = $query->orderBy('updated_at_custom', 'desc')->get();
    $categories = Document::select('category')->distinct()->pluck('category');

    return view('documents.index', compact('documents', 'categories'));
}

    
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string',
            'file' => 'required|mimes:pdf|max:10240', 
        ]);

        $path = $request->file('file')->store('documents', 'public');

        Document::create([
            'title' => $request->title,
            'category' => $request->category,
            'file_path' => $path,
            'updated_at_custom' => now(),
        ]);

        return back()->with('success', 'Документ загружен!');
    }
}