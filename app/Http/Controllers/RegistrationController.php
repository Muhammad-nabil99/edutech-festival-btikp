<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRegistrationRequest;
use App\Models\Registration;
use App\Models\RegistrationSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class RegistrationController extends Controller
{
    /**
     * Daftar 17 Kabupaten dan Kota di Provinsi Sulawesi Tenggara.
     */
    public const REGION_LIST = [
        'Kota Kendari',
        'Kota Baubau',
        'Kabupaten Bombana',
        'Kabupaten Buton',
        'Kabupaten Buton Selatan',
        'Kabupaten Buton Tengah',
        'Kabupaten Buton Utara',
        'Kabupaten Kolaka',
        'Kabupaten Kolaka Timur',
        'Kabupaten Kolaka Utara',
        'Kabupaten Konawe',
        'Kabupaten Konawe Kepulauan',
        'Kabupaten Konawe Selatan',
        'Kabupaten Konawe Utara',
        'Kabupaten Muna',
        'Kabupaten Muna Barat',
        'Kabupaten Wakatobi',
    ];

    /**
     * Upload foto profil sementara (AJAX) agar tidak hilang saat validasi form lain gagal.
     */
    public function uploadTempPhoto(\Illuminate\Http\Request $request): \Illuminate\Http\JsonResponse
    {
        $request->validate([
            'profile_photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $path = $request->file('profile_photo')->store('temp-photos', 'public');

        return response()->json([
            'success' => true,
            'path' => $path,
            'url' => asset('storage/' . $path),
        ]);
    }

    /**
     * Menampilkan formulir pendaftaran EduTech Festival BTIKP.
     */
    public function create(): View
    {
        $setting = RegistrationSetting::current();

        return view('registrations.create', [
            'regions' => self::REGION_LIST,
            'setting' => $setting,
        ]);
    }

    /**
     * Memproses penyimpanan pendaftaran baru.
     */
    public function store(StoreRegistrationRequest $request): RedirectResponse
    {
        $setting = RegistrationSetting::current();

        // Validasi apakah pendaftaran masih dibuka
        if (!$setting->isOpen()) {
            return back()
                ->withInput()
                ->withErrors(['registration' => $setting->getStatusMessage()]);
        }

        $validated = $request->validated();

        // Normalisasi nomor WA
        $rawWa = preg_replace('/[^0-9]/', '', $validated['whatsapp_number']);
        if (str_starts_with($rawWa, '0')) {
            $formattedWa = '62' . substr($rawWa, 1);
        } elseif (str_starts_with($rawWa, '62')) {
            $formattedWa = $rawWa;
        } else {
            $formattedWa = '62' . $rawWa;
        }

        // Upload Foto Profil (baru atau pindahkan dari upload sementara)
        $disk = Storage::disk('public');
        if ($request->hasFile('profile_photo')) {
            $photoPath = $request->file('profile_photo')->store('profile-photos', 'public');
        } elseif ($request->filled('temp_photo') && $disk->exists($request->input('temp_photo'))) {
            $tempPath = $request->input('temp_photo');
            $newFileName = 'profile-photos/' . basename($tempPath);
            $disk->move($tempPath, $newFileName);
            $photoPath = $newFileName;
        } else {
            return back()->withInput()->withErrors(['profile_photo' => 'Foto profil wajib diunggah.']);
        }

        // Simpan pendaftar dalam transaksi database
        $registration = DB::transaction(function () use ($validated, $formattedWa, $photoPath) {
            $regNumber = Registration::generateRegistrationNumber();

            return Registration::create([
                'registration_number' => $regNumber,
                'full_name' => trim($validated['full_name']),
                'school_name' => mb_strtoupper(trim($validated['school_name'])),
                'regency_city' => $validated['regency_city'],
                'email' => strtolower(trim($validated['email'])),
                'whatsapp_number' => $formattedWa,
                'password' => Hash::make(Registration::normalizeWhatsapp($formattedWa)),
                'learning_category' => $validated['learning_category'],
                'profile_photo_path' => $photoPath,
                'media_link' => trim($validated['media_link']),
                'is_curated_top10' => false,
            ]);
        });

        return redirect()
            ->route('registration.success', ['registration_number' => $registration->registration_number])
            ->with('status', 'Pendaftaran Anda berhasil dikirimkan!');
    }

    /**
     * Menampilkan halaman bukti pendaftaran (Success Card / Ticket).
     */
    public function success(string $registration_number): View
    {
        $registration = Registration::where('registration_number', $registration_number)->firstOrFail();

        return view('registrations.success', [
            'registration' => $registration,
        ]);
    }

    /**
     * Menyajikan foto profil pendaftar secara langsung dan andal.
     */
    public function photo(Registration $registration): BinaryFileResponse|RedirectResponse
    {
        if ($registration->profile_photo_path) {
            $disk = Storage::disk('public');
            if ($disk->exists($registration->profile_photo_path)) {
                return response()->file($disk->path($registration->profile_photo_path));
            }

            // Fallback direct storage path
            $directPath = storage_path('app/public/' . ltrim($registration->profile_photo_path, '/'));
            if (file_exists($directPath)) {
                return response()->file($directPath);
            }
        }

        // Redirect ke avatar placeholder jika gambar fisik belum ada
        return redirect('https://ui-avatars.com/api/?name=' . urlencode($registration->full_name) . '&background=1E40AF&color=FFFFFF&size=200');
    }
}
