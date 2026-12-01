@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/schedule-page.css') }}">
@endpush

@section('title', 'Расписание | Ледовый дворец «Ижсталь»')

@section('content')
<section class="schedule-page">
    <div class="container">
        
         
        <div class="page-title-block">
            <span class="section-label">РАСПИСАНИЕ</span>
            <h1 class="page-title">План загрузки льда</h1>
            <p class="venue-name">Выберите объект и дату, чтобы увидеть актуальное расписание тренировок и массовых катаний.</p>
        </div>

         
        <div class="schedule-info-cards">
            <div class="info-card">
                <div class="info-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M2 12h20"></path></svg>
                </div>
                <div class="info-content">
                    <h3>Выберите объект</h3>
                    <p>В выпадающем списке выберите каток или зал, чтобы увидеть его расписание.</p>
                </div>
            </div>
            <div class="info-card">
                <div class="info-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                </div>
                <div class="info-content">
                    <h3>Выберите дату</h3>
                    <p>Кликните на нужный день в календаре, чтобы отфильтровать события.</p>
                </div>
            </div>

        </div>

         
<div class="schedule-block-wrapper" id="schedule-wrapper">
    @include('partials.events-block')
    


</div>


 
<div class="schedule-actions no-print">
    <a href="{{ route('contacts') }}" class="btn-pdf">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
        Задать вопрос
    </a>
</div>

    </div>
</section>

@endsection