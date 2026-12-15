@php
    $isEdit = $destination->exists;
    $existingImageUrl = $isEdit ? $destination->resolvedImageUrl() : null;
    $selectedFacilities = old('facilities');

    if (! is_array($selectedFacilities)) {
        $selectedFacilities = [];
        foreach (array_keys($facilityLabels) as $key) {
            if ($destination->hasFacility($key)) {
                $selectedFacilities[] = $key;
            }
        }
    }
@endphp

<div class="space-y-6">
    {{-- 01. Informasi Dasar --}}
    <section class="rounded-xl border border-[#DCE4DF] bg-white p-5 sm:p-6">
        <h2 class="border-b border-[#E8EEEA] pb-3 font-serif text-lg font-semibold text-[#1E2A26]">
            <span class="mr-2 font-mono text-xs text-[#1F5E4D]">01</span>
            Informasi Utama Destinasi
        </h2>

        <div class="mt-4 grid gap-4 md:grid-cols-2">
            <div>
                <label for="name" class="mb-1.5 block font-mono text-[11px] font-semibold tracking-wider text-[#5A6B64] uppercase">
                    Nama Destinasi <span class="text-[#9E3F3B]">*</span>
                </label>
                <input
                    id="name"
                    type="text"
                    name="name"
                    value="{{ old('name', $destination->name) }}"
                    required
                    placeholder="Contoh: Pantai Lhoknga"
                    class="w-full rounded-lg border border-[#DCE4DF] bg-[#FAFBF9] px-3.5 py-2.5 text-sm text-[#1E2A26] focus:border-[#1F5E4D] focus:bg-white focus:ring-1 focus:ring-[#1F5E4D] focus:outline-none"
                >
                @error('name')
                    <p class="mt-1 text-xs text-[#9E3F3B]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="slug" class="mb-1.5 block font-mono text-[11px] font-semibold tracking-wider text-[#5A6B64] uppercase">
                    Slug URL <span class="font-normal normal-case text-[#86948D]">(otomatis jika kosong)</span>
                </label>
                <input
                    id="slug"
                    type="text"
                    name="slug"
                    value="{{ old('slug', $destination->slug) }}"
                    placeholder="pantai-lhoknga"
                    class="w-full rounded-lg border border-[#DCE4DF] bg-[#FAFBF9] px-3.5 py-2.5 font-mono text-sm text-[#1E2A26] focus:border-[#1F5E4D] focus:bg-white focus:ring-1 focus:ring-[#1F5E4D] focus:outline-none"
                >
                @error('slug')
                    <p class="mt-1 text-xs text-[#9E3F3B]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="regency_id" class="mb-1.5 block font-mono text-[11px] font-semibold tracking-wider text-[#5A6B64] uppercase">
                    Kabupaten / Kota <span class="text-[#9E3F3B]">*</span>
                </label>
                <select
                    id="regency_id"
                    name="regency_id"
                    required
                    class="w-full rounded-lg border border-[#DCE4DF] bg-[#FAFBF9] px-3.5 py-2.5 text-sm text-[#1E2A26] focus:border-[#1F5E4D] focus:bg-white focus:ring-1 focus:ring-[#1F5E4D] focus:outline-none"
                >
                    <option value="">-- Pilih Kabupaten/Kota --</option>
                    @foreach ($regencies as $regency)
                        <option value="{{ $regency->id }}" @selected((int) old('regency_id', $destination->regency_id) === $regency->id)>
                            {{ $regency->name }}
                        </option>
                    @endforeach
                </select>
                @error('regency_id')
                    <p class="mt-1 text-xs text-[#9E3F3B]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="category_id" class="mb-1.5 block font-mono text-[11px] font-semibold tracking-wider text-[#5A6B64] uppercase">
                    Kategori Wisata <span class="text-[#9E3F3B]">*</span>
                </label>
                <select
                    id="category_id"
                    name="category_id"
                    required
                    class="w-full rounded-lg border border-[#DCE4DF] bg-[#FAFBF9] px-3.5 py-2.5 text-sm text-[#1E2A26] focus:border-[#1F5E4D] focus:bg-white focus:ring-1 focus:ring-[#1F5E4D] focus:outline-none"
                >
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((int) old('category_id', $destination->category_id) === $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="mt-1 text-xs text-[#9E3F3B]">{{ $message }}</p>
                @enderror
            </div>

            <div class="md:col-span-2">
                <label for="description" class="mb-1.5 block font-mono text-[11px] font-semibold tracking-wider text-[#5A6B64] uppercase">
                    Deskripsi Singkat <span class="text-[#9E3F3B]">*</span>
                </label>
                <textarea
                    id="description"
                    name="description"
                    rows="3"
                    required
                    placeholder="Jelaskan daya tarik utama dan konteks wisata lokasi ini..."
                    class="w-full rounded-lg border border-[#DCE4DF] bg-[#FAFBF9] px-3.5 py-2.5 text-sm text-[#1E2A26] focus:border-[#1F5E4D] focus:bg-white focus:ring-1 focus:ring-[#1F5E4D] focus:outline-none"
                >{{ old('description', $destination->description) }}</textarea>
                @error('description')
                    <p class="mt-1 text-xs text-[#9E3F3B]">{{ $message }}</p>
                @enderror
            </div>

            <div class="md:col-span-2">
                <label for="address" class="mb-1.5 block font-mono text-[11px] font-semibold tracking-wider text-[#5A6B64] uppercase">
                    Alamat Lengkap <span class="text-[#9E3F3B]">*</span>
                </label>
                <input
                    id="address"
                    type="text"
                    name="address"
                    value="{{ old('address', $destination->address) }}"
                    required
                    placeholder="Gampong / Jalan, Kecamatan, Kabupaten/Kota, Aceh"
                    class="w-full rounded-lg border border-[#DCE4DF] bg-[#FAFBF9] px-3.5 py-2.5 text-sm text-[#1E2A26] focus:border-[#1F5E4D] focus:bg-white focus:ring-1 focus:ring-[#1F5E4D] focus:outline-none"
                >
                @error('address')
                    <p class="mt-1 text-xs text-[#9E3F3B]">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </section>

    {{-- 02. Tiket, Jam Buka & Koordinat Peta --}}
    <section class="rounded-xl border border-[#DCE4DF] bg-white p-5 sm:p-6">
        <h2 class="border-b border-[#E8EEEA] pb-3 font-serif text-lg font-semibold text-[#1E2A26]">
            <span class="mr-2 font-mono text-xs text-[#1F5E4D]">02</span>
            Tiket, Jam Buka &amp; Koordinat GPS
        </h2>

        <div class="mt-4 grid gap-4 md:grid-cols-2">
            <div>
                <label for="ticket_price" class="mb-1.5 block font-mono text-[11px] font-semibold tracking-wider text-[#5A6B64] uppercase">
                    Harga Tiket Masuk <span class="text-[#9E3F3B]">*</span>
                </label>
                <input
                    id="ticket_price"
                    type="text"
                    name="ticket_price"
                    value="{{ old('ticket_price', $destination->ticket_price) }}"
                    required
                    placeholder="Contoh: Rp 5.000/orang atau Gratis (Parkir motor Rp 2.000)"
                    class="w-full rounded-lg border border-[#DCE4DF] bg-[#FAFBF9] px-3.5 py-2.5 text-sm text-[#1E2A26] focus:border-[#1F5E4D] focus:bg-white focus:ring-1 focus:ring-[#1F5E4D] focus:outline-none"
                >
                @error('ticket_price')
                    <p class="mt-1 text-xs text-[#9E3F3B]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="opening_hours" class="mb-1.5 block font-mono text-[11px] font-semibold tracking-wider text-[#5A6B64] uppercase">
                    Jam Operasional <span class="text-[#9E3F3B]">*</span>
                </label>
                <input
                    id="opening_hours"
                    type="text"
                    name="opening_hours"
                    value="{{ old('opening_hours', $destination->opening_hours) }}"
                    required
                    placeholder="Contoh: 07.00 - 18.30 WIB"
                    class="w-full rounded-lg border border-[#DCE4DF] bg-[#FAFBF9] px-3.5 py-2.5 text-sm text-[#1E2A26] focus:border-[#1F5E4D] focus:bg-white focus:ring-1 focus:ring-[#1F5E4D] focus:outline-none"
                >
                @error('opening_hours')
                    <p class="mt-1 text-xs text-[#9E3F3B]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="latitude" class="mb-1.5 block font-mono text-[11px] font-semibold tracking-wider text-[#5A6B64] uppercase">
                    Latitude (Koordinat Peta)
                </label>
                <input
                    id="latitude"
                    type="number"
                    step="any"
                    name="latitude"
                    value="{{ old('latitude', $destination->latitude) }}"
                    placeholder="Contoh: 5.5536310"
                    class="w-full rounded-lg border border-[#DCE4DF] bg-[#FAFBF9] px-3.5 py-2.5 font-mono text-sm text-[#1E2A26] focus:border-[#1F5E4D] focus:bg-white focus:ring-1 focus:ring-[#1F5E4D] focus:outline-none"
                >
                @error('latitude')
                    <p class="mt-1 text-xs text-[#9E3F3B]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="longitude" class="mb-1.5 block font-mono text-[11px] font-semibold tracking-wider text-[#5A6B64] uppercase">
                    Longitude (Koordinat Peta)
                </label>
                <input
                    id="longitude"
                    type="number"
                    step="any"
                    name="longitude"
                    value="{{ old('longitude', $destination->longitude) }}"
                    placeholder="Contoh: 95.3171926"
                    class="w-full rounded-lg border border-[#DCE4DF] bg-[#FAFBF9] px-3.5 py-2.5 font-mono text-sm text-[#1E2A26] focus:border-[#1F5E4D] focus:bg-white focus:ring-1 focus:ring-[#1F5E4D] focus:outline-none"
                >
                @error('longitude')
                    <p class="mt-1 text-xs text-[#9E3F3B]">{{ $message }}</p>
                @enderror
            </div>

            <div class="md:col-span-2">
                <p class="mb-2 text-xs font-medium text-[#5A6B64]">
                    Pilih Titik Lokasi di Peta (klik pada peta untuk mengisi Latitude &amp; Longitude secara presisi):
                </p>
                <div id="admin-coordinate-picker" class="h-60 w-full overflow-hidden rounded-lg border border-[#DCE4DF] bg-[#EDF2EF] sm:h-64"></div>
            </div>
        </div>
    </section>

    {{-- 03. Fasilitas Publik (Checkbox) --}}
    <section class="rounded-xl border border-[#DCE4DF] bg-white p-5 sm:p-6">
        <div class="border-b border-[#E8EEEA] pb-3">
            <h2 class="font-serif text-lg font-semibold text-[#1E2A26]">
                <span class="mr-2 font-mono text-xs text-[#1F5E4D]">03</span>
                Ketersediaan Fasilitas Publik &amp; Akses
            </h2>
            <p class="mt-0.5 text-xs text-[#5A6B64]">Centang seluruh fasilitas yang tersedia di lokasi destinasi.</p>
        </div>

        <div class="mt-4 grid gap-2.5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($facilityLabels as $facilityKey => $facilityLabel)
                <label class="flex min-h-[44px] cursor-pointer items-center gap-3 rounded-lg border border-[#DCE4DF] bg-[#EDF2EF] px-4 py-2.5 text-sm font-medium text-[#1E2A26] transition hover:border-[#1F5E4D]">
                    <input
                        type="checkbox"
                        name="facilities[]"
                        value="{{ $facilityKey }}"
                        @checked(in_array($facilityKey, $selectedFacilities, true))
                        class="h-4 w-4 rounded border-[#B7C4BD] text-[#1F5E4D] focus:ring-[#1F5E4D]"
                    >
                    <span>{{ $facilityLabel }}</span>
                </label>
            @endforeach
        </div>

        <div class="mt-4">
            <label for="facilities_notes" class="mb-1.5 block font-mono text-[11px] font-semibold tracking-wider text-[#5A6B64] uppercase">
                Catatan Detail Fasilitas (Opsional)
            </label>
            <textarea
                id="facilities_notes"
                name="facilities_notes"
                rows="2"
                placeholder="Contoh: Tersedia tempat wudhu terpisah, kamar bilas berbayar Rp 3.000, dan lahan parkir teduh."
                class="w-full rounded-lg border border-[#DCE4DF] bg-[#FAFBF9] px-3.5 py-2.5 text-sm text-[#1E2A26] focus:border-[#1F5E4D] focus:bg-white focus:ring-1 focus:ring-[#1F5E4D] focus:outline-none"
            >{{ old('facilities_notes', $destination->facilities['notes'] ?? '') }}</textarea>
            @error('facilities_notes')
                <p class="mt-1 text-xs text-[#9E3F3B]">{{ $message }}</p>
            @enderror
        </div>
    </section>

    {{-- 04. Panduan Lapangan --}}
    <section class="space-y-4 rounded-xl border border-[#DCE4DF] bg-white p-5 sm:p-6">
        <h2 class="border-b border-[#E8EEEA] pb-3 font-serif text-lg font-semibold text-[#1E2A26]">
            <span class="mr-2 font-mono text-xs text-[#1F5E4D]">04</span>
            Panduan Lapangan, Aturan Syariat &amp; Transportasi
        </h2>

        <div>
            <label for="road_access" class="mb-1.5 block font-mono text-[11px] font-semibold tracking-wider text-[#5A6B64] uppercase">
                Kondisi &amp; Akses Jalan <span class="text-[#9E3F3B]">*</span>
            </label>
            <textarea
                id="road_access"
                name="road_access"
                rows="3"
                required
                placeholder="Jelaskan kondisi aspal, tanjakan/tikungan, serta kelayakan untuk motor, mobil, atau bus wisata..."
                class="w-full rounded-lg border border-[#DCE4DF] bg-[#FAFBF9] px-3.5 py-2.5 text-sm text-[#1E2A26] focus:border-[#1F5E4D] focus:bg-white focus:ring-1 focus:ring-[#1F5E4D] focus:outline-none"
            >{{ old('road_access', $destination->road_access) }}</textarea>
            @error('road_access')
                <p class="mt-1 text-xs text-[#9E3F3B]">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="local_rules" class="mb-1.5 block font-mono text-[11px] font-semibold tracking-wider text-[#5A6B64] uppercase">
                Aturan Lokal &amp; Etika Syariat <span class="text-[#9E3F3B]">*</span>
            </label>
            <textarea
                id="local_rules"
                name="local_rules"
                rows="3"
                required
                placeholder="Tuliskan etika berpakaian, aturan syariat setempat, larangan membuang sampah, atau batas waktu malam..."
                class="w-full rounded-lg border border-[#DCE4DF] bg-[#FAFBF9] px-3.5 py-2.5 text-sm text-[#1E2A26] focus:border-[#1F5E4D] focus:bg-white focus:ring-1 focus:ring-[#1F5E4D] focus:outline-none"
            >{{ old('local_rules', $destination->local_rules) }}</textarea>
            @error('local_rules')
                <p class="mt-1 text-xs text-[#9E3F3B]">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="transport_guide" class="mb-1.5 block font-mono text-[11px] font-semibold tracking-wider text-[#5A6B64] uppercase">
                Panduan Transportasi Menuju Lokasi <span class="text-[#9E3F3B]">*</span>
            </label>
            <textarea
                id="transport_guide"
                name="transport_guide"
                rows="3"
                required
                placeholder="Jelaskan rute transportasi dari bandara, pelabuhan, atau pusat kota (Trans Koetaradja, kapal feri, sewa motor, dll)..."
                class="w-full rounded-lg border border-[#DCE4DF] bg-[#FAFBF9] px-3.5 py-2.5 text-sm text-[#1E2A26] focus:border-[#1F5E4D] focus:bg-white focus:ring-1 focus:ring-[#1F5E4D] focus:outline-none"
            >{{ old('transport_guide', $destination->transport_guide) }}</textarea>
            @error('transport_guide')
                <p class="mt-1 text-xs text-[#9E3F3B]">{{ $message }}</p>
            @enderror
        </div>
    </section>

    {{-- 05. Upload Gambar --}}
    <section class="rounded-xl border border-[#DCE4DF] bg-white p-5 sm:p-6">
        <div class="border-b border-[#E8EEEA] pb-3">
            <h2 class="font-serif text-lg font-semibold text-[#1E2A26]">
                <span class="mr-2 font-mono text-xs text-[#1F5E4D]">05</span>
                Foto Destinasi
            </h2>
            <p class="mt-0.5 text-xs text-[#5A6B64]">Format JPG, JPEG, PNG, atau WEBP (maksimal 2 MB). Disimpan ke <code class="font-mono">storage/app/public/destinations</code>.</p>
        </div>

        <div class="mt-4 flex flex-col gap-4 sm:flex-row sm:items-start">
            @if ($existingImageUrl)
                <div class="shrink-0">
                    <img
                        src="{{ $existingImageUrl }}"
                        alt="{{ $destination->name }}"
                        class="h-28 w-44 rounded-lg border border-[#DCE4DF] object-cover"
                    >
                    <label class="mt-2 inline-flex items-center gap-2 text-xs font-medium text-[#9E3F3B] cursor-pointer">
                        <input type="checkbox" name="remove_image" value="1" class="h-4 w-4 rounded border-[#DCE4DF] text-[#9E3F3B] focus:ring-[#9E3F3B]">
                        <span>Hapus gambar saat ini</span>
                    </label>
                </div>
            @endif

            <div class="flex-1">
                <input
                    id="image"
                    type="file"
                    name="image"
                    accept="image/jpeg,image/png,image/webp"
                    class="block w-full rounded-lg border border-[#DCE4DF] bg-[#EDF2EF] text-sm text-[#1E2A26] file:mr-4 file:rounded-l-lg file:border-0 file:bg-[#1F5E4D] file:px-4 file:py-2.5 file:text-xs file:font-semibold file:text-white hover:file:bg-[#184B3D] cursor-pointer"
                >
                @error('image')
                    <p class="mt-1 text-xs text-[#9E3F3B]">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </section>

    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-end">
        <a
            href="{{ route('admin.destinations.index') }}"
            class="inline-flex min-h-[42px] items-center justify-center rounded-lg border border-[#DCE4DF] bg-white px-5 py-2.5 text-xs font-semibold text-[#1E2A26] transition hover:bg-[#EDF2EF]"
        >
            Batal
        </a>
        <button
            type="submit"
            class="min-h-[42px] rounded-lg bg-[#1F5E4D] px-6 py-2.5 text-xs font-semibold tracking-wide text-white uppercase transition hover:bg-[#184B3D] cursor-pointer"
        >
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Destinasi Baru' }}
        </button>
    </div>
</div>

@push('styles')
    <link
        rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
        crossorigin=""
    >
@endpush

@push('scripts')
    <script
        src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
        crossorigin=""
    ></script>
    <script>
        (() => {
            const nameInput = document.getElementById('name');
            const slugInput = document.getElementById('slug');
            if (nameInput && slugInput) {
                let slugManuallyEdited = slugInput.value.trim() !== '';

                slugInput.addEventListener('input', () => {
                    slugManuallyEdited = slugInput.value.trim() !== '';
                });

                nameInput.addEventListener('input', () => {
                    if (slugManuallyEdited) {
                        return;
                    }
                    slugInput.value = nameInput.value
                        .toLowerCase()
                        .trim()
                        .replace(/[^a-z0-9\s-]/g, '')
                        .replace(/\s+/g, '-')
                        .replace(/-+/g, '-');
                });
            }

            const pickerContainer = document.getElementById('admin-coordinate-picker');
            const latInput = document.getElementById('latitude');
            const lngInput = document.getElementById('longitude');

            if (pickerContainer && latInput && lngInput && typeof L !== 'undefined') {
                const initialLat = parseFloat(latInput.value) || 5.553631;
                const initialLng = parseFloat(lngInput.value) || 95.3171926;
                const hasInitial = latInput.value.trim() !== '' && lngInput.value.trim() !== '';

                const map = L.map('admin-coordinate-picker').setView([initialLat, initialLng], hasInitial ? 14 : 9);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 18,
                    attribution: '&copy; OpenStreetMap contributors',
                }).addTo(map);

                const pinIcon = L.divIcon({
                    className: 'visitaceh-pin',
                    html: `<svg width="32" height="42" viewBox="0 0 32 42" fill="none" xmlns="http://www.w3.org/2000/svg" style="filter: drop-shadow(0 3px 5px rgba(30,42,38,0.32));">
                        <path d="M16 1C7.716 1 1 7.716 1 16C1 27.25 16 41 16 41C16 41 31 27.25 31 16C31 7.716 24.284 1 16 1Z" fill="#1F5E4D" stroke="#FFFFFF" stroke-width="2"/>
                        <circle cx="16" cy="16" r="5" fill="#F4F6F4"/>
                    </svg>`,
                    iconSize: [32, 42],
                    iconAnchor: [16, 42],
                });

                let marker = hasInitial ? L.marker([initialLat, initialLng], { icon: pinIcon }).addTo(map) : null;

                const placePin = (lat, lng) => {
                    if (!marker) {
                        marker = L.marker([lat, lng], { icon: pinIcon }).addTo(map);
                    } else {
                        marker.setLatLng([lat, lng]);
                    }
                };

                map.on('click', (event) => {
                    const lat = Number(event.latlng.lat.toFixed(7));
                    const lng = Number(event.latlng.lng.toFixed(7));
                    latInput.value = lat;
                    lngInput.value = lng;
                    placePin(lat, lng);
                });

                const syncFromInputs = () => {
                    const lat = parseFloat(latInput.value);
                    const lng = parseFloat(lngInput.value);
                    if (!Number.isNaN(lat) && !Number.isNaN(lng)) {
                        placePin(lat, lng);
                        map.panTo([lat, lng]);
                    }
                };

                latInput.addEventListener('change', syncFromInputs);
                lngInput.addEventListener('change', syncFromInputs);

                setTimeout(() => map.invalidateSize(), 150);
            }
        })();
    </script>
@endpush
