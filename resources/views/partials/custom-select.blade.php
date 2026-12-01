<div class="custom-select-wrapper" data-name="{{ $name }}">
    <input type="hidden" name="{{ $name }}" value="{{ $selected }}">
    
    <button type="button" class="custom-select-btn">
        <span class="select-value">
            @foreach($options as $value => $label)
                @if($value == $selected) {{ $label }} @endif
            @endforeach
        </span>
        <svg class="select-arrow" width="12" height="8" viewBox="0 0 12 8" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M1 1.5L6 6.5L11 1.5" stroke="#0C2844" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </button>

    <div class="custom-select-menu">
        @foreach($options as $value => $label)
            <a href="#" class="custom-select-item {{ $value == $selected ? 'active' : '' }}" data-value="{{ $value }}">
                {{ $label }}
            </a>
        @endforeach
    </div>
</div>