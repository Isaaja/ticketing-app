<x-layouts.admin title="Manajemen Tiket">
    <div class="container mx-auto p-10">
        <!-- Success Message -->
        @if (session('success'))
            <div class="alert alert-success mb-4 shadow-lg">
                <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <!-- Error Message -->
        @if ($errors->any())
            <div class="alert alert-error mb-4 shadow-lg">
                <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div>
                    @foreach ($errors->all() as $error)
                        <span>{{ $error }}</span>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="flex justify-between items-center mb-4">
            <h1 class="text-3xl font-semibold">Manajemen Tiket</h1>
            <button class="btn btn-primary" onclick="add_modal.showModal()">
                Tambah Tiket
            </button>            
        </div>         
        <div class="overflow-x-auto rounded-box bg-white p-5 shadow-xs">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Event</th>
                        <th>Tipe</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tickets as $index => $ticket)
                        <tr>
                            <th>{{ $index + 1 }}</th>
                            <td>{{ $ticket->event?->judul ?? '-' }}</td>
                            <td>{{ $ticket->tipe }}</td>
                            <td>{{ number_format($ticket->harga, 0, ',', '.') }}</td>
                            <td>{{ $ticket->stok }}</td>
                            <td>
                                <a href="{{ route('admin.ticket.edit', $ticket->id) }}"
                                    class="btn btn-sm btn-info text-white">Edit</a>
                                <button class="btn btn-sm bg-red-500 text-white" onclick="openDeleteModal(this)"
                                    data-id="{{ $ticket->id }}">Hapus</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Tidak ada tiket tersedia.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <!-- Add Ticket Modal -->
        <dialog id="add_modal" class="modal">
            <form method="POST" action="{{ route('admin.ticket.store') }}" class="modal-box">
                @csrf

                <h3 class="text-lg font-bold mb-4">Tambah Tiket</h3>

                <!-- Event -->
                <div class="form-control w-full mb-4">
                    <label class="label">
                        <span class="label-text">Event</span>
                    </label>
                    <select name="event_id" class="select select-bordered w-full" required>
                        <option value="" disabled selected>Pilih Event</option>
                        @foreach ($events as $event)
                            <option value="{{ $event->id }}">{{ $event->judul ?? '-' }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Tipe Tiket -->
                <div class="form-control w-full mb-4">
                    <label class="label">
                        <span class="label-text">Tipe Tiket</span>
                    </label>
                    <input 
                        type="text" 
                        name="tipe" 
                        class="input input-bordered w-full" 
                        placeholder="Contoh: VIP, Regular"
                        required
                    >
                </div>

                <!-- Harga -->
                <div class="form-control w-full mb-4">
                    <label class="label">
                        <span class="label-text">Harga</span>
                    </label>
                    <input 
                        type="number" 
                        name="harga" 
                        class="input input-bordered w-full" 
                        placeholder="Contoh: 150000"
                        min="0"
                        required
                    >
                </div>

                <!-- Stok -->
                <div class="form-control w-full mb-4">
                    <label class="label">
                        <span class="label-text">Stok</span>
                    </label>
                    <input 
                        type="number" 
                        name="stok" 
                        class="input input-bordered w-full" 
                        placeholder="Contoh: 100"
                        min="0"
                        required
                    >
                </div>

                <div class="modal-action">
                    <button class="btn btn-primary" type="submit">Simpan</button>
                    <button class="btn" type="button" onclick="add_modal.close()">Batal</button>
                </div>
            </form>
        </dialog>

        <!-- Delete Ticket Modal -->
        <dialog id="delete_modal" class="modal">
            <div class="modal-box">
                <h3 class="font-bold text-lg mb-4">Konfirmasi Hapus</h3>
                <p class="py-4">Apakah Anda yakin ingin menghapus tiket ini? Tindakan ini tidak dapat dibatalkan.</p>
                
                <form method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <input type="hidden" id="delete_ticket_id" name="ticket_id">
                    
                    <div class="modal-action">
                        <button type="submit" class="btn bg-red-500 text-white hover:bg-red-600">Hapus</button>
                        <button type="button" class="btn" onclick="delete_modal.close()">Batal</button>
                    </div>
                </form>
            </div>
            <form method="dialog" class="modal-backdrop">
                <button>close</button>
            </form>
        </dialog>
       
        <script>
            function openDeleteModal(button) {
                const id = button.dataset.id;
                const form = document.querySelector('#delete_modal form');
                document.getElementById("delete_ticket_id").value = id;

                // Set action dengan parameter ID
                form.action = `/admin/ticket/${id}`;

                delete_modal.showModal();
            }
        </script>
    </div>
</x-layouts.admin>