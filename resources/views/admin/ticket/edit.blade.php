<x-layouts.admin title="Edit Tiket">
    <div class="container mx-auto p-10">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-semibold">Edit Tiket</h1>
            <a href="{{ route('admin.ticket.index') }}" class="btn btn-ghost">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali
            </a>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <form method="POST" action="{{ route('admin.ticket.update', $ticket->id) }}">
                @csrf
                @method('PUT')

                <!-- Event -->
                <div class="form-control w-full mb-4">
                    <label class="label">
                        <span class="label-text font-semibold">Event</span>
                    </label>
                    <select name="event_id" class="select select-bordered w-full @error('event_id') select-error @enderror" required>
                        <option value="" disabled>Pilih Event</option>
                        @foreach ($events as $event)
                            <option value="{{ $event->id }}" {{ $ticket->event_id == $event->id ? 'selected' : '' }}>
                                {{ $event->judul ?? '-' }}
                            </option>
                        @endforeach
                    </select>
                    @error('event_id')
                        <label class="label">
                            <span class="label-text-alt text-error">{{ $message }}</span>
                        </label>
                    @enderror
                </div>

                <!-- Tipe Tiket -->
                <div class="form-control w-full mb-4">
                    <label class="label">
                        <span class="label-text font-semibold">Tipe Tiket</span>
                    </label>
                    <input 
                        type="text" 
                        name="tipe" 
                        value="{{ old('tipe', $ticket->tipe) }}"
                        class="input input-bordered w-full @error('tipe') input-error @enderror" 
                        placeholder="Contoh: VIP, Regular"
                        required
                    >
                    @error('tipe')
                        <label class="label">
                            <span class="label-text-alt text-error">{{ $message }}</span>
                        </label>
                    @enderror
                </div>

                <!-- Harga -->
                <div class="form-control w-full mb-4">
                    <label class="label">
                        <span class="label-text font-semibold">Harga</span>
                    </label>
                    <input 
                        type="number" 
                        name="harga" 
                        value="{{ old('harga', $ticket->harga) }}"
                        class="input input-bordered w-full @error('harga') input-error @enderror" 
                        placeholder="Contoh: 150000"
                        min="0"
                        step="0.01"
                        required
                    >
                    @error('harga')
                        <label class="label">
                            <span class="label-text-alt text-error">{{ $message }}</span>
                        </label>
                    @enderror
                </div>

                <!-- Stok -->
                <div class="form-control w-full mb-4">
                    <label class="label">
                        <span class="label-text font-semibold">Stok</span>
                    </label>
                    <input 
                        type="number" 
                        name="stok" 
                        value="{{ old('stok', $ticket->stok) }}"
                        class="input input-bordered w-full @error('stok') input-error @enderror" 
                        placeholder="Contoh: 100"
                        min="0"
                        required
                    >
                    @error('stok')
                        <label class="label">
                            <span class="label-text-alt text-error">{{ $message }}</span>
                        </label>
                    @enderror
                </div>

                <div class="flex gap-2 mt-6">
                    <button type="submit" class="btn btn-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Simpan Perubahan
                    </button>
                    <a href="{{ route('admin.ticket.index') }}" class="btn btn-ghost">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-layouts.admin>
