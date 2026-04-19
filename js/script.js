// js/script.js

document.addEventListener('DOMContentLoaded', () => {
    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Helper to get an icon based on event name
    function getEventIcon(name) {
        name = name.toLowerCase();
        if (name.includes('hackathon') || name.includes('coding')) {
            return 'fa-laptop-code';
        } else if (name.includes('traditional')) {
            return 'fa-masks-theater';
        } else if (name.includes('tech') || name.includes('fest')) {
            return 'fa-microchip';
        } else if (name.includes('workshop')) {
            return 'fa-chalkboard-user';
        } else {
            return 'fa-calendar-star';
        }
    }

    // Fetch Events from PHP API
    const eventsContainer = document.getElementById('events-container');

    fetch('backend/api/get_events.php')
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(res => {
            // Check if status is success
            if (res.status === 'success' && res.data) {
                renderEvents(res.data);
            } else {
                throw new Error(res.message || 'Failed to parse events');
            }
        })
        .catch(error => {
            console.error('Error fetching events:', error);
            eventsContainer.innerHTML = `
                <div class="error-msg">
                    <i class="fa-solid fa-triangle-exclamation"></i> 
                    Unable to load events. Please ensure your backend (XAMPP/MySQL) is running.
                </div>
            `;
        });

    function renderEvents(events) {
        if (events.length === 0) {
            eventsContainer.innerHTML = '<p style="text-align:center; color:#64748b;">No upcoming events found.</p>';
            return;
        }

        // Create the grid container
        const grid = document.createElement('div');
        grid.className = 'events-grid';

        events.forEach(event => {
            const card = document.createElement('div');
            card.className = 'event-card';

            const iconClass = getEventIcon(event.name);
            
            // Format Date safely
            let formattedDate = event.event_date;
            try {
                const dateObj = new Date(event.event_date);
                formattedDate = dateObj.toLocaleDateString('en-US', { 
                    weekday: 'short', 
                    year: 'numeric', 
                    month: 'short', 
                    day: 'numeric' 
                });
            } catch(e) { console.error(e); }

            card.innerHTML = `
                <div class="event-icon">
                    <i class="fa-solid ${iconClass}"></i>
                </div>
                <h3 class="event-title">${escapeHTML(event.name)}</h3>
                <p class="event-desc">${escapeHTML(event.description)}</p>
                
                <div class="event-meta">
                    <div class="meta-item">
                        <i class="fa-regular fa-calendar"></i>
                        <span>${formattedDate}</span>
                    </div>
                    <div class="meta-item">
                        <i class="fa-solid fa-map-pin"></i>
                        <span>${escapeHTML(event.venue)}</span>
                    </div>
                </div>

                <a href="${escapeHTML(event.register_link)}" target="_blank" class="btn-primary">
                    Register Now <i class="fa-solid fa-arrow-right" style="margin-left: 5px;"></i>
                </a>
            `;
            grid.appendChild(card);
        });

        // Replace loader with the grid
        eventsContainer.innerHTML = '';
        eventsContainer.appendChild(grid);
    }

    // A simple HTML escaper to prevent XSS (since we fetch from DB)
    function escapeHTML(str) {
        if (typeof str !== 'string') return str;
        return str.replace(/[&<>'"]/g, 
            tag => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                "'": '&#39;',
                '"': '&quot;'
            }[tag] || tag)
        );
    }
});
