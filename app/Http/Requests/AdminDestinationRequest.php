<?php

namespace App\Http\Requests;

use App\Models\Destination;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminDestinationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return (bool) $this->user()?->is_admin;
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $rawSlug = trim((string) $this->input('slug', ''));
        $sourceForSlug = $rawSlug !== '' ? $rawSlug : (string) $this->input('name', '');

        $this->merge([
            'slug' => Str::slug($sourceForSlug),
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $routeDestination = $this->route('destination');
        $destinationId = $routeDestination instanceof Destination ? $routeDestination->id : null;

        return [
            'regency_id' => ['required', 'integer', 'exists:regencies,id'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('destinations', 'slug')->ignore($destinationId),
            ],
            'description' => ['required', 'string'],
            'address' => ['required', 'string', 'max:255'],
            'ticket_price' => ['required', 'string', 'max:255'],
            'opening_hours' => ['required', 'string', 'max:255'],
            'road_access' => ['required', 'string'],
            'facilities' => ['nullable', 'array'],
            'facilities.*' => ['string', Rule::in(Destination::FACILITY_KEYS)],
            'facilities_notes' => ['nullable', 'string', 'max:1000'],
            'local_rules' => ['required', 'string'],
            'transport_guide' => ['required', 'string'],
            'latitude' => ['nullable', 'required_with:longitude', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'required_with:latitude', 'numeric', 'between:-180,180'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_image' => ['nullable', 'boolean'],
        ];
    }

    /**
     * Get custom validation error messages in Indonesian.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'regency_id.required' => 'Kabupaten/Kota wajib dipilih.',
            'category_id.required' => 'Kategori wisata wajib dipilih.',
            'name.required' => 'Nama destinasi wajib diisi.',
            'slug.required' => 'Slug URL destinasi tidak boleh kosong.',
            'slug.unique' => 'Slug URL sudah digunakan oleh destinasi lain. Ubah nama atau slug secara manual.',
            'description.required' => 'Deskripsi singkat destinasi wajib diisi.',
            'address.required' => 'Alamat lokasi wajib diisi.',
            'ticket_price.required' => 'Informasi harga tiket wajib diisi.',
            'opening_hours.required' => 'Jam operasional wajib diisi.',
            'road_access.required' => 'Informasi kondisi & akses jalan wajib diisi.',
            'local_rules.required' => 'Aturan lokal & etika syariat wajib diisi.',
            'transport_guide.required' => 'Panduan transportasi wajib diisi.',
            'latitude.required_with' => 'Latitude wajib diisi apabila Longitude diisi.',
            'latitude.between' => 'Latitude harus berada di antara -90 hingga 90.',
            'longitude.required_with' => 'Longitude wajib diisi apabila Latitude diisi.',
            'longitude.between' => 'Longitude harus berada di antara -180 hingga 180.',
            'image.image' => 'File yang diunggah harus berupa gambar.',
            'image.mimes' => 'Format gambar yang didukung hanya JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ];
    }

    /**
     * Build normalized attributes ready for Destination persistence.
     *
     * @return array<string, mixed>
     */
    public function toDestinationAttributes(): array
    {
        $selectedFacilities = array_map('strval', (array) $this->validated('facilities', []));
        $facilities = [];

        foreach (Destination::FACILITY_KEYS as $key) {
            $facilities[$key] = in_array($key, $selectedFacilities, true);
        }

        $notes = trim((string) ($this->validated('facilities_notes') ?? ''));

        if ($notes !== '') {
            $facilities['notes'] = $notes;
        }

        return [
            'regency_id' => (int) $this->validated('regency_id'),
            'category_id' => (int) $this->validated('category_id'),
            'name' => (string) $this->validated('name'),
            'slug' => (string) $this->validated('slug'),
            'description' => (string) $this->validated('description'),
            'address' => (string) $this->validated('address'),
            'ticket_price' => (string) $this->validated('ticket_price'),
            'opening_hours' => (string) $this->validated('opening_hours'),
            'road_access' => (string) $this->validated('road_access'),
            'facilities' => $facilities,
            'local_rules' => (string) $this->validated('local_rules'),
            'transport_guide' => (string) $this->validated('transport_guide'),
            'latitude' => $this->validated('latitude') !== null ? (float) $this->validated('latitude') : null,
            'longitude' => $this->validated('longitude') !== null ? (float) $this->validated('longitude') : null,
        ];
    }
}
