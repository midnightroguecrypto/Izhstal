/**
 * Основной скрипт сайта Ледовый дворец «Ижсталь»
 */
document.addEventListener('DOMContentLoaded', function() {
     
     
     
    const menuBtn = document.getElementById('mobileMenuBtn');
    const closeBtn = document.getElementById('mobileCloseBtn');
    const mobileMenu = document.getElementById('mobileMenu');
    const overlay = document.getElementById('mobileOverlay');

    function openMenu() {
        if (mobileMenu) mobileMenu.classList.add('open');
        if (overlay) overlay.classList.add('open');
        document.body.style.overflow = 'hidden';
    }

    function closeMenu() {
        if (mobileMenu) mobileMenu.classList.remove('open');
        if (overlay) overlay.classList.remove('open');
        document.body.style.overflow = '';
    }

    if (menuBtn) menuBtn.addEventListener('click', openMenu);
    if (closeBtn) closeBtn.addEventListener('click', closeMenu);
    if (overlay) overlay.addEventListener('click', closeMenu);

     
     
     
    const toggles = document.querySelectorAll('.mobile-nav-toggle');
    
    toggles.forEach(toggle => {
        toggle.addEventListener('click', function(e) {
            e.preventDefault();  
            const group = this.closest('.mobile-nav-group');
            
             
            document.querySelectorAll('.mobile-nav-group').forEach(g => {
                if (g !== group) g.classList.remove('open');
            });
            
            group.classList.toggle('open');
        });
    });
});

     
     
     
    const anchorLinks = document.querySelectorAll('a[href^="#"]');
    
    anchorLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            const targetId = this.getAttribute('href').substring(1);
            
             
            if (!targetId) return;

            const targetElement = document.getElementById(targetId);

            if (targetElement) {
                e.preventDefault();
                
                 
                if (mobileMenu && mobileMenu.classList.contains('open')) {
                    closeMenu();
                }

                 
                const headerOffset = 120; 
                const elementPosition = targetElement.getBoundingClientRect().top;
                const offsetPosition = elementPosition + window.pageYOffset - headerOffset;

                window.scrollTo({
                    top: offsetPosition,
                    behavior: "smooth"
                });
            }
        });
    });


     
     
     
    
    function loadEvents(params) {
        const url = new URL(window.location.href);
        url.search = new URLSearchParams(params).toString();

        const currentWrapper = document.getElementById('events-wrapper');
        
        if (currentWrapper) {
            currentWrapper.style.opacity = '0.5';
            currentWrapper.style.pointerEvents = 'none';
        }

        fetch(url, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(response => {
            if (!response.ok) throw new Error('Network response was not ok');
            return response.text();
        })
        .then(html => {
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            const newWrapper = doc.getElementById('events-wrapper');
            
            if (newWrapper && currentWrapper) {
                currentWrapper.replaceWith(newWrapper);
                window.history.pushState({}, '', url);
                fitEventBlocks(newWrapper);
            }
        })
        .catch(error => {
            console.error('Ошибка AJAX:', error);
            if (currentWrapper) {
                currentWrapper.style.opacity = '1';
                currentWrapper.style.pointerEvents = 'auto';
            }
        });
    }

     
    document.addEventListener('click', function(e) {
        
         
        const dayLink = e.target.closest('.cal-link');
        if (dayLink) {
            e.preventDefault();
            const date = dayLink.getAttribute('data-date');
            const venueSelect = document.getElementById('venueSelect');
            const venueId = venueSelect ? venueSelect.value : '';
            loadEvents({ venue_id: venueId, date: date });
            return;
        }

         
        const arrow = e.target.closest('.cal-arrow');
        if (arrow) {
            e.preventDefault();
            let currentDateStr = arrow.getAttribute('data-current-date');
            
            if (!currentDateStr) return;

            let date = new Date(currentDateStr);
            const isNext = arrow.classList.contains('right');
            
            if (isNext) {
                date.setMonth(date.getMonth() + 1);
            } else {
                date.setMonth(date.getMonth() - 1);
            }
            
            const newDateStr = date.toISOString().split('T')[0];
            const venueSelect = document.getElementById('venueSelect');
            const venueId = venueSelect ? venueSelect.value : '';
            
            loadEvents({ venue_id: venueId, date: newDateStr });
            return;
        }
    });

     
    document.addEventListener('change', function(e) {
        if (e.target && e.target.id === 'venueSelect') {
            const arrowElement = document.querySelector('.cal-arrow'); 
            let currentDate = arrowElement ? arrowElement.getAttribute('data-current-date') : null;
            
            if (!currentDate) {
                currentDate = new Date().toISOString().split('T')[0];
            }

            loadEvents({ venue_id: e.target.value, date: currentDate });
        }
    });

    // События в сетке расписания: если блок короткий и строки
    // (время, название, тренер/группа/разряд) не влезают целиком —
    // скрываем их начиная с нижних, чтобы текст не обрезался пополам
    function fitEventBlocks(scope) {
        (scope || document).querySelectorAll('.event-block').forEach(function (block) {
            const children = Array.from(block.children).filter(function (el) {
                return !el.classList.contains('event-delete-btn');
            });
            children.forEach(function (el) { el.style.display = ''; });

            let i = children.length - 1;
            while (i >= 0 && block.scrollHeight > block.clientHeight + 1) {
                children[i].style.display = 'none';
                i--;
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () { fitEventBlocks(); });
    } else {
        fitEventBlocks();
    }


