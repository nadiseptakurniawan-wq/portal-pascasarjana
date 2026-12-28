<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Program;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProgramController extends Controller
{
    /**
     * Pilihan jenjang pendidikan yang diperbolehkan.
     *
     * @var array<string, string>
     */
    private const DEGREE_OPTIONS = [
        'S2' => 'Magister (S2)',
        'S3' => 'Doktor (S3)',
    ];

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $programs = Program::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->whereRaw('LOWER(title) LIKE ?', ['%' . mb_strtolower($search, 'UTF-8') . '%']);
            })
            ->orderBy('id', 'asc')
            ->paginate(10)
            ->withQueryString();

        return view('admin.programs.index', [
            'programs' => $programs,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.programs.create', [
            'degreeOptions' => self::DEGREE_OPTIONS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProgram($request);

        Program::create($validated);

        return redirect()
            ->route('admin.programs.index')
            ->with('success', 'Data program pendidikan berhasil ditambahkan.');
    }

    public function edit(Program $program): View
    {
        return view('admin.programs.edit', [
            'program' => $program,
            'degreeOptions' => self::DEGREE_OPTIONS,
        ]);
    }

    public function update(Request $request, Program $program): RedirectResponse
    {
        $validated = $this->validateProgram($request, $program);

        $program->update($validated);

        return redirect()
            ->route('admin.programs.index')
            ->with('success', 'Data program pendidikan berhasil diperbarui.');
    }

    public function destroy(Program $program): RedirectResponse
    {
        $program->delete();

        return redirect()
            ->route('admin.programs.index')
            ->with('success', 'Data program pendidikan berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateProgram(Request $request, ?Program $program = null): array
    {
        $rawRequirements = $request->input('requirements', []);
        $filteredRequirements = array_values(array_filter(
            array_map(fn ($item): string => trim((string) $item), is_array($rawRequirements) ? $rawRequirements : []),
            fn (string $item): bool => $item !== ''
        ));

        $request->merge(['requirements' => $filteredRequirements]);

        $slugRule = Rule::unique('programs', 'slug');
        $degreeRule = Rule::unique('programs', 'degree');

        if ($program !== null) {
            $slugRule->ignore($program->id);
            $degreeRule->ignore($program->id);
        }

        return $request->validate([
            'slug' => ['required', 'string', 'max:50', 'alpha_dash', $slugRule],
            'degree' => ['required', 'string', Rule::in(array_keys(self::DEGREE_OPTIONS)), $degreeRule],
            'level_label' => ['required', 'string', 'max:100'],
            'title' => ['required', 'string', 'max:255'],
            'short_title' => ['required', 'string', 'max:100'],
            'accreditation' => ['required', 'string', 'max:100'],
            'duration' => ['required', 'string', 'max:100'],
            'program_count' => ['required', 'string', 'max:100'],
            'summary' => ['required', 'string'],
            'description' => ['required', 'string'],
            'requirements' => ['required', 'array', 'min:1'],
            'requirements.*' => ['required', 'string', 'max:500'],
        ], [
            'slug.required' => 'Slug wajib diisi.',
            'slug.alpha_dash' => 'Slug hanya boleh berisi huruf, angka, tanda hubung (-), atau garis bawah (_).',
            'slug.unique' => 'Slug sudah digunakan oleh program lain.',
            'degree.required' => 'Jenjang pendidikan wajib dipilih.',
            'degree.in' => 'Jenjang pendidikan hanya boleh S2 atau S3.',
            'degree.unique' => 'Data untuk jenjang ini sudah tersedia.',
            'level_label.required' => 'Label jenjang wajib diisi.',
            'title.required' => 'Nama program wajib diisi.',
            'short_title.required' => 'Judul singkat wajib diisi.',
            'accreditation.required' => 'Akreditasi wajib diisi.',
            'duration.required' => 'Durasi studi wajib diisi.',
            'program_count.required' => 'Jumlah program studi wajib diisi.',
            'summary.required' => 'Ringkasan program wajib diisi.',
            'description.required' => 'Deskripsi lengkap program wajib diisi.',
            'requirements.required' => 'Minimal satu persyaratan wajib diisi.',
            'requirements.min' => 'Minimal satu persyaratan wajib diisi.',
        ]);
    }
}
