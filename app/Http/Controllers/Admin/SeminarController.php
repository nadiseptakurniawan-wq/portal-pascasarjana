<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Seminar;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SeminarController extends Controller
{
    /**
     * Daftar status seminar yang diperbolehkan.
     *
     * @var array<string, string>
     */
    private const STATUS_OPTIONS = [
        'dibuka' => 'Pendaftaran Dibuka',
        'umum' => 'Terbuka untuk Umum',
        'terbatas' => 'Kuota Terbatas',
        'selesai' => 'Selesai',
    ];

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $status = (string) $request->query('status', '');

        $seminars = Seminar::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->whereRaw('LOWER(title) LIKE ?', ['%' . mb_strtolower($search, 'UTF-8') . '%']);
            })
            ->when(array_key_exists($status, self::STATUS_OPTIONS), function ($query) use ($status): void {
                $query->where('status', $status);
            })
            ->orderBy('seminar_date', 'asc')
            ->paginate(10)
            ->withQueryString();

        return view('admin.seminars.index', [
            'seminars' => $seminars,
            'statusOptions' => self::STATUS_OPTIONS,
            'search' => $search,
            'selectedStatus' => $status,
        ]);
    }

    public function create(): View
    {
        return view('admin.seminars.create', [
            'statusOptions' => self::STATUS_OPTIONS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateSeminar($request);

        Seminar::create($validated);

        return redirect()
            ->route('admin.seminars.index')
            ->with('success', 'Jadwal seminar berhasil ditambahkan.');
    }

    public function edit(Seminar $seminar): View
    {
        return view('admin.seminars.edit', [
            'seminar' => $seminar,
            'statusOptions' => self::STATUS_OPTIONS,
        ]);
    }

    public function update(Request $request, Seminar $seminar): RedirectResponse
    {
        $validated = $this->validateSeminar($request);

        $seminar->update($validated);

        return redirect()
            ->route('admin.seminars.index')
            ->with('success', 'Jadwal seminar berhasil diperbarui.');
    }

    public function destroy(Seminar $seminar): RedirectResponse
    {
        $seminar->delete();

        return redirect()
            ->route('admin.seminars.index')
            ->with('success', 'Jadwal seminar berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateSeminar(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'program_name' => ['required', 'string', 'max:255'],
            'seminar_date' => ['required', 'date'],
            'time_range' => ['required', 'string', 'max:50'],
            'location' => ['required', 'string', 'max:255'],
            'short_location' => ['nullable', 'string', 'max:100'],
            'status' => ['required', 'string', Rule::in(array_keys(self::STATUS_OPTIONS))],
        ], [
            'title.required' => 'Judul seminar wajib diisi.',
            'description.required' => 'Deskripsi seminar wajib diisi.',
            'program_name.required' => 'Nama program studi terkait wajib diisi.',
            'seminar_date.required' => 'Tanggal seminar wajib diisi.',
            'seminar_date.date' => 'Format tanggal seminar tidak valid.',
            'time_range.required' => 'Rentang waktu seminar wajib diisi.',
            'location.required' => 'Lokasi seminar wajib diisi.',
            'status.required' => 'Status seminar wajib dipilih.',
            'status.in' => 'Status seminar tidak valid.',
        ]);
    }
}
