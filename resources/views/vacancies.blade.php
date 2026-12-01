@extends('layouts.app')


    <link rel="stylesheet" href="{{ asset('css/vacancies.css') }}">


@section('title', 'Вакансии | Ледовый дворец «Ижсталь»')

@section('content')
<section class="vacancies-page">
    <div class="container">
        
         
        <div class="page-title-block">
            <span class="section-label">КАРЬЕРА С НАМИ</span>
            <h1 class="page-title">Вакансии</h1>
            <p class="venue-name">Работай в команде лучших на главной ледовой арене Удмуртии!</p>
        </div>

         


         
        <div class="vacancies-list">
            @foreach($vacancies as $vacancy)
                <div class="vacancy-card" onclick="toggleVacancy(this)">
                    
                     
                    <div class="vacancy-header">
                        <div class="vacancy-header-left">
                            <h2 class="vacancy-title">{{ $vacancy['title'] }}</h2>
                            <div class="vacancy-meta">
                                <span>Опыт: {{ $vacancy['experience'] }}</span>
                                <span>{{ $vacancy['schedule'] }}</span>
                            </div>
                        </div>
                        <div class="vacancy-salary">{{ $vacancy['salary'] }}</div>
                    </div>

                     
                    <div class="vacancy-body">
                        @if(!empty($vacancy['duties']))
                            <div class="vacancy-section">
                                <h4>Обязанности:</h4>
                                <ul>
                                    @foreach($vacancy['duties'] as $duty)
                                        <li>{{ $duty }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if(!empty($vacancy['requirements']))
                            <div class="vacancy-section">
                                <h4>Требования:</h4>
                                <ul>
                                    @foreach($vacancy['requirements'] as $req)
                                        <li>{{ $req }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if(!empty($vacancy['conditions']))
                            <div class="vacancy-section">
                                <h4>Условия:</h4>
                                <ul>
                                    @foreach($vacancy['conditions'] as $cond)
                                        <li>{{ $cond }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="vacancy-footer">
                            <div class="vacancy-contact">
                                <strong>Контактная информация:</strong>
                                <span>{{ $vacancy['contact_name'] }}</span>
                                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $vacancy['contact_phone']) }}">{{ $vacancy['contact_phone'] }}</a>
                                <a href="mailto:{{ $vacancy['contact_email'] }}">{{ $vacancy['contact_email'] }}</a>
                            </div>
                            <button class="btn-apply" onclick="event.stopPropagation(); openResumeModal('{{ $vacancy['title'] }}')">
                                Отправить резюме
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        
        <div class="vacancy-hero">
            <img src="{{ asset('img/фото вакансии.png') }}" alt="Команда Ледового дворца">
        </div>
    </div>
</section>

 
<div class="modal-overlay" id="resumeModal">
    <div class="modal-content">
        <button class="modal-close" onclick="closeResumeModal()">&times;</button>
        <h2 class="modal-title">Отправить резюме</h2>
        
        <form action="{{ route('vacancies.send') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label>Ваше имя: <span class="required">*</span></label>
                <input type="text" name="name" required>
            </div>
            <div class="form-group">
                <label>Телефон: <span class="required">*</span></label>
                <input type="tel" name="phone" id="phone-input" required>
            </div>
            <div class="form-group">
                <label>E-mail:</label>
                <input type="email" name="email">
            </div>
            <div class="form-group">
                <label>Желаемая должность: <span class="required">*</span></label>
                <input type="text" name="position" id="position-input" required readonly>
            </div>
            <div class="form-group">
                <label>Дополнительная информация:</label>
                <textarea name="message" rows="3"></textarea>
            </div>
            <div class="form-group">
                <label>Файл с резюме: <span class="required">*</span></label>
                <input type="file" name="resume" accept=".pdf,.doc,.docx" required>
            </div>
            <div class="form-group checkbox-group">
                <input type="checkbox" id="agree" required>
                <label for="agree">Я согласен на обработку персональных данных</label>
            </div>
            <button type="submit" class="btn-submit">Отправить</button>
        </form>
    </div>
</div>

<script>
     
    function toggleVacancy(element) {
         
        if (event.target.closest('.btn-apply')) return;
        element.classList.toggle('open');
    }

     
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('resumeModal');
        const positionInput = document.getElementById('position-input');
        const phoneInput = document.getElementById('phone-input');

        window.openResumeModal = function(position) {
            if (positionInput) positionInput.value = position;
            if (modal) {
                modal.classList.add('active');
                document.body.style.overflow = 'hidden';
            }
        };

        window.closeResumeModal = function() {
            if (modal) {
                modal.classList.remove('active');
                document.body.style.overflow = '';
            }
        };

        if (modal) {
            modal.addEventListener('click', function(e) {
                if (e.target === this) window.closeResumeModal();
            });
        }

         
        if (phoneInput) {
            phoneInput.addEventListener('input', function() {
                let digits = this.value.replace(/\D/g, '');
                if (digits.startsWith('8')) digits = '7' + digits.slice(1);
                if (!digits.startsWith('7') && digits.length > 0) digits = '7' + digits;
                digits = digits.slice(0, 11);
                let formatted = '';
                if (digits.length > 0) {
                    formatted = '+7';
                    if (digits.length > 1) formatted += ' (' + digits.slice(1, 4);
                    if (digits.length >= 5) formatted += ') ' + digits.slice(4, 7);
                    if (digits.length >= 8) formatted += '-' + digits.slice(7, 9);
                    if (digits.length >= 10) formatted += '-' + digits.slice(9, 11);
                }
                this.value = formatted;
            });
        }
    });
</script>
@endsection