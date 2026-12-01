@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/documents.css') }}">
@endpush

@section('content')
<section class="documents-page">
    <div class="container">
        
         
        <div class="page-title-block">
            <span class="section-label">ОФИЦИАЛЬНАЯ ИНФОРМАЦИЯ</span>
            <h1 class="page-title">Документы</h1>
            <p class="venue-name">Нормативные акты, положения и правила автономного учреждения Удмуртской Республики «Ледовый дворец „Ижсталь“».</p>
        </div>

         
        <div class="filters-bar">
            <form method="GET" action="{{ route('documents.index') }}" class="filters-form" id="filterForm">
                
                 
                <div class="search-box">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                    <input type="text" name="search" placeholder="Поиск по названию документа..." value="{{ request('search') }}">
                </div>

                 
                <div class="custom-select-container" id="categorySelect">
                    <input type="hidden" name="category" id="categoryInput" value="{{ request('category', 'all') }}">
                    
                    <button type="button" class="custom-select-btn">
                        <div class="select-content">
                            <span class="select-label">Категория</span>
                            <span class="select-value">
                                {{ request('category') && request('category') != 'all' ? request('category') : 'Все документы' }}
                            </span>
                        </div>
                        <svg class="select-arrow" width="12" height="8" viewBox="0 0 12 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M1 1.5L6 6.5L11 1.5" stroke="#0C2844" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                    
                    <div class="custom-select-menu">
                        <a href="#" class="custom-select-item {{ request('category') == 'all' || !request('category') ? 'active' : '' }}" data-value="all">
                            Все документы
                            
                        </a>
                        @foreach($categories as $cat)
                            <a href="#" class="custom-select-item {{ request('category') == $cat ? 'active' : '' }}" data-value="{{ $cat }}">
                                {{ $cat }}
                                
                            </a>
                        @endforeach
                    </div>
                </div>
            </form>
        </div>

         
       <div class="documents-list">
    @forelse($documents as $doc)
         
        <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank" class="document-card" style="text-decoration: none; color: inherit; display: flex;">
            <div class="doc-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
            </div>
            <h3 class="doc-title">{{ $doc->title }}</h3>
            <div class="doc-meta">
                <span class="doc-date">Обновлено {{ \Carbon\Carbon::parse($doc->updated_at_custom)->translatedFormat('d.m.Y') }}</span>
                
                 
                <span class="doc-download">
                    Скачать PDF
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                </span>
            </div>
        </a>
    @empty
        <p style="text-align: center; color: #64758C;">Документы не найдены.</p>
    @endforelse
</div>

    </div>

     
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const container = document.getElementById('categorySelect');
        const form = document.getElementById('filterForm');
        
        if (!container) return;

        const btn = container.querySelector('.custom-select-btn');
        const items = container.querySelectorAll('.custom-select-item');
        const valueDisplay = container.querySelector('.select-value');
        const hiddenInput = document.getElementById('categoryInput');

         
        btn.addEventListener('click', function(e) {
            e.stopPropagation();
            container.classList.toggle('open');
        });

         
        items.forEach(item => {
            item.addEventListener('click', function(e) {
                e.preventDefault();  
                
                 
                valueDisplay.textContent = this.getAttribute('data-value') === 'all' ? 'Все документы' : this.getAttribute('data-value');
                
                 
                hiddenInput.value = this.getAttribute('data-value');
                
                 
                container.classList.remove('open');
                
                 
                form.submit(); 
            });
        });

         
        document.addEventListener('click', function(e) {
            if (!container.contains(e.target)) {
                container.classList.remove('open');
            }
        });
    });
    </script>
</section>
@endsection