@extends('layouts.admin')

@section('title', 'Room Inventory | Admin Dashboard')

@section('content')
    <!-- Main Content Canvas -->
    <main class="flex-1 min-w-0 bg-surface-container-low p-4 sm:p-6 md:p-8 lg:p-12 overflow-y-auto md:h-screen">
        <!-- Page Header -->
        <header class="flex justify-between items-end mb-12">
            <div>
                <span class="text-[11px] uppercase tracking-[0.25em] text-on-surface-variant font-bold mb-2 block">The Emerald Sovereign Administration</span>
                <h1 class="text-4xl font-headline font-extrabold tracking-tighter text-primary">Room Inventory & Units</h1>
            </div>
            <button class="flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-primary to-primary-container text-on-primary rounded-xl font-bold shadow-lg shadow-primary/10 hover:scale-105 active:scale-95 transition-all duration-300" onclick="openAddPanel()">
                <span class="material-symbols-outlined text-[20px]" data-icon="add">add</span>
                <span class="text-sm tracking-wide">Add Room Unit</span>
            </button>
        </header>
        
        <!-- Bento Stats Grid -->
        <section class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-12">
            <div class="md:col-span-2 bg-surface-container-lowest p-8 rounded-2xl shadow-[0_20px_40px_rgba(8,39,23,0.04)] flex flex-col justify-between h-48">
                <div class="flex justify-between items-start">
                    <span class="material-symbols-outlined text-primary p-3 bg-surface-container rounded-xl" data-icon="bed">bed</span>
                    <span class="text-[10px] font-bold uppercase tracking-widest text-secondary">Physical Units</span>
                </div>
                <div>
                    <p class="text-on-surface-variant text-sm mb-1">Total Physical Room Units</p>
                    <p class="text-4xl font-headline font-bold text-primary">{{ $totalStock }} <span class="text-lg font-normal text-on-surface-variant">Units</span></p>
                </div>
            </div>
            <div class="bg-primary p-8 rounded-2xl flex flex-col justify-between h-48">
                <span class="material-symbols-outlined text-tertiary-fixed-dim" data-icon="check_circle">check_circle</span>
                <div>
                    <p class="text-surface-container-low/70 text-sm mb-1">Active Occupancy Rate</p>
                    <p class="text-3xl font-headline font-bold text-surface-container-lowest">{{ $occupancyRate }}%</p>
                </div>
            </div>
            <div class="bg-surface-container-highest p-8 rounded-2xl flex flex-col justify-between h-48">
                <span class="material-symbols-outlined text-primary" data-icon="category">category</span>
                <div>
                    <p class="text-on-surface-variant text-sm mb-1">Room Categories / Types</p>
                    <p class="text-3xl font-headline font-bold text-primary">{{ $roomTypes->count() }}</p>
                </div>
            </div>
        </section>

        <!-- Room Types Summary Cards -->
        <div class="mb-10">
            <h2 class="text-xl font-headline font-bold text-primary mb-4">Categories & Total Stock</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($roomTypes as $type)
                <div class="bg-surface-container-lowest p-6 rounded-2xl border border-outline-variant/15 flex items-center justify-between shadow-sm">
                    <div>
                        <h3 class="font-bold text-on-surface text-base">{{ $type->name }}</h3>
                        <p class="text-xs text-on-surface-variant mt-1">Rp {{ number_format($type->base_price, 0, ',', '.') }} / night</p>
                        <p class="text-xs text-on-surface-variant">Cap: {{ $type->capacity }} persons</p>
                    </div>
                    <div class="text-right">
                        <span class="text-2xl font-headline font-extrabold text-primary">{{ $type->rooms->count() }}</span>
                        <span class="block text-[10px] uppercase font-bold text-on-surface-variant">Units in hotel</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        
        <!-- Wide Table of Physical Units -->
        <div class="bg-surface-container-lowest rounded-3xl overflow-hidden shadow-[0_40px_80px_rgba(8,39,23,0.06)]">
            <div class="p-6 border-b border-surface-container flex justify-between items-center">
                <h2 class="font-headline font-bold text-lg text-primary">All Physical Room Units</h2>
                <span class="text-xs text-on-surface-variant font-medium">Each row is a distinct physical room unit (e.g. Room 101, 102)</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-container-high/50">
                            <th class="px-8 py-5 text-[11px] font-bold uppercase tracking-widest text-on-surface-variant">Room Type</th>
                            <th class="px-8 py-5 text-[11px] font-bold uppercase tracking-widest text-on-surface-variant">Unit Number</th>
                            <th class="px-8 py-5 text-[11px] font-bold uppercase tracking-widest text-on-surface-variant">Daily Rate</th>
                            <th class="px-8 py-5 text-[11px] font-bold uppercase tracking-widest text-on-surface-variant">Today's Status</th>
                            <th class="px-8 py-5 text-[11px] font-bold uppercase tracking-widest text-on-surface-variant text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-container">
                        @forelse($rooms as $room)
                        <tr class="group hover:bg-surface-container-low/40 transition-colors duration-200">
                            <td class="px-8 py-6">
                                <div class="flex items-center gap-4">
                                    @if($room->roomType->image_url ?? false)
                                        <img class="w-16 h-12 rounded-lg object-cover shadow-sm" src="{{ $room->roomType->image_url }}"/>
                                    @else
                                        <div class="w-16 h-12 rounded-lg bg-surface-container flex items-center justify-center text-on-surface-variant shadow-sm">
                                            <span class="material-symbols-outlined text-[20px]" data-icon="image">image</span>
                                        </div>
                                    @endif
                                    <div>
                                        <p class="font-bold text-on-surface">{{ $room->roomType->name ?? 'Room' }}</p>
                                        <p class="text-xs text-on-surface-variant">Capacity: {{ $room->roomType->capacity ?? 2 }} Guests</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-6 font-medium text-primary">
                                <span class="bg-surface-container-high px-3 py-1.5 rounded-lg font-mono font-bold text-xs text-primary">
                                    {{ $room->room_number }}
                                </span>
                            </td>
                            <td class="px-8 py-6 font-headline font-bold text-primary">Rp {{ number_format($room->roomType->base_price ?? 0, 0, ',', '.') }}</td>
                            <td class="px-8 py-6">
                                @if($room->is_occupied_today)
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-error-container text-error">
                                    Occupied Today
                                </span>
                                @else
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-secondary-container text-on-secondary-container">
                                    {{ ucfirst($room->status) }}
                                </span>
                                @endif
                            </td>
                            <td class="px-8 py-6 text-right">
                                <div class="flex justify-end gap-2 opacity-60 group-hover:opacity-100 transition-opacity">
                                    <form action="{{ route('admin.destroy_room', $room->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus unit kamar ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 hover:bg-error-container hover:text-error rounded-lg text-on-surface-variant transition-colors" title="Delete Unit">
                                            <span class="material-symbols-outlined text-[20px]" data-icon="delete">delete</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-8 py-12 text-center text-on-surface-variant italic">No rooms available in inventory.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- Modal Add Room Unit -->
    <div id="addModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
        <div class="bg-surface-container-lowest rounded-2xl max-w-md w-full p-6 shadow-xl">
            <h2 class="font-headline font-bold text-xl text-primary mb-4">Add Physical Room Unit</h2>
            <form action="{{ route('admin.store_room') }}" method="POST">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold uppercase text-on-surface-variant mb-1">Room Category / Type</label>
                        <select name="room_type_id" class="w-full bg-surface-container border-none rounded-xl px-4 py-2.5 text-sm" required>
                            @foreach($roomTypes as $type)
                            <option value="{{ $type->id }}">{{ $type->name }} (Rp {{ number_format($type->base_price, 0, ',', '.') }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-on-surface-variant mb-1">Physical Room Number</label>
                        <input type="text" name="room_number" placeholder="e.g. 101, 102, CAN-01" class="w-full bg-surface-container border-none rounded-xl px-4 py-2.5 text-sm" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-on-surface-variant mb-1">Status</label>
                        <select name="status" class="w-full bg-surface-container border-none rounded-xl px-4 py-2.5 text-sm">
                            <option value="available">Available</option>
                            <option value="maintenance">Maintenance</option>
                        </select>
                    </div>
                </div>
                <div class="flex justify-end gap-3 mt-6">
                    <button type="button" onclick="closeAddPanel()" class="px-4 py-2 text-sm font-semibold text-on-surface-variant hover:bg-surface-container rounded-lg">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-primary text-on-primary text-sm font-bold rounded-lg hover:opacity-90">Save Unit</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openAddPanel() {
            document.getElementById('addModal').classList.remove('hidden');
        }
        function closeAddPanel() {
            document.getElementById('addModal').classList.add('hidden');
        }
    </script>
@endsection
