<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        return view('contacts');
    }

     
    public function send(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'contact' => ['required', function ($attribute, $value, $fail) {
                if (filter_var($value, FILTER_VALIDATE_EMAIL)) return;
                $digits = preg_replace('/\D/', '', $value);
                if (strlen($digits) !== 11 || !str_starts_with($digits, '7')) {
                    $fail('Введите корректный телефон (11 цифр) или email.');
                }
            }],
            'subject' => 'required|string',
            'message' => 'required|string',
        ]);

        ContactMessage::create([
            'name' => $request->name,
            'contact' => $request->contact,
            'subject' => $request->subject,
            'message' => $request->message,
        ]);

        return back()->with('success', 'Сообщение отправлено! Мы свяжемся с вами в ближайшее время.');
    }

     
public function sendBooking(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'contact' => ['required', function ($attribute, $value, $fail) {
            if (filter_var($value, FILTER_VALIDATE_EMAIL)) return;
            $digits = preg_replace('/\D/', '', $value);
            if (strlen($digits) !== 11 || !str_starts_with($digits, '7')) {
                $fail('Введите корректный телефон (11 цифр) или email.');
            }
        }],
        'venue_name' => 'required|string',
        'booking_date' => 'nullable|string',
        'booking_time' => 'nullable|string',
        'message' => 'nullable|string',
    ]);

    $finalMessage = "Зал: " . $request->venue_name . "\n";
    if ($request->booking_date) $finalMessage .= "Дата: " . $request->booking_date . "\n";
    if ($request->booking_time) $finalMessage .= "Время: " . $request->booking_time . "\n";
    if ($request->message) $finalMessage .= "Комментарий: " . $request->message;

    ContactMessage::create([
        'name' => $request->name,
        'contact' => $request->contact,
        'subject' => 'Аренда зала',
        'message' => $finalMessage,
    ]);

    return back()->with('success', 'Заявка на бронирование отправлена!');
}
}