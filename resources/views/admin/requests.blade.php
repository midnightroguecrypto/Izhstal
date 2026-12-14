@extends('admin.layout')

@section('title', 'Заявки')

@section('content')
<div class="page-header" style="display: flex; justify-content: space-between; align-items: center;">
    <h1 class="page-title">Заявки</h1>
</div>

 
<div class="filters-panel">
    
     
    <div class="filter-group-status">
    <a href="{{ route('admin.requests.index', ['status' => 'all', 'subject' => $subject]) }}" 
       class="filter-btn {{ $status == 'all' ? 'active' : '' }}">Все</a>
    
    <a href="{{ route('admin.requests.index', ['status' => 'new', 'subject' => $subject]) }}" 
       class="filter-btn {{ $status == 'new' ? 'active new' : '' }}">Новые</a>

    <a href="{{ route('admin.requests.index', ['status' => 'pending', 'subject' => $subject]) }}" 
       class="filter-btn {{ $status == 'pending' ? 'active pending' : '' }}">В работе</a>
    
    <a href="{{ route('admin.requests.index', ['status' => 'confirmed', 'subject' => $subject]) }}" 
       class="filter-btn {{ $status == 'confirmed' ? 'active confirmed' : '' }}">Подтверждены</a>
    
    <a href="{{ route('admin.requests.index', ['status' => 'rejected', 'subject' => $subject]) }}" 
       class="filter-btn {{ $status == 'rejected' ? 'active rejected' : '' }}">Отклонены</a>
</div>

     
    <div class="filter-group-subject">
<form method="GET" action="{{ route('admin.requests.index') }}" id="subjectFilterForm">
    <input type="hidden" name="status" value="{{ $status }}">
    
 @include('partials.custom-select', [
    'name' => 'subject',
    'options' => array_merge(['all' => 'Все типы обращений'], $subjects->mapWithKeys(fn($item) => [$item => $item])->toArray()),
    'selected' => $subject,
    'placeholder' => 'Тип обращения'
])
</form>
    </div>

</div>

 
<div class="card">
    <table class="requests-table">
        <thead>
            <tr>
                <th>Клиент</th>
                <th>Телефон</th>
                <th>Тема</th>
                <th>Сообщение</th>
                <th>Дата</th>
                <th>Статус</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            @forelse($requests as $req)
                <tr>
                    <td><strong>{{ $req->name }}</strong></td>
                    <td>{{ $req->contact }}</td>
                    <td><span class="subject-badge">{{ $req->subject }}</span></td>
                    <td>
                        <div class="message-cell" title="{{ $req->message }}">
                            {{ $req->message }}
                        </div>
                    </td>
                    <td>{{ \Carbon\Carbon::parse($req->created_at)->translatedFormat('d M H:i') }}</td>
                    <td>
                       <span class="status-badge status-{{ $req->status }}">
    @if($req->status == 'new') Новое
    @elseif($req->status == 'pending') В работе
    @elseif($req->status == 'confirmed') Подтверждено
    @else Отклонено
    @endif
</span>
                    </td>
                   <td>
    @if($req->status == 'new')
        <!-- Если заявка новая, даем кнопку "Взять в работу" -->
        <form method="POST" action="{{ route('admin.requests.status', $req) }}" style="display: inline;">
            @csrf
            @method('PUT')
            <input type="hidden" name="status" value="pending">
            <button type="submit" class="action-btn btn-confirm" title="Взять в работу">📥</button>
        </form>
    @elseif($req->status == 'pending')
        <!-- Если в работе, можно подтвердить или отклонить -->
        <form method="POST" action="{{ route('admin.requests.status', $req) }}" style="display: inline;">
            @csrf
            @method('PUT')
            <input type="hidden" name="status" value="confirmed">
            <button type="submit" class="action-btn btn-confirm" title="Подтвердить">✓</button>
        </form>
        <form method="POST" action="{{ route('admin.requests.status', $req) }}" style="display: inline;">
            @csrf
            @method('PUT')
            <input type="hidden" name="status" value="rejected">
            <button type="submit" class="action-btn btn-reject" title="Отклонить">✕</button>
        </form>
    @endif
    
    <!-- Кнопка удаления доступна всегда -->
    <form method="POST" action="{{ route('admin.requests.destroy', $req) }}" style="display: inline;" onsubmit="return confirm('Удалить заявку?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="action-btn btn-delete" title="Удалить">🗑</button>
    </form>
</td>
                </tr>
            @empty
                <tr><td colspan="7" style="text-align: center; padding: 40px; color: #6b7280;">Нет заявок</td></tr>
            @endforelse
        </tbody>
    </table>
    @if($requests->hasPages())
        <div class="pagination">{{ $requests->links() }}</div>
    @endif
</div>
@endsection
