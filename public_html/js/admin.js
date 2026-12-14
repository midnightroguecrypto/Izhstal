document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.custom-select-wrapper').forEach(wrapper => {
        const btn = wrapper.querySelector('.custom-select-btn');
        const items = wrapper.querySelectorAll('.custom-select-item');
        const valueDisplay = wrapper.querySelector('.select-value');
        const hiddenInput = wrapper.querySelector('input[type="hidden"]');

        btn.addEventListener('click', function(e) {
            e.stopPropagation();
            document.querySelectorAll('.custom-select-wrapper').forEach(w => {
                if (w !== wrapper) w.classList.remove('open');
            });
            wrapper.classList.toggle('open');
        });

        items.forEach(item => {
            item.addEventListener('click', function(e) {
                e.preventDefault();
                const value = this.getAttribute('data-value');
                const text = this.textContent.trim();
                
                valueDisplay.textContent = text;
                hiddenInput.value = value;
                
                items.forEach(i => i.classList.remove('active'));
                this.classList.add('active');
                
                wrapper.classList.remove('open');
                
                const form = wrapper.closest('form');
                if (form) form.submit();
            });
        });
    });

    document.addEventListener('click', function(e) {
        if (!e.target.closest('.custom-select-wrapper')) {
            document.querySelectorAll('.custom-select-wrapper').forEach(w => w.classList.remove('open'));
        }
    });

    // События в сетке расписания: если блок короткий и строки
    // (время, название, тренер/группа/разряд) не влезают целиком —
    // скрываем их начиная с нижних, чтобы текст не обрезался пополам
    document.querySelectorAll('.event-block').forEach(function (block) {
        const children = Array.from(block.children).filter(function (el) {
            return !el.classList.contains('event-delete-btn');
        });

        let i = children.length - 1;
        while (i >= 0 && block.scrollHeight > block.clientHeight + 1) {
            children[i].style.display = 'none';
            i--;
        }
    });
});