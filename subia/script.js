// The API base must include the action query parameter.
const API_BASE = 'index.php?action=';

async function searchClassrooms() {
    const date = document.getElementById('date').value;
    const timeSlot = document.getElementById('time-slot').value;
    const capacity = document.getElementById('capacity').value;
    const building = document.getElementById('building').value;

    if (!date || !timeSlot) return showNotification('Select date and time slot', 'error');

    try {
        const response = await fetch(`${API_BASE}search&date=${date}&time_slot=${timeSlot}&capacity=${capacity}&building=${building}`);
        const data = await response.json();
        displayResults(data.classrooms);
    } catch (e) {
        console.error(e);
        showNotification('Search Error: Check console', 'error');
    }
}

function displayResults(rooms) {
    const grid = document.getElementById('results-grid');
    document.getElementById('results-section').style.display = 'block';
    
    if (!rooms || rooms.length === 0) {
        grid.innerHTML = '<p>No available classrooms found for this time.</p>';
        return;
    }
    
    grid.innerHTML = rooms.map(r => `
        <div class="classroom-card available">
            <div class="room-name">${r.room_name}</div>
            <div>👥 Capacity: ${r.capacity}</div>
            <div>🏢 Building: ${r.building}</div>
            <span class="room-status">✅ Available</span>
        </div>
    `).join('');
}

async function viewSchedule() {
    const classroom = document.getElementById('classroom-select').value;
    const date = document.getElementById('schedule-date').value;
    
    if (!classroom || !date) return showNotification('Select a room and date', 'error');

    try {
        const response = await fetch(`${API_BASE}schedule&classroom=${classroom}&date=${date}`);
        const data = await response.json();
        
        const timeSlots = [
            '8:00-9:00', '9:00-10:00', '10:00-11:00', '11:00-12:00', 
            '12:00-13:00', '13:00-14:00', '14:00-15:00', '15:00-16:00', '16:00-17:00'
        ];
        
        const booked = {}; 
        if (data.schedule) {
            data.schedule.forEach(b => booked[b.time_slot] = b);
        }
        
        document.getElementById('schedule-display').innerHTML = `
            <table class="schedule-table">
                <thead><tr><th>Time</th><th>Subject</th><th>Faculty</th><th>Status</th></tr></thead>
                <tbody>${timeSlots.map(s => `
                    <tr>
                        <td>${s}</td>
                        <td>${booked[s]?.subject || '-'}</td>
                        <td>${booked[s]?.faculty_name || '-'}</td>
                        <td><span class="${booked[s] ? 'status-occupied' : 'status-free'}">
                            ${booked[s] ? '🔴 Occupied' : '🟢 Free'}
                        </span></td>
                    </tr>`).join('')}
                </tbody>
            </table>`;
    } catch (e) {
        console.error(e);
        showNotification('Error loading schedule', 'error');
    }
}

async function addBooking() {
    const body = {
        classroom: document.getElementById('book-classroom').value,
        date: document.getElementById('book-date').value,
        time_slot: document.getElementById('book-time').value,
        subject: document.getElementById('book-subject').value,
        faculty_name: document.getElementById('book-faculty').value
    };

    if (Object.values(body).some(v => !v)) {
        return showNotification('Please fill all booking fields', 'error');
    }

    try {
        // MUST include headers so PHP decodes the JSON body properly
        const response = await fetch(`${API_BASE}booking`, { 
            method: 'POST', 
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(body) 
        });

        const res = await response.json();
        
        if (res.success) { 
            showNotification('Booking successfully added!', 'success'); 
            loadBookings(); 
            
            // Clear form
            document.getElementById('book-subject').value = '';
            document.getElementById('book-faculty').value = '';
        } else {
            showNotification(`Failed: ${res.message || 'Unknown error'}`, 'error');
        }
    } catch (e) { 
        console.error(e);
        showNotification('Booking Error: Check console for details', 'error'); 
    }
}

async function loadBookings() {
    const date = document.getElementById('manage-date').value;
    if (!date) return;
    
    try {
        const response = await fetch(`${API_BASE}booking&date=${date}`);
        const data = await response.json();
        
        if (!data.bookings || data.bookings.length === 0) {
            document.getElementById('bookings-table').innerHTML = '<p>No bookings found for this date.</p>';
            return;
        }

        document.getElementById('bookings-table').innerHTML = `
            <table class="bookings-table">
                <thead><tr><th>Room</th><th>Time</th><th>Subject</th><th>Faculty</th><th>Action</th></tr></thead>
                <tbody>${data.bookings.map(b => `
                    <tr>
                        <td>${b.room_name}</td>
                        <td>${b.time_slot}</td>
                        <td>${b.subject}</td>
                        <td>${b.faculty_name}</td>
                        <td><button class="delete-btn" onclick="deleteBooking(${b.id})">🗑️ Delete</button></td>
                    </tr>`).join('')}
                </tbody>
            </table>`;
    } catch (e) {
        console.error(e);
        showNotification('Failed to load bookings', 'error');
    }
}

async function deleteBooking(id) {
    if (!confirm('Are you sure you want to delete this booking?')) return;
    
    try {
        const response = await fetch(`${API_BASE}booking`, { 
            method: 'DELETE', 
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ id }) 
        });
        
        const res = await response.json();
        if (res.success) {
            showNotification('Booking deleted', 'success');
            loadBookings();
        } else {
            showNotification('Failed to delete', 'error');
        }
    } catch (e) {
        console.error(e);
        showNotification('Error deleting booking', 'error');
    }
}

function showTab(id) {
    document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.getElementById(id).classList.add('active');
    event.target.classList.add('active');
}

function showNotification(message, type) {
    // Remove existing notifications first to prevent stacking
    const existing = document.querySelector('.notification');
    if (existing) existing.remove();

    const n = document.createElement('div'); 
    n.className = `notification ${type}`; 
    n.textContent = message;
    document.body.appendChild(n); 
    
    setTimeout(() => n.remove(), 3000);
}