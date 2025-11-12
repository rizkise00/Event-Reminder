<?= $this->extend('layout') ?>

<?= $this->section('content') ?>

<div class="max-w-7xl mx-auto px-4 py-8">
    <!-- Header Section -->
    <div class="mb-12">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-4xl font-bold text-gray-800 mb-2">📅 My Events</h1>
                <p class="text-gray-600">Track and manage all your important events</p>
            </div>
            <button onclick="openCreateModal()" class="bg-blue-600 text-white font-semibold px-6 py-3 rounded-lg hover:bg-blue-700 transition-colors no-underline">+ Create New Event</button>
        </div>

        <!-- Stats Section -->
        <?php if (count($events) > 0): ?>
            <div class="w-full grid grid-cols-4 gap-4 mb-8">
                <div class="bg-blue-50 p-6 rounded border-l-4 border-blue-600 shadow-sm">
                    <p class="text-sm text-gray-700 font-semibold">Total Events</p>
                    <p id="stat-total" class="text-4xl font-bold text-blue-600 mt-2"><?= count($events) ?></p>
                </div>
                <div class="bg-yellow-50 p-6 rounded border-l-4 border-yellow-500 shadow-sm">
                    <p class="text-sm text-gray-700 font-semibold">Upcoming</p>
                    <p id="stat-upcoming" class="text-4xl font-bold text-yellow-600 mt-2"><?= $totalUpcoming ?></p>
                </div>
                <div class="bg-orange-50 p-6 rounded border-l-4 border-orange-500 shadow-sm">
                    <p class="text-sm text-gray-700 font-semibold">Ongoing</p>
                    <p id="stat-ongoing" class="text-4xl font-bold text-orange-600 mt-2"><?= $totalOngoing ?></p>
                </div>
                <div class="bg-green-50 p-6 rounded border-l-4 border-green-500 shadow-sm">
                    <p class="text-sm text-gray-700 font-semibold">Completed</p>
                    <p id="stat-completed" class="text-4xl font-bold text-green-600 mt-2"><?= $totalCompleted ?></p>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Events List -->
    <?php if (count($events) > 0): ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($events as $event): ?>
                <div class="bg-white rounded-lg shadow-md hover:shadow-xl transition-shadow overflow-hidden border-t-4 border-blue-600 flex flex-col" data-event-id="<?= $event['id'] ?>" data-event-start="<?= htmlspecialchars($event['event_date'], ENT_QUOTES) ?>" data-event-end="<?= htmlspecialchars($event['event_end_date'] ?? '', ENT_QUOTES) ?>">
                    <!-- Card Header -->
                    <div class="p-6 flex-grow">
                        <div class="flex justify-between items-start mb-3 gap-2">
                            <h2 class="text-xl font-bold text-gray-800 flex-1"><?= htmlspecialchars($event['title']) ?></h2>
                            <span class="event-status inline-block px-3 py-1 rounded-full text-xs font-semibold whitespace-nowrap
                                <?php if ($event['status'] === 'Upcoming'): ?>
                                    bg-blue-100 text-blue-800
                                <?php elseif ($event['status'] === 'Ongoing'): ?>
                                    bg-yellow-100 text-yellow-800
                                <?php else: ?>
                                    bg-green-100 text-green-800
                                <?php endif; ?>
                            " data-status="<?= htmlspecialchars($event['status'], ENT_QUOTES) ?>">
                                <?= $event['status'] ?>
                            </span>
                        </div>

                        <!-- Description -->
                        <p class="text-gray-600 text-sm mb-4 min-h-12"><?= htmlspecialchars($event['description'] ?? 'No description') ?></p>

                        <!-- Details -->
                        <div class="space-y-2 mb-4 pb-4 border-b border-gray-200">
                            <p class="text-sm text-gray-600">
                                <span class="font-semibold">📅 Start:</span> <?= date('M d, Y H:i', strtotime($event['event_date'])) ?>
                            </p>
                            <?php if ($event['event_end_date']): ?>
                                <p class="text-sm text-gray-600">
                                    <span class="font-semibold">📅 End:</span> <?= date('M d, Y H:i', strtotime($event['event_end_date'])) ?>
                                </p>
                            <?php endif; ?>
                            <?php if ($event['location']): ?>
                                <p class="text-sm text-gray-600">
                                    <span class="font-semibold">📍 Location:</span> <?= htmlspecialchars($event['location']) ?>
                                </p>
                            <?php endif; ?>
                        </div>

                        <!-- Countdown -->
                        <?php if ($event['countdown']): ?>
                            <div class="mb-4 p-3 bg-blue-50 rounded border border-blue-200" data-countdown="<?= htmlspecialchars(json_encode($event['countdown']), ENT_QUOTES) ?>" data-event-date="<?= htmlspecialchars($event['event_date'], ENT_QUOTES) ?>">
                                <p class="text-sm font-semibold text-blue-800">
                                    ⏱️ <strong class="countdown-text"><?= $event['countdown']['formatted'] ?></strong> remaining
                                </p>
                            </div>
                        <?php endif; ?>
                        <?php if (!empty($event['event_end_date'])): ?>
                            <div class="mb-4 p-3 bg-yellow-50 rounded border border-yellow-200 ongoing-countdown <?= $event['status'] !== 'Ongoing' ? 'hidden' : '' ?>" data-ongoing="true" data-event-end="<?= htmlspecialchars($event['event_end_date'], ENT_QUOTES) ?>">
                                <p class="text-sm font-semibold text-yellow-800">
                                    ⏱️ <strong class="event-end-countdown">calculating...</strong> until end
                                </p>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Actions -->
                    <div class="bg-gray-50 px-6 py-3 flex gap-2">
                        <button type="button" class="edit-btn flex-1 bg-blue-500 text-white font-semibold py-2 rounded text-center hover:bg-blue-600 transition-colors text-sm" data-event-id="<?= $event['id'] ?>" data-title="<?= htmlspecialchars($event['title'], ENT_QUOTES) ?>" data-description="<?= htmlspecialchars($event['description'] ?? '', ENT_QUOTES) ?>" data-event-date="<?= date('Y-m-d\TH:i', strtotime($event['event_date'])) ?>" data-event-end-date="<?= $event['event_end_date'] ? date('Y-m-d\TH:i', strtotime($event['event_end_date'])) : '' ?>" data-location="<?= htmlspecialchars($event['location'] ?? '', ENT_QUOTES) ?>">Edit</button>
                        <a href="/event/delete/<?= $event['id'] ?>" class="flex-1 bg-red-500 text-white font-semibold py-2 rounded text-center hover:bg-red-600 transition-colors text-sm"
                           onclick="return confirm('Are you sure you want to delete this event?');">Delete</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <!-- Empty State -->
        <div class="flex flex-col items-center justify-center min-h-96 bg-gradient-to-br from-blue-50 to-indigo-50 rounded-lg shadow-lg border-2 border-dashed border-blue-200 p-8">
            <div class="text-8xl mb-6 opacity-80">📭</div>
            <h3 class="text-3xl font-bold text-gray-800 mb-3">No Events Yet</h3>
            <p class="text-lg text-gray-600 mb-8 text-center max-w-md">You haven't created any events yet. Start organizing your schedule by creating your first event!</p>
            <button onclick="openCreateModal()" class="bg-blue-600 text-white font-semibold px-8 py-4 rounded-lg hover:bg-blue-700 transition-all shadow-md hover:shadow-lg flex items-center gap-2">
                <span>✨</span>
                <span>Create Your First Event</span>
            </button>
            <div class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-6 w-full max-w-2xl text-center">
                <div class="p-4">
                    <div class="text-4xl mb-2">📅</div>
                    <p class="text-sm text-gray-600">Track important dates</p>
                </div>
                <div class="p-4">
                    <div class="text-4xl mb-2">⏱️</div>
                    <p class="text-sm text-gray-600">Real-time countdowns</p>
                </div>
                <div class="p-4">
                    <div class="text-4xl mb-2">✅</div>
                    <p class="text-sm text-gray-600">Manage your schedule</p>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Create Event Modal -->
<div id="createModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center p-4 z-50">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto border border-gray-100">
        <div class="sticky top-0 bg-gradient-to-r from-blue-50 to-indigo-50 border-b border-gray-200 p-6 flex justify-between items-center">
            <h2 class="text-2xl font-bold text-gray-800">📝 Create New Event</h2>
            <button onclick="closeCreateModal()" class="text-gray-400 hover:text-gray-600 text-3xl font-light transition-colors">×</button>
        </div>
        <div class="p-6">
            <form method="POST" action="/event/store" class="space-y-5">
                <div>
                    <label for="title" class="block text-gray-700 font-semibold mb-2">Event Title <span class="text-red-500">*</span></label>
                    <input type="text" id="title" name="title" class="input-field" required placeholder="Enter event title">
                </div>
                <div>
                    <label for="description" class="block text-gray-700 font-semibold mb-2">Description <span class="text-red-500">*</span></label>
                    <textarea id="description" name="description" class="input-field" required placeholder="Add event details..."></textarea>
                </div>
                <div>
                    <label for="event_date" class="block text-gray-700 font-semibold mb-2">Event Start Date & Time <span class="text-red-500">*</span></label>
                    <input type="datetime-local" id="event_date" name="event_date" class="input-field" required>
                </div>
                <div>
                    <label for="event_end_date" class="block text-gray-700 font-semibold mb-2">Event End Date & Time <span class="text-red-500">*</span></label>
                    <input type="datetime-local" id="event_end_date" name="event_end_date" class="input-field" required>
                </div>
                <div>
                    <label for="location" class="block text-gray-700 font-semibold mb-2">Location <span class="text-red-500">*</span></label>
                    <input type="text" id="location" name="location" class="input-field" required placeholder="Enter event location">
                </div>
                <div class="flex gap-3 pt-4">
                    <button type="submit" class="btn-primary flex-1">Create Event</button>
                    <button type="button" onclick="closeCreateModal()" class="btn-secondary flex-1">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Event Modal -->
<div id="editModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center p-4 z-50">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto border border-gray-100">
        <div class="sticky top-0 bg-gradient-to-r from-blue-50 to-indigo-50 border-b border-gray-200 p-6 flex justify-between items-center">
            <h2 class="text-2xl font-bold text-gray-800">✍️ Edit Event</h2>
            <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600 text-3xl font-light transition-colors">×</button>
        </div>
        <div class="p-6">
            <form id="editForm" method="POST" class="space-y-5">
                <div>
                    <label for="editTitle" class="block text-gray-700 font-semibold mb-2">Event Title <span class="text-red-500">*</span></label>
                    <input type="text" id="editTitle" name="title" class="input-field" required>
                </div>
                <div>
                    <label for="editDescription" class="block text-gray-700 font-semibold mb-2">Description <span class="text-red-500">*</span></label>
                    <textarea id="editDescription" name="description" class="input-field" required></textarea>
                </div>
                <div>
                    <label for="editEventDate" class="block text-gray-700 font-semibold mb-2">Event Start Date & Time <span class="text-red-500">*</span></label>
                    <input type="datetime-local" id="editEventDate" name="event_date" class="input-field" required>
                </div>
                <div>
                    <label for="editEventEndDate" class="block text-gray-700 font-semibold mb-2">Event End Date & Time <span class="text-red-500">*</span></label>
                    <input type="datetime-local" id="editEventEndDate" name="event_end_date" class="input-field" required>
                </div>
                <div>
                    <label for="editLocation" class="block text-gray-700 font-semibold mb-2">Location <span class="text-red-500">*</span></label>
                    <input type="text" id="editLocation" name="location" class="input-field" required>
                </div>
                <div class="flex gap-3 pt-4">
                    <button type="submit" class="btn-primary flex-1">Update Event</button>
                    <button type="button" onclick="closeEditModal()" class="btn-secondary flex-1">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function formatCountdown(days, hours, minutes, seconds) {
    let parts = [];
    
    if (days > 0) {
        parts.push(days + 'd');
    }
    if (hours > 0 || days > 0) {
        parts.push(hours + 'h');
    }
    if (minutes > 0 || hours > 0 || days > 0) {
        parts.push(minutes + 'm');
    }
    parts.push(seconds + 's');
    
    return parts.join(' ');
}

function getEventStatus(eventStart, eventEnd) {
    const now = new Date();
    const start = new Date(eventStart);
    const end = eventEnd ? new Date(eventEnd) : null;
    
    // If start date hasn't arrived yet
    if (start > now) {
        return 'Upcoming';
    }
    
    // If there's an end date
    if (end) {
        // If end date has passed
        if (end < now) {
            return 'Completed';
        }
        // If we're between start and end dates
        if (start <= now && now <= end) {
            return 'Ongoing';
        }
    } else {
        // No end date, so if start date has passed, it's completed
        if (start < now) {
            return 'Completed';
        }
        // If today is the start date, it's ongoing
        const startDate = new Date(start.getFullYear(), start.getMonth(), start.getDate());
        const nowDate = new Date(now.getFullYear(), now.getMonth(), now.getDate());
        if (startDate.getTime() === nowDate.getTime()) {
            return 'Ongoing';
        }
    }
    
    return 'Upcoming';
}

function updateStatusBadge(card) {
    const eventStart = card.getAttribute('data-event-start');
    const eventEnd = card.getAttribute('data-event-end');
    const statusBadge = card.querySelector('.event-status');
    
    if (!statusBadge) return;
    
    const newStatus = getEventStatus(eventStart, eventEnd);
    const oldStatus = statusBadge.getAttribute('data-status');
    
    if (newStatus !== oldStatus) {
        statusBadge.textContent = newStatus;
        statusBadge.setAttribute('data-status', newStatus);
        
        // Update badge colors
        statusBadge.classList.remove('bg-blue-100', 'text-blue-800', 'bg-yellow-100', 'text-yellow-800', 'bg-green-100', 'text-green-800');
        
        if (newStatus === 'Upcoming') {
            statusBadge.classList.add('bg-blue-100', 'text-blue-800');
        } else if (newStatus === 'Ongoing') {
            statusBadge.classList.add('bg-yellow-100', 'text-yellow-800');
        } else {
            statusBadge.classList.add('bg-green-100', 'text-green-800');
        }
    }
}

function updateCountdowns() {
    const countdownElements = document.querySelectorAll('[data-countdown]');
    const eventEndCountdowns = document.querySelectorAll('[data-ongoing]');
    const eventCards = document.querySelectorAll('[data-event-start]');
    
    // Update countdowns to start (upcoming events)
    countdownElements.forEach(element => {
        const eventDateStr = element.getAttribute('data-event-date');
        const eventDate = new Date(eventDateStr);
        const now = new Date();
        
        // Check if event has passed
        if (eventDate <= now) {
            element.classList.add('hidden');
            return;
        }
        
        element.classList.remove('hidden');
        
        // Calculate difference in milliseconds
        const diffMs = eventDate - now;
        
        // Convert to days, hours, minutes, seconds
        const days = Math.floor(diffMs / (1000 * 60 * 60 * 24));
        const hours = Math.floor((diffMs % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((diffMs % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((diffMs % (1000 * 60)) / 1000);
        
        const countdownText = element.querySelector('.countdown-text');
        if (countdownText) {
            countdownText.textContent = formatCountdown(days, hours, minutes, seconds);
        }
    });
    
    // Update countdowns to event end (for ongoing events)
    eventEndCountdowns.forEach(element => {
        const eventEndStr = element.getAttribute('data-event-end');
        if (!eventEndStr) return;
        
        // Get the event card to check current status
        const eventCard = element.closest('[data-event-start]');
        const statusBadge = eventCard?.querySelector('.event-status');
        const currentStatus = statusBadge?.getAttribute('data-status') || 'Upcoming';
        
        // Only show countdown if status is Ongoing
        if (currentStatus !== 'Ongoing') {
            element.classList.add('hidden');
            return;
        }
        
        const eventEnd = new Date(eventEndStr);
        const now = new Date();
        
        // Check if event has ended
        if (eventEnd <= now) {
            element.classList.add('hidden');
            return;
        }
        
        element.classList.remove('hidden');
        
        // Calculate difference in milliseconds
        const diffMs = eventEnd - now;
        
        // Convert to days, hours, minutes, seconds
        const days = Math.floor(diffMs / (1000 * 60 * 60 * 24));
        const hours = Math.floor((diffMs % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((diffMs % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((diffMs % (1000 * 60)) / 1000);
        
        const countdownText = element.querySelector('.event-end-countdown');
        if (countdownText) {
            countdownText.textContent = formatCountdown(days, hours, minutes, seconds);
        }
    });
    
    // Update status badges and sync to database
    eventCards.forEach(card => {
        const oldStatus = card.querySelector('.event-status')?.getAttribute('data-status') || 'Upcoming';
        updateStatusBadge(card);
        const newStatus = card.querySelector('.event-status')?.getAttribute('data-status');
        
        // If status changed AFTER initial load, update database and UI
        if (oldStatus !== newStatus && newStatus) {
            const eventId = card.getAttribute('data-event-id');
            updateEventStatusInDB(eventId, newStatus);
            
            // Update countdown visibility
            const upcomingCountdown = card.querySelector('[data-countdown]');
            const ongoingCountdown = card.querySelector('[data-ongoing]');
            
            if (newStatus === 'Ongoing') {
                if (upcomingCountdown) upcomingCountdown.classList.add('hidden');
                if (ongoingCountdown) ongoingCountdown.classList.remove('hidden');
            } else if (newStatus === 'Upcoming') {
                if (upcomingCountdown) upcomingCountdown.classList.remove('hidden');
                if (ongoingCountdown) ongoingCountdown.classList.add('hidden');
            } else if (newStatus === 'Completed') {
                if (upcomingCountdown) upcomingCountdown.classList.add('hidden');
                if (ongoingCountdown) ongoingCountdown.classList.add('hidden');
            }
        }
    });
}

function updateEventStatusInDB(eventId, newStatus) {
    console.log('Updating DB for event ' + eventId + ' to status: ' + newStatus);
    
    // Update the event card's data attribute IMMEDIATELY (don't wait for DB response)
    const eventCard = document.querySelector('[data-event-id="' + eventId + '"]');
    if (eventCard) {
        const statusBadge = eventCard.querySelector('.event-status');
        if (statusBadge) {
            const oldStatus = statusBadge.getAttribute('data-status');
            statusBadge.setAttribute('data-status', newStatus);
            console.log('Badge updated in DOM from ' + oldStatus + ' to ' + newStatus);
            // Update stats immediately after badge is updated
            updateStatsCounters();
        }
    }
    
    // Also sync to database in background
    fetch('/dashboard/update-event-status', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: 'event_id=' + eventId + '&status=' + encodeURIComponent(newStatus)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            console.log('Event ' + eventId + ' status saved to DB: ' + newStatus);
        }
    })
    .catch(error => console.error('Error updating event status:', error));
}

function updateStatsCounters() {
    let upcoming = 0;
    let ongoing = 0;
    let completed = 0;
    
    // Count all events by their current status badge
    const badges = document.querySelectorAll('.event-status');
    console.log('Found ' + badges.length + ' status badges');
    
    badges.forEach(badge => {
        const status = badge.getAttribute('data-status') || 'Upcoming';
        console.log('Badge status: ' + status);
        if (status === 'Upcoming') {
            upcoming++;
        } else if (status === 'Ongoing') {
            ongoing++;
        } else if (status === 'Completed') {
            completed++;
        }
    });
    
    // Update the stats display using IDs
    const upcomingElement = document.getElementById('stat-upcoming');
    const ongoingElement = document.getElementById('stat-ongoing');
    const completedElement = document.getElementById('stat-completed');
    
    if (upcomingElement) {
        upcomingElement.textContent = upcoming;
        console.log('Updated stat-upcoming to: ' + upcoming);
    }
    if (ongoingElement) {
        ongoingElement.textContent = ongoing;
        console.log('Updated stat-ongoing to: ' + ongoing);
    }
    if (completedElement) {
        completedElement.textContent = completed;
        console.log('Updated stat-completed to: ' + completed);
    }
    
    console.log('Stats updated - Upcoming: ' + upcoming + ', Ongoing: ' + ongoing + ', Completed: ' + completed);
}

// Update countdowns and status immediately and then every second
// Only update countdowns and check for status changes (don't update on initial load)
setInterval(updateCountdowns, 1000);

// Handle edit button clicks - attach listeners when script loads
function attachEditButtonListeners() {
    document.querySelectorAll('.edit-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const eventId = this.getAttribute('data-event-id');
            const title = this.getAttribute('data-title');
            const description = this.getAttribute('data-description');
            const eventDate = this.getAttribute('data-event-date');
            const eventEndDate = this.getAttribute('data-event-end-date');
            const location = this.getAttribute('data-location');
            
            console.log('Edit clicked for event:', eventId);
            openEditModal(eventId, title, description, eventDate, eventEndDate, location);
        });
    });
}

// Attach listeners when page loads
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', attachEditButtonListeners);
} else {
    attachEditButtonListeners();
}

function openCreateModal() {
    const modal = document.getElementById('createModal');
    modal.classList.remove('hidden');
    // Force display as fallback
    modal.style.display = 'flex';
    console.log('Create Modal opened');
}

function closeCreateModal() {
    const modal = document.getElementById('createModal');
    modal.classList.add('hidden');
    modal.style.display = 'none';
    console.log('Create Modal closed');
}

function openEditModal(eventId, title, description, eventDate, eventEndDate, location) {
    console.log('openEditModal called with:', {eventId, title, description, eventDate, eventEndDate, location});
    
    document.getElementById('editTitle').value = title;
    document.getElementById('editDescription').value = description;
    document.getElementById('editEventDate').value = eventDate;
    document.getElementById('editEventEndDate').value = eventEndDate;
    document.getElementById('editLocation').value = location;
    document.getElementById('editForm').action = '/event/update/' + eventId;
    
    const modal = document.getElementById('editModal');
    modal.classList.remove('hidden');
    // Force display as fallback
    modal.style.display = 'flex';
    console.log('Modal opened for event:', eventId);
}

function closeEditModal() {
    const modal = document.getElementById('editModal');
    modal.classList.add('hidden');
    modal.style.display = 'none';
}
</script>

<?= $this->endSection() ?>
