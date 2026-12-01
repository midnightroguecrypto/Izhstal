@extends('layouts.app')


   


@section('content')
<section class="contacts-page">
    <div class="container">
        
        <div class="page-title-block">
            <span class="section-label">МЫ ВСЕГДА НА СВЯЗИ</span>
            <h1 class="page-title">Контакты</h1>
            <p class="venue-name">Свяжитесь с нами по любым вопросам или посетите наш ледовый дворец.</p>
        </div>

        <div class="contacts-grid">
             
            <div class="contacts-left">
                
                 
                <div class="info-card">
                    <div class="info-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                    </div>
                    <div class="info-text">
                        <span class="info-label">Телефон</span>
                        <a href="tel:+73412205720" class="info-value">8 (3412) 57-20-51</a>
                        <span class="info-desc">Ежедневно с 9:00 до 21:00</span>
                    </div>
                </div>

                 
                <div class="info-card">
                    <div class="info-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                    </div>
                    <div class="info-text">
                        <span class="info-label">Электронная почта</span>
                        <a href="mailto:mail@izhstal.udm.ru" class="info-value">mail@izhstal.udm.ru</a>
                    </div>
                </div>

                 
                <div class="info-card">
                    <div class="info-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                    </div>
                    <div class="info-text">
                        <span class="info-label">Адрес</span>
                        <span class="info-value">г. Ижевск, ул. Удмуртская, 222А</span>
                        <span class="info-desc">КК «Олимпиец»</span>
                    </div>
                </div>

                 
                <div class="info-card requisites">
                    <h3 class="card-title">Реквизиты</h3>
                    <p class="card-subtitle">Для юридических лиц</p>
                    <div class="requisite-row">
                        <span>Организация</span>
                        <strong>АУ УР «Ледовый дворец»</strong>
                    </div>
                    <div class="requisite-row">
                        <span>ИНН</span>
                        <strong>1830 000 000</strong>
                    </div>
                    <div class="requisite-row">
                        <span>КПП</span>
                        <strong>183 001 001</strong>
                    </div>
                    <div class="requisite-row">
                        <span>ОГРН</span>
                        <strong>1 021 800 000 000</strong>
                    </div>
                </div>

                 
                <div class="info-card socials-card">
                    <h3 class="card-title">Мы в социальных сетях</h3>
                    <div class="socials-list">
                        <a href="#" class="social-btn">
                        <img src="{{ asset('img/Background (1).svg') }}" alt="ВКонтакте" >
                            ВКонтакте
                        </a>
                        <a href="#" class="social-btn">
                            <img src="{{ asset('img/Background.svg') }}" alt="Телеграмм" >
                            Telegram
                        </a>
                    </div>
                </div>

            </div>

             
            <div class="contacts-right">
                <div class="form-card">
                    <h2 class="form-title">Напишите нам</h2>
                    <p class="form-subtitle">Ответим в течение рабочего дня.</p>

                    @if(session('success'))
                        <div class="alert-success">{{ session('success') }}</div>
                    @endif
                    @if($errors->any())
    <div style="background: #FFE0E0; color: #D72C16; padding: 12px; border-radius: 8px; margin-bottom: 20px;">
        <ul style="margin: 0; padding-left: 20px;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

                    <form action="{{ route('contacts.send') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label>Ваше имя</label>
                            <input type="text" name="name" placeholder="Иван Иванов" required>
                        </div>
        <div class="form-group">
    <label>Ваш телефон</label>
    <input 
        type="tel" 
        name="contact" 
        id="contact-input"
        placeholder="+7 (___) ___-__-__" 
        value="{{ old('contact') }}"
        required
    >
    @error('contact')
        <span style="color: #D72C16; font-size: 12px;">{{ $message }}</span>
    @enderror
</div>
<div class="form-group">
                            <label>Тема обращения</label>
                            
                             
                            <div class="custom-select-container" id="subjectSelect">
                                <button type="button" class="custom-select-btn">
                                    <div class="select-content">
                                        <span class="select-label">Категория</span>
                                        <span class="select-value">Аренда льда</span>
                                    </div>
                                    <svg class="select-arrow" width="12" height="8" viewBox="0 0 12 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1 1.5L6 6.5L11 1.5" stroke="#0C2844" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </button>
                                
                                <div class="custom-select-menu">
                                     
                                    <input type="hidden" name="subject" id="subject-input" value="Аренда льда">
                                    
                                    <a href="#" class="custom-select-item active" data-value="Аренда льда">
                                        Аренда льда
                                        
                                    </a>
                                    <a href="#" class="custom-select-item" data-value="Вопрос по расписанию">
                                        Вопрос по расписанию
                                    </a>
                                    <a href="#" class="custom-select-item" data-value="Сотрудничество">
                                        Сотрудничество
                                    </a>
                                    <a href="#" class="custom-select-item" data-value="Другое">
                                        Другое
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Ваше сообщение</label>
                            <textarea name="message" rows="4" placeholder="Расскажите, чем мы можем помочь" required></textarea>
                        </div>
                        <button type="submit" class="btn-submit">Отправить сообщение</button>
                        <p class="form-privacy">Нажимая кнопку, вы соглашаетесь с <a href="#">политикой обработки персональных данных</a></p>
                    </form>
                </div>
            </div>
        </div>

         
        <div class="map-container">
 <iframe id="map_218469202" frameborder="0" width="100%" height="600px" src="https://makemap.2gis.ru/widget?data=eJw1j0FPwzAMhf-LOa6a0nRps94GEgM0oe6EBtqhag0EpXWVeoJR7b_jtswn671n-_MAFGoMWG-RGuTgsIf8bQA-dwg53GPJp4AQQReow8CTP0BFnoL4N3pl3u1afHbsxwlpa-yr4Dp21IpQPGwW6ulrz7y9VYfdvn--y9Th2-6SzULCv49tjT-Qx-palwg-ZpjzeOqfpCDXsuQrEmDXljyBmmSptbWJiUy6tCtrjTnKvKshF_lyjKApu4J6N8MM4EuGfM5mqcrSVMfK6gj8aM_b1taoLI6t1qngETUCl8lSeYq8f_lE9K-TyuGElz8c3GFv" sandbox="allow-modals allow-forms allow-scripts allow-same-origin allow-popups allow-top-navigation-by-user-activation"></iframe>            
        </div>

    </div>
    <script>
document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('contact-input');

    input.addEventListener('input', function(e) {
        let value = this.value;

         
        let digits = value.replace(/\D/g, '');

         
        if (digits.startsWith('8')) {
            digits = '7' + digits.slice(1);
        }

         
        if (!digits.startsWith('7') && digits.length > 0) {
            digits = '7' + digits;
        }

         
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
});
document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('subjectSelect');
    if (!container) return;

    const btn = container.querySelector('.custom-select-btn');
    const menu = container.querySelector('.custom-select-menu');
    const items = container.querySelectorAll('.custom-select-item');
    const valueDisplay = container.querySelector('.select-value');
    const hiddenInput = document.getElementById('subject-input');

     
    btn.addEventListener('click', function(e) {
        e.stopPropagation();
        container.classList.toggle('open');
    });

     
    items.forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            
             
            items.forEach(i => i.classList.remove('active'));
            
             
            this.classList.add('active');
            
             
            valueDisplay.textContent = this.getAttribute('data-value');
            
             
            hiddenInput.value = this.getAttribute('data-value');
            
             
            container.classList.remove('open');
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