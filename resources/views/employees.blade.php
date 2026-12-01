@extends('layouts.app')


    <link rel="stylesheet" href="{{ asset('css/employees.css') }}">


@section('title', 'Сотрудники | Ледовый дворец «Ижсталь»')

@section('content')
<section class="employees-page">
    <div class="container">
        
         
        <div class="page-title-block">
            <span class="section-label">ОФИЦИАЛЬНАЯ ИНФОРМАЦИЯ</span>
            <h1 class="page-title">Руководство</h1>
            <p class="venue-name">Контактная информация сотрудников Ледового дворца «Ижсталь».</p>
        </div>

         
        <div class="employees-grid">
            
             
            <div class="employee-card director-card">
                <div class="employee-avatar director-avatar" style="background-image: url('{{ asset('img/Lr2OlPZofUURQoIgUCP1eJd092QR_XFzWOWWs7HbFpfhNHhFFMx6PfU2TFsR9zwC_8FrfGSh6cje5oyVymuCMNOO.jpg') }}');"></div>
                <div class="employee-content">
                    <h3 class="employee-name">Сипко Павел Александрович</h3>
                    <p class="employee-position">Директор АУ УР ЛД «Ижсталь»</p>
                    <div class="employee-contacts">
                        <a href="tel:+73412205720" class="contact-item">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                            +7 (3412) 57-20-51 (доб. 1)
                        </a>
                        <a href="mailto:mail@izhstal.udmr.ru" class="contact-item">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                            mail@izhstal.udmr.ru
                        </a>
                    </div>
                </div>
            </div>

             
            <div class="employee-card">
                <div class="employee-avatar" style="background-image: url('{{ asset('img/popova.jpg') }}');"></div>
                <div class="employee-content">
                    <h3 class="employee-name">Попова Анна Сергеевна</h3>
                    <p class="employee-position">Заместитель директора по финансово-хозяйственной деятельности</p>
                    <div class="employee-contacts">
                        <a href="tel:+73412205720" class="contact-item">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                            +7 (3412) 57-20-51 (доб. 2)
                        </a>
                        <a href="mailto:popova@izhstal.udmr.ru" class="contact-item">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                            popova@izhstal.udmr.ru
                        </a>
                    </div>
                </div>
            </div>

             
            <div class="employee-card">
                <div class="employee-avatar" style="background-image: url('{{ asset('img/y3dvQRCArgVrgcUsajSmOo5wbfSm8vfvWMNneassLKuBNlVDGdY_eXK2HLaCCx5bgWoIoBp2zbsN-Cp2m_msb7lg.jpg') }}');"></div>
                <div class="employee-content">
                    <h3 class="employee-name">Ахматова Наталья Вениаминовна</h3>
                    <p class="employee-position">Заместитель директора по спортивной работе</p>
                    <div class="employee-contacts">
                        <a href="tel:+73412205720" class="contact-item">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                            +7 (3412) 57-20-51 (доб. 3)
                        </a>
                        <a href="mailto:akhmatova@izhstal.udmr.ru" class="contact-item">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                            akhmatova@izhstal.udmr.ru
                        </a>
                    </div>
                </div>
            </div>

             
            <div class="employee-card">
                <div class="employee-avatar" style="background-image: url('{{ asset('img/kochurov.jpg') }}');"></div>
                <div class="employee-content">
                    <h3 class="employee-name">Кочуров Александр Алексеевич</h3>
                    <p class="employee-position">Начальник структурного подразделения Центр адаптивного спорта «Удмуртия»</p>
                    <div class="employee-contacts">
                        <a href="tel:+73412205720" class="contact-item">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                            +7 (3412) 57-20-51
                        </a>
                        <a href="mailto:kochurov@izhstal.udmr.ru" class="contact-item">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                            kochurov@izhstal.udmr.ru
                        </a>
                    </div>
                </div>
            </div>

             
            <div class="employee-card">
                <div class="employee-avatar" style="background-image: url('{{ asset('img/vagizov.jpg') }}');"></div>
                <div class="employee-content">
                    <h3 class="employee-name">Вагизов Марат Ильдарович</h3>
                    <p class="employee-position">Начальник структурного подразделения Ледовая арена «Можга»</p>
                    <div class="employee-contacts">
                        <a href="tel:+73412205720" class="contact-item">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                            +7 (3412) 57-20-51
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection