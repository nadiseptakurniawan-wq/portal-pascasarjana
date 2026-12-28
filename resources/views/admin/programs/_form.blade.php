@php
    $isEdit = isset($program);
    $initialRequirements = old('requirements', $isEdit && is_array($program->requirements) ? $program->requirements : ['']);
    if (! is_array($initialRequirements) || count($initialRequirements) === 0) {
        $initialRequirements = [''];
    }
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
    <div class="flex flex-col gap-gutter-xs">
        <label for="degree" class="font-body text-label-lg text-light-primary">Jenjang Pendidikan <span class="text-light-error">*</span></label>
        <select
            id="degree"
            name="degree"
            required
            class="w-full min-h-[44px] px-3 py-2 rounded-sm border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:outline-none focus:border-light-primary focus:ring-2 focus:ring-gold-accent/50"
        >
            @foreach ($degreeOptions as $value => $label)
                <option value="{{ $value }}" @selected(old('degree', $isEdit ? $program->degree : 'S2') === $value)>
                    {{ $label }}
                </option>
            @endforeach
        </select>
        @error('degree')
            <p class="font-body text-body-sm text-light-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex flex-col gap-gutter-xs">
        <label for="slug" class="font-body text-label-lg text-light-primary">Slug / Anchor <span class="text-light-error">*</span></label>
        <input
            id="slug"
            type="text"
            name="slug"
            value="{{ old('slug', $isEdit ? $program->slug : '') }}"
            required
            placeholder="Contoh: magister atau doktor"
            class="w-full min-h-[44px] px-3 py-2 rounded-sm border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:outline-none focus:border-light-primary focus:ring-2 focus:ring-gold-accent/50"
        >
        @error('slug')
            <p class="font-body text-body-sm text-light-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex flex-col gap-gutter-xs">
        <label for="title" class="font-body text-label-lg text-light-primary">Nama Program Lengkap <span class="text-light-error">*</span></label>
        <input
            id="title"
            type="text"
            name="title"
            value="{{ old('title', $isEdit ? $program->title : '') }}"
            required
            placeholder="Contoh: Program Magister (S2)"
            class="w-full min-h-[44px] px-3 py-2 rounded-sm border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:outline-none focus:border-light-primary focus:ring-2 focus:ring-gold-accent/50"
        >
        @error('title')
            <p class="font-body text-body-sm text-light-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex flex-col gap-gutter-xs">
        <label for="short_title" class="font-body text-label-lg text-light-primary">Judul Singkat (Beranda) <span class="text-light-error">*</span></label>
        <input
            id="short_title"
            type="text"
            name="short_title"
            value="{{ old('short_title', $isEdit ? $program->short_title : '') }}"
            required
            placeholder="Contoh: Program Magister"
            class="w-full min-h-[44px] px-3 py-2 rounded-sm border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:outline-none focus:border-light-primary focus:ring-2 focus:ring-gold-accent/50"
        >
        @error('short_title')
            <p class="font-body text-body-sm text-light-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex flex-col gap-gutter-xs">
        <label for="level_label" class="font-body text-label-lg text-light-primary">Label Jenjang <span class="text-light-error">*</span></label>
        <input
            id="level_label"
            type="text"
            name="level_label"
            value="{{ old('level_label', $isEdit ? $program->level_label : '') }}"
            required
            placeholder="Contoh: Jenjang Strata Dua"
            class="w-full min-h-[44px] px-3 py-2 rounded-sm border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:outline-none focus:border-light-primary focus:ring-2 focus:ring-gold-accent/50"
        >
        @error('level_label')
            <p class="font-body text-body-sm text-light-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex flex-col gap-gutter-xs">
        <label for="accreditation" class="font-body text-label-lg text-light-primary">Akreditasi <span class="text-light-error">*</span></label>
        <input
            id="accreditation"
            type="text"
            name="accreditation"
            value="{{ old('accreditation', $isEdit ? $program->accreditation : 'Akreditasi Unggul') }}"
            required
            placeholder="Contoh: Akreditasi Unggul"
            class="w-full min-h-[44px] px-3 py-2 rounded-sm border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:outline-none focus:border-light-primary focus:ring-2 focus:ring-gold-accent/50"
        >
        @error('accreditation')
            <p class="font-body text-body-sm text-light-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex flex-col gap-gutter-xs">
        <label for="duration" class="font-body text-label-lg text-light-primary">Durasi Studi <span class="text-light-error">*</span></label>
        <input
            id="duration"
            type="text"
            name="duration"
            value="{{ old('duration', $isEdit ? $program->duration : '') }}"
            required
            placeholder="Contoh: 4 Semester"
            class="w-full min-h-[44px] px-3 py-2 rounded-sm border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:outline-none focus:border-light-primary focus:ring-2 focus:ring-gold-accent/50"
        >
        @error('duration')
            <p class="font-body text-body-sm text-light-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex flex-col gap-gutter-xs">
        <label for="program_count" class="font-body text-label-lg text-light-primary">Jumlah Program Studi <span class="text-light-error">*</span></label>
        <input
            id="program_count"
            type="text"
            name="program_count"
            value="{{ old('program_count', $isEdit ? $program->program_count : '') }}"
            required
            placeholder="Contoh: 12 Program Studi"
            class="w-full min-h-[44px] px-3 py-2 rounded-sm border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:outline-none focus:border-light-primary focus:ring-2 focus:ring-gold-accent/50"
        >
        @error('program_count')
            <p class="font-body text-body-sm text-light-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2 flex flex-col gap-gutter-xs">
        <label for="summary" class="font-body text-label-lg text-light-primary">Ringkasan (Beranda) <span class="text-light-error">*</span></label>
        <textarea
            id="summary"
            name="summary"
            rows="2"
            required
            placeholder="Ringkasan singkat yang ditampilkan pada kartu di halaman Beranda..."
            class="w-full px-3 py-2 rounded-sm border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:outline-none focus:border-light-primary focus:ring-2 focus:ring-gold-accent/50"
        >{{ old('summary', $isEdit ? $program->summary : '') }}</textarea>
        @error('summary')
            <p class="font-body text-body-sm text-light-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2 flex flex-col gap-gutter-xs">
        <label for="description" class="font-body text-label-lg text-light-primary">Deskripsi Lengkap <span class="text-light-error">*</span></label>
        <textarea
            id="description"
            name="description"
            rows="4"
            required
            placeholder="Deskripsi lengkap program yang ditampilkan pada halaman Program S2 & S3..."
            class="w-full px-3 py-2 rounded-sm border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:outline-none focus:border-light-primary focus:ring-2 focus:ring-gold-accent/50"
        >{{ old('description', $isEdit ? $program->description : '') }}</textarea>
        @error('description')
            <p class="font-body text-body-sm text-light-error">{{ $message }}</p>
        @enderror
    </div>

    {{-- Persyaratan (Input Berulang dengan Alpine.js) --}}
    <div
        class="md:col-span-2 flex flex-col gap-gutter-sm pt-gutter-xs"
        x-data="{ items: {{ Js::from(array_values($initialRequirements)) }} }"
    >
        <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
            <label class="font-body text-label-lg text-light-primary">Persyaratan Utama <span class="text-light-error">*</span></label>
            <button
                type="button"
                @click="items.push('')"
                class="inline-flex items-center gap-1 min-h-[36px] px-3 rounded-sm border border-light-primary text-light-primary bg-light-surface-container-lowest hover:bg-light-surface-container-low font-body text-label-sm transition-colors duration-state-change"
            >
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">add</span>
                <span>Tambah Persyaratan</span>
            </button>
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <template x-for="(item, index) in items" :key="index">
                <div class="flex items-center gap-gutter-xs">
                    <input
                        type="text"
                        name="requirements[]"
                        x-model="items[index]"
                        placeholder="Tuliskan poin persyaratan..."
                        class="flex-1 min-h-[42px] px-3 py-2 rounded-sm border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:outline-none focus:border-light-primary focus:ring-2 focus:ring-gold-accent/50"
                    >
                    <button
                        type="button"
                        @click="items.length > 1 ? items.splice(index, 1) : items[0] = ''"
                        title="Hapus persyaratan"
                        class="inline-flex items-center justify-center w-10 h-[42px] rounded-sm border border-light-outline-variant text-light-error hover:bg-light-error-container hover:text-light-on-error-container hover:border-light-error-container shrink-0 transition-colors duration-state-change"
                    >
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">delete</span>
                    </button>
                </div>
            </template>
        </div>

        @error('requirements')
            <p class="font-body text-body-sm text-light-error">{{ $message }}</p>
        @enderror
        @error('requirements.*')
            <p class="font-body text-body-sm text-light-error">{{ $message }}</p>
        @enderror
    </div>
</div>
