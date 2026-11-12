<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Book Your Stay | The Sanctuary</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&amp;family=Plus+Jakarta+Sans:wght@300;400;500;600&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
    
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "on-error": "#ffffff",
                        "surface-container": "#efeeea",
                        "tertiary-fixed": "#ffdf9f",
                        "secondary-fixed-dim": "#a1d2aa",
                        "surface-container-low": "#f5f3ef",
                        "tertiary-container": "#483400",
                        "surface-container-highest": "#e4e2de",
                        "on-surface": "#1b1c1a",
                        "primary-fixed": "#c8ebd1",
                        "on-primary-container": "#87a890",
                        "primary-container": "#1f3d2b",
                        "tertiary": "#2e2000",
                        "on-tertiary": "#ffffff",
                        "inverse-on-surface": "#f2f0ec",
                        "on-tertiary-fixed": "#261a00",
                        "on-tertiary-fixed-variant": "#5a430e",
                        "surface-dim": "#dbdad6",
                        "on-surface-variant": "#424843",
                        "secondary-container": "#bcefc5",
                        "on-tertiary-container": "#bb9c5f",
                        "background": "#fbf9f5",
                        "outline": "#727972",
                        "surface-container-high": "#eae8e4",
                        "on-primary": "#ffffff",
                        "outline-variant": "#c2c8c1",
                        "tertiary-fixed-dim": "#e3c281",
                        "on-secondary-container": "#416e4d",
                        "error-container": "#ffdad6",
                        "on-primary-fixed": "#022111",
                        "inverse-surface": "#30312e",
                        "error": "#ba1a1a",
                        "on-error-container": "#93000a",
                        "primary": "#082717",
                        "inverse-primary": "#accfb6",
                        "primary-fixed-dim": "#accfb6",
                        "on-background": "#1b1c1a",
                        "on-secondary": "#ffffff",
                        "secondary": "#3b6847",
                        "on-secondary-fixed": "#00210d",
                        "surface-variant": "#e4e2de",
                        "surface-container-lowest": "#ffffff",
                        "on-primary-fixed-variant": "#2f4d3a",
                        "surface-bright": "#fbf9f5",
                        "surface-tint": "#466551",
                        "secondary-fixed": "#bcefc5",
                        "on-secondary-fixed-variant": "#234f31",
                        "surface": "#fbf9f5"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "fontFamily": {
                        "headline": ["Manrope"],
                        "body": ["Plus Jakarta Sans"],
                        "label": ["Plus Jakarta Sans"]
                    }
                }
            }
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #fbf9f5; }
        h1, h2, h3, h4 { font-family: 'Manrope', sans-serif; }
        .glass-panel {
            background: rgba(251, 249, 245, 0.8);
            backdrop-filter: blur(20px);
        }
    </style>
</head>
<body class="text-on-surface">
    @include('components.navbar')

    <main class="max-w-screen-2xl mx-auto px-4 md:px-12 py-8 md:py-16">
        <div class="flex flex-col md:grid md:grid-cols-[7fr_3fr] gap-16">
            
            <section class="space-y-16">
                
                <div>
                    <span class="font-label text-[11px] uppercase tracking-[0.15em] text-on-surface-variant font-semibold">Your Journey Begins Here</span>
                    <h1 class="text-5xl font-extrabold tracking-tight text-primary mt-4 mb-6 leading-tight">Select Your Sanctuary</h1>
                    <p class="text-on-surface-variant max-w-2xl leading-relaxed">Choose from our curated collection of suites, each designed to foster a profound connection with the natural world.</p>
                </div>
                
              
                <div class="bg-surface-container-low p-4 md:p-10 rounded-xl">
                    <div class="flex justify-between items-center mb-6 md:mb-10">
                        <h2 class="text-xl md:text-2xl font-bold tracking-tight text-primary">Availability Calendar</h2>
                        <div class="flex gap-2 md:gap-4">
                            <button onclick="changeMonth(-1)" class="p-2 hover:bg-surface-container-high rounded-full transition-colors"><span class="material-symbols-outlined">chevron_left</span></button>
                            <span id="calendar-month-year" class="font-semibold text-base md:text-lg py-2">October 2024</span>
                            <button onclick="changeMonth(1)" class="p-2 hover:bg-surface-container-high rounded-full transition-colors"><span class="material-symbols-outlined">chevron_right</span></button>
                        </div>
                    </div>
                    <!-- Calendar Grid -->
                    <div class="overflow-x-auto">
                    <div id="calendar-grid" class="grid grid-cols-7 gap-px bg-outline-variant/10 min-w-[320px]">
                        <!-- Rendered by JS -->
                    </div>
                    </div>
                </div>
                
                <!-- Room Grid -->
                <div class="space-y-10">
                    <div class="flex justify-between items-end border-b border-outline-variant/15 pb-4">
                        <h2 class="text-3xl font-bold tracking-tight text-primary">Available Suites</h2>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        @foreach($rooms as $room)
                        @php
                            $isAvailable = $room->available_stock > 0;
                        @endphp
                        <!-- Card -->
                        <div id="room-card-{{ $room->id }}" class="group {{ $isAvailable ? 'cursor-pointer room-card' : 'opacity-60 cursor-not-allowed grayscale' }}" @if($isAvailable) onclick="selectRoom({{ $room->id }}, '{{ $room->name }}', {{ $room->price }}, '{{ $room->image_url }}', this)" @endif>
                            <div class="image-container overflow-hidden rounded-xl relative aspect-[4/3] mb-6">
                                <img alt="{{ $room->name }}" class="object-cover w-full h-full transition-transform duration-700 {{ $isAvailable ? 'group-hover:scale-105' : '' }}" src="{{ $room->image_url }}"/>
                                @if(!$isAvailable)
                                <div class="sold-out-overlay absolute inset-0 bg-surface/50 flex items-center justify-center backdrop-blur-sm">
                                    <span class="bg-error text-on-error px-6 py-3 rounded-lg font-bold uppercase tracking-widest text-sm shadow-lg">Sold Out</span>
                                </div>
                                @endif
                            </div>
                            <div class="flex justify-between items-start mb-2">
                                <h3 class="text-xl font-bold {{ $isAvailable ? 'group-hover:text-primary-container transition-colors' : '' }}">{{ $room->name }}</h3>
                                <span class="text-lg font-bold text-primary">Rp {{ number_format($room->price, 0, ',', '.') }}<span class="text-xs font-normal text-on-surface-variant">/night</span></span>
                            </div>
                            <p class="text-on-surface-variant text-sm mb-4 leading-relaxed">Experience comfort and luxury with up to {{ $room->capacity }} guests.</p>
                            <div class="flex justify-between items-center text-[10px] uppercase font-bold tracking-tighter text-on-surface-variant">
                                <span class="flex items-center gap-1"><span class="material-symbols-outlined text-sm">person</span> {{ $room->capacity }} Guests</span>
                                <div class="status-container">
                                @if($isAvailable)
                                    @if($room->available_stock <= 2)
                                    <span class="text-error bg-error/10 px-2 py-1 rounded flex items-center gap-1">
                                        <span class="w-1.5 h-1.5 rounded-full bg-error animate-pulse"></span>
                                        Only {{ $room->available_stock }} left
                                    </span>
                                    @else
                                    <span class="text-secondary-variant bg-secondary-container/50 px-2 py-1 rounded flex items-center gap-1">
                                        <span class="w-1.5 h-1.5 rounded-full bg-secondary animate-pulse"></span>
                                        {{ $room->available_stock }} rooms available
                                    </span>
                                    @endif
                                @else
                                <span class="text-error bg-error/10 px-2 py-1 rounded">Sold Out</span>
                                @endif
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </section>
            
            <!-- Right Side: Sticky Panel -->
            <aside class="relative">
                <div class="sticky top-32 glass-panel p-8 rounded-xl border border-outline-variant/15 shadow-2xl shadow-primary/5">
                    <h3 class="text-[11px] uppercase tracking-[0.2em] font-bold text-on-surface-variant mb-8 border-b border-outline-variant/15 pb-4">Reservation Summary</h3>
                    
                    <div class="space-y-8">
                        <!-- Dates Selection -->
                        <div class="flex gap-6">
                            <div class="flex-1">
                                <label class="block text-[10px] uppercase font-bold text-on-surface-variant mb-2">Check-in</label>
                                <div class="bg-surface-container p-3 rounded-lg text-sm font-semibold text-primary" id="summary-checkin">{{ \Carbon\Carbon::parse($checkin)->format('M d, Y') }}</div>
                            </div>
                            <div class="flex-1">
                                <label class="block text-[10px] uppercase font-bold text-on-surface-variant mb-2">Check-out</label>
                                <div class="bg-surface-container p-3 rounded-lg text-sm font-semibold text-primary" id="summary-checkout">{{ \Carbon\Carbon::parse($checkout)->format('M d, Y') }}</div>
                            </div>
                        </div>
                        
                        <!-- Room Details -->
                        <div>
                            <label class="block text-[10px] uppercase font-bold text-on-surface-variant mb-2">Selected Sanctuary</label>
                            <div class="flex items-center gap-4" id="selected-room-info" style="display: none;">
                                <div class="w-16 h-16 rounded overflow-hidden">
                                    <img id="summary-image" class="w-full h-full object-cover" src=""/>
                                </div>
                                <div>
                                    <h4 id="summary-name" class="font-bold text-primary"></h4>
                                    <span id="summary-nights" class="text-xs text-on-surface-variant"></span>
                                </div>
                            </div>
                            <div id="no-room-selected" class="text-sm text-on-surface-variant italic py-4">
                                Please select a room from the list.
                            </div>
                        </div>
                        
                        <!-- Price Breakdown -->
                        <div class="space-y-3 pt-6 border-t border-outline-variant/15" id="price-breakdown" style="display: none;">
                            <div class="flex justify-between text-sm">
                                <span class="text-on-surface-variant">Nightly Rate</span>
                                <span class="font-medium" id="summary-rate"></span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-on-surface-variant">Taxes &amp; Service Fees (10%)</span>
                                <span class="font-medium" id="summary-tax"></span>
                            </div>
                            <div class="flex justify-between text-xl font-bold pt-4 text-primary">
                                <span>Total Price</span>
                                <span id="summary-total"></span>
                            </div>
                        </div>
                        
                        <!-- Form to submit to Booking -->
                        <form action="{{ route('booking.create') }}" method="GET" id="booking-form">
                            <input type="hidden" name="room_id" id="input-room-id">
                            <input type="hidden" name="checkin" id="input-checkin" value="{{ $checkin }}">
                            <input type="hidden" name="checkout" id="input-checkout" value="{{ $checkout }}">
                            
                            <button type="submit" id="continue-btn" disabled class="block w-full mt-6 bg-gradient-to-r from-primary to-primary-container text-on-primary py-5 rounded-lg font-bold tracking-tight transition-all shadow-lg shadow-primary/10 opacity-50 cursor-not-allowed">
                                Continue Booking
                            </button>
                        </form>
                        <p class="text-center mt-2 text-[10px] text-on-surface-variant uppercase tracking-wider">No immediate payment required</p>
                    </div>
                </div>
            </aside>
        </div>
    </main>

    <script>
        try {
            let checkinDateStr = "{{ $checkin }}";
            let checkoutDateStr = "{{ $checkout }}";
            let bookedDatesPerRoom = {!! json_encode($bookedDatesPerRoom ?? []) !!};
            let dailyUsage = {!! json_encode($dailyUsage ?? []) !!};
            let roomsData = {!! json_encode($rooms->mapWithKeys(function ($room) {
                return [$room->id => [
                    'id' => $room->id,
                    'name' => $room->name,
                    'price' => $room->price,
                    'image_url' => $room->image_url,
                    'stock' => $room->stock,
                ]];
            })) !!};
            
            function parseDateString(str) {
                if (!str) return null;
                let parts = str.split('-');
                if (parts.length !== 3) return null;
                return new Date(parseInt(parts[0]), parseInt(parts[1]) - 1, parseInt(parts[2]));
            }

            let checkinDate = parseDateString(checkinDateStr) || new Date();
            let checkoutDate = parseDateString(checkoutDateStr) || new Date(new Date().getTime() + 86400000);
            let nights = Math.ceil(Math.abs(checkoutDate - checkinDate) / (1000 * 60 * 60 * 24)) || 1;

            let currentDate = new Date(checkinDate.getTime());
            let currentMonth = currentDate.getMonth();
            let currentYear = currentDate.getFullYear();
            let selectionStep = 0; // 0 = ready for checkin, 1 = ready for checkout

            let selectedRoomPrice = 0;

            function formatDisplayDate(d) {
                const months = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
                return `${months[d.getMonth()]} ${String(d.getDate()).padStart(2, '0')}, ${d.getFullYear()}`;
            }

            function formatDateInput(d) {
                return `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;
            }

            function formatRupiah(amount) {
                return "Rp " + amount.toLocaleString('id-ID', { minimumFractionDigits: 0, maximumFractionDigits: 0 });
            }

            function updateNightsAndPrice() {
                if (checkinDate) {
                    document.getElementById('summary-checkin').innerText = formatDisplayDate(checkinDate);
                    document.getElementById('input-checkin').value = formatDateInput(checkinDate);
                } else {
                    document.getElementById('summary-checkin').innerText = "Select date";
                    document.getElementById('input-checkin').value = "";
                }

                if (checkoutDate) {
                    document.getElementById('summary-checkout').innerText = formatDisplayDate(checkoutDate);
                    document.getElementById('input-checkout').value = formatDateInput(checkoutDate);
                } else {
                    document.getElementById('summary-checkout').innerText = "Select date";
                    document.getElementById('input-checkout').value = "";
                }

                if (checkinDate && checkoutDate) {
                    nights = Math.ceil(Math.abs(checkoutDate - checkinDate) / (1000 * 60 * 60 * 24)) || 1;
                    
                    if (selectedRoomPrice > 0) {
                        const subtotal = selectedRoomPrice * nights;
                        const tax = subtotal * 0.10;
                        const total = subtotal + tax;

                        document.getElementById('summary-nights').innerText = `${nights} Night${nights > 1 ? 's' : ''}`;
                        document.getElementById('summary-rate').innerText = formatRupiah(selectedRoomPrice);
                        document.getElementById('summary-tax').innerText = formatRupiah(tax);
                        document.getElementById('summary-total').innerText = formatRupiah(total);
                    }
                } else if (selectedRoomPrice > 0) {
                    document.getElementById('summary-nights').innerText = "-";
                    document.getElementById('summary-rate').innerText = "-";
                    document.getElementById('summary-tax').innerText = "-";
                    document.getElementById('summary-total').innerText = "-";
                }
            }

            // Expose globally for HTML onclick attributes
            window.changeMonth = function(delta) {
                currentMonth += delta;
                if (currentMonth > 11) {
                    currentMonth = 0;
                    currentYear++;
                } else if (currentMonth < 0) {
                    currentMonth = 11;
                    currentYear--;
                }
                renderCalendar();
            };

            window.handleDateClick = function(timeMs) {
                const today = new Date();
                today.setHours(0, 0, 0, 0);
                if (timeMs < today.getTime()) return;

                const dateObj = new Date(timeMs);
                
                if (selectionStep === 0 || (selectionStep === 1 && timeMs <= checkinDate.getTime())) {
                    checkinDate = dateObj;
                    checkoutDate = null;
                    selectionStep = 1;
                } else if (selectionStep === 1) {
                    checkoutDate = dateObj;
                    selectionStep = 0;
                }
                updateNightsAndPrice();
                renderCalendar();
                updateRoomCards();
            };

            function updateRoomCards() {
                if (!checkinDate || !checkoutDate) return;
                
                let checkInTime = checkinDate.getTime();
                let checkOutTime = checkoutDate.getTime();

                let currentlySelectedRoomId = document.getElementById('input-room-id').value;
                let isCurrentlySelectedRoomStillAvailable = true;
                
                for (let roomId in roomsData) {
                    let room = roomsData[roomId];
                    let maxUsage = 0;
                    
                    for (let d = new Date(checkInTime); d < checkOutTime; d.setDate(d.getDate() + 1)) {
                        let dateStr = formatDateInput(d);
                        let usage = 0;
                        if (dailyUsage[roomId] && dailyUsage[roomId][dateStr]) {
                            usage = dailyUsage[roomId][dateStr];
                        }
                        if (usage > maxUsage) {
                            maxUsage = usage;
                        }
                    }
                    
                    let availableStock = Math.max(0, room.stock - maxUsage);
                    let isAvailable = availableStock > 0;
                    
                    let card = document.getElementById('room-card-' + roomId);
                    if (!card) continue;
                    
                    let imageContainer = card.querySelector('.image-container');
                    let statusContainer = card.querySelector('.status-container');
                    
                    if (isAvailable) {
                        card.classList.remove('opacity-60', 'cursor-not-allowed', 'grayscale');
                        card.classList.add('cursor-pointer', 'room-card');
                        card.onclick = function() {
                            selectRoom(room.id, room.name, room.price, room.image_url, card);
                        };
                        
                        let img = imageContainer.querySelector('img');
                        if (img) img.classList.add('group-hover:scale-105');
                        
                        let soldOutOverlay = imageContainer.querySelector('.sold-out-overlay');
                        if (soldOutOverlay) soldOutOverlay.style.display = 'none';
                        
                        let title = card.querySelector('h3');
                        if (title) title.classList.add('group-hover:text-primary-container', 'transition-colors');
                        
                        if (availableStock <= 2) {
                            statusContainer.innerHTML = `<span class="text-error bg-error/10 px-2 py-1 rounded flex items-center gap-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-error animate-pulse"></span>
                                Only ${availableStock} left
                            </span>`;
                        } else {
                            statusContainer.innerHTML = `<span class="text-secondary-variant bg-secondary-container/50 px-2 py-1 rounded flex items-center gap-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-secondary animate-pulse"></span>
                                ${availableStock} rooms available
                            </span>`;
                        }
                        
                    } else {
                        card.classList.add('opacity-60', 'cursor-not-allowed', 'grayscale');
                        card.classList.remove('cursor-pointer', 'room-card', 'ring-4', 'ring-primary');
                        card.onclick = null;
                        
                        let img = imageContainer.querySelector('img');
                        if (img) img.classList.remove('group-hover:scale-105');
                        
                        let soldOutOverlay = imageContainer.querySelector('.sold-out-overlay');
                        if (soldOutOverlay) {
                            soldOutOverlay.style.display = 'flex';
                        } else {
                            imageContainer.insertAdjacentHTML('beforeend', `
                            <div class="sold-out-overlay absolute inset-0 bg-surface/50 flex items-center justify-center backdrop-blur-sm">
                                <span class="bg-error text-on-error px-6 py-3 rounded-lg font-bold uppercase tracking-widest text-sm shadow-lg">Sold Out</span>
                            </div>`);
                        }
                        
                        let title = card.querySelector('h3');
                        if (title) title.classList.remove('group-hover:text-primary-container', 'transition-colors');
                        
                        statusContainer.innerHTML = `<span class="text-error bg-error/10 px-2 py-1 rounded">Sold Out</span>`;

                        if (currentlySelectedRoomId == roomId) {
                            isCurrentlySelectedRoomStillAvailable = false;
                        }
                    }
                }

                if (!isCurrentlySelectedRoomStillAvailable && currentlySelectedRoomId) {
                    document.getElementById('input-room-id').value = '';
                    document.getElementById('no-room-selected').style.display = 'block';
                    document.getElementById('selected-room-info').style.display = 'none';
                    document.getElementById('price-breakdown').style.display = 'none';
                    
                    const btn = document.getElementById('continue-btn');
                    btn.disabled = true;
                    btn.classList.add('opacity-50', 'cursor-not-allowed');
                    btn.classList.remove('hover:opacity-90', 'active:scale-[0.98]');

                    selectedRoomPrice = 0;
                    updateNightsAndPrice();
                    renderCalendar(); // re-render calendar to clear fully booked highlights for the deselected room
                }
            }

            function renderCalendar() {
                const grid = document.getElementById('calendar-grid');
                grid.innerHTML = '';
                
                const monthNames = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
                document.getElementById('calendar-month-year').innerText = `${monthNames[currentMonth]} ${currentYear}`;

                const days = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
                days.forEach(day => {
                    grid.insertAdjacentHTML('beforeend', `<div class="bg-surface-container-low py-4 text-center font-label text-[10px] uppercase tracking-widest text-on-surface-variant">${day}</div>`);
                });

                const firstDay = new Date(currentYear, currentMonth, 1).getDay();
                const daysInMonth = new Date(currentYear, currentMonth + 1, 0).getDate();
                const prevMonthDays = new Date(currentYear, currentMonth, 0).getDate();

                for (let i = 0; i < firstDay; i++) {
                    grid.insertAdjacentHTML('beforeend', `<div class="bg-surface-container-low h-24 p-3 opacity-30 text-on-surface-variant cursor-not-allowed">${prevMonthDays - firstDay + i + 1}</div>`);
                }

                const today = new Date();
                today.setHours(0, 0, 0, 0);

                for (let i = 1; i <= daysInMonth; i++) {
                    const dateObj = new Date(currentYear, currentMonth, i);
                    const time = dateObj.getTime();
                    
                    let isCheckin = checkinDate && time === checkinDate.getTime();
                    let isCheckout = checkoutDate && time === checkoutDate.getTime();
                    let isInRange = checkinDate && checkoutDate && time > checkinDate.getTime() && time < checkoutDate.getTime();
                    
                    let cellClass = "bg-surface-container-low h-24 p-3 hover:bg-surface-container-high transition-colors cursor-pointer text-on-surface-variant";
                    let innerHtml = `<span class="text-sm font-bold">${i}</span>`;
                    
                    let dateStr = dateObj.getFullYear() + '-' + String(dateObj.getMonth() + 1).padStart(2, '0') + '-' + String(dateObj.getDate()).padStart(2, '0');
                    let isFullyBooked = false;
                    let selectedRoomId = document.getElementById('input-room-id').value;
                    if (selectedRoomId && bookedDatesPerRoom[selectedRoomId]) {
                        if (bookedDatesPerRoom[selectedRoomId].includes(dateStr)) {
                            isFullyBooked = true;
                        }
                    }

                    const isPastDate = time < today.getTime();

                    if (isPastDate) {
                        cellClass = "bg-surface-container-low h-24 p-3 opacity-30 text-on-surface-variant cursor-not-allowed";
                        innerHtml = `<span class="text-sm font-bold">${i}</span>`;
                        grid.insertAdjacentHTML('beforeend', `<div class="${cellClass}">${innerHtml}</div>`);
                    } else if (isFullyBooked) {
                        cellClass = "bg-error/10 h-24 p-3 flex flex-col items-center justify-center opacity-70 cursor-not-allowed border border-error/20";
                        innerHtml = `<span class="text-sm font-bold text-error line-through">${i}</span><span class="text-[9px] uppercase tracking-tighter text-error mt-1">Booked</span>`;
                        grid.insertAdjacentHTML('beforeend', `<div class="${cellClass}">${innerHtml}</div>`);
                    } else {
                        if (isCheckin) {
                            cellClass = "bg-primary text-on-primary h-24 p-3 rounded-l-lg flex flex-col justify-between cursor-pointer";
                            innerHtml = `<span class="text-sm font-bold">${i}</span><span class="text-[9px] uppercase tracking-tighter">Check-in</span>`;
                        } else if (isCheckout) {
                            cellClass = "bg-primary text-on-primary h-24 p-3 rounded-r-lg flex flex-col justify-between items-end cursor-pointer";
                            innerHtml = `<span class="text-sm font-bold">${i}</span><span class="text-[9px] uppercase tracking-tighter">Check-out</span>`;
                        } else if (isInRange) {
                            cellClass = "bg-primary/90 text-on-primary h-24 p-3 flex items-center justify-center cursor-pointer";
                        }
                        grid.insertAdjacentHTML('beforeend', `<div class="${cellClass}" onclick="handleDateClick(${time})">${innerHtml}</div>`);
                    }
                }

                const totalCells = firstDay + daysInMonth;
                const remaining = (7 - (totalCells % 7)) % 7;
                for (let i = 1; i <= remaining; i++) {
                    grid.insertAdjacentHTML('beforeend', `<div class="bg-surface-container-low h-24 p-3 opacity-30 text-on-surface-variant cursor-not-allowed">${i}</div>`);
                }
            }

            window.selectRoom = function(id, name, price, imageUrl, element) {
                document.getElementById('no-room-selected').style.display = 'none';
                document.getElementById('selected-room-info').style.display = 'flex';
                document.getElementById('price-breakdown').style.display = 'block';
                
                selectedRoomPrice = price;
                
                document.getElementById('summary-image').src = imageUrl;
                document.getElementById('summary-name').innerText = name;
                
                updateNightsAndPrice();

                document.getElementById('input-room-id').value = id;
                
                const btn = document.getElementById('continue-btn');
                btn.disabled = false;
                btn.classList.remove('opacity-50', 'cursor-not-allowed');
                btn.classList.add('hover:opacity-90', 'active:scale-[0.98]');

                document.querySelectorAll('.room-card').forEach(card => card.classList.remove('ring-4', 'ring-primary'));
                if(element) {
                    element.classList.add('ring-4', 'ring-primary');
                }
                
                // Re-render calendar to show fully booked dates for this room
                renderCalendar();
            };

            // Initialize calendar and summary
            updateNightsAndPrice();
            renderCalendar();
            
        } catch (error) {
            console.error("Calendar Initialization Error:", error);
            alert("Terjadi kesalahan sistem saat memuat kalender. " + error.message);
        }
    </script>

    <x-footer />
</body>
</html>
