@php
    $isEdit = isset($seminar);
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
    <div class="md:col-span-2 flex flex-col gap-gutter-xs">
        <label for="title" class="font-body text-label-lg text-light-primary">Judul Seminar <span class="text-light-error">*</span></label>
        <input
            id="title"
            type="text"
            name="title"
            value="{{ old('title', $isEdit ? $seminar->title : '') }}"
            required
            placeholder="Contoh: Seminar Nasional Ketahanan Pangan"
            class="w-full min-h-[44px] px-3 py-2 rounded-sm border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:outline-none focus:border-light-primary focus:ring-2 focus:ring-gold-accent/50"
        >
        @error('title')
            <p class="font-body text-body-sm text-light-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2 flex flex-col gap-gutter-xs">
        <label for="description" class="font-body text-label-lg text-light-primary">Deskripsi <span class="text-light-error">*</span></label>
        <textarea
            id="description"
            name="description"
            rows="4"
            required
            placeholder="Tuliskan ringkasan materi atau topik seminar..."
            class="w-full px-3 py-2 rounded-sm border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:outline-none focus:border-light-primary focus:ring-2 focus:ring-gold-accent/50"
        >{{ old('description', $isEdit ? $seminar->description : '') }}</textarea>
        @error('description')
            <p class="font-body text-body-sm text-light-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex flex-col gap-gutter-xs">
        <label for="program_name" class="font-body text-label-lg text-light-primary">Nama Program Studi Terkait <span class="text-light-error">*</span></label>
        <input
            id="program_name"
            type="text"
            name="program_name"
            value="{{ old('program_name', $isEdit ? $seminar->program_name : '') }}"
            required
            placeholder="Contoh: Magister & Doktor Ilmu Lingkungan"
            class="w-full min-h-[44px] px-3 py-2 rounded-sm border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:outline-none focus:border-light-primary focus:ring-2 focus:ring-gold-accent/50"
        >
        @error('program_name')
            <p class="font-body text-body-sm text-light-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex flex-col gap-gutter-xs">
        <label for="status" class="font-body text-label-lg text-light-primary">Status Seminar <span class="text-light-error">*</span></label>
        <select
            id="status"
            name="status"
            required
            class="w-full min-h-[44px] px-3 py-2 rounded-sm border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:outline-none focus:border-light-primary focus:ring-2 focus:ring-gold-accent/50"
        >
            @foreach ($statusOptions as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $isEdit ? $seminar->status : 'dibuka') === $value)>
                    {{ $label }}
                </option>
            @endforeach
        </select>
        @error('status')
            <p class="font-body text-body-sm text-light-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex flex-col gap-gutter-xs">
        <label for="seminar_date" class="font-body text-label-lg text-light-primary">Tanggal Seminar <span class="text-light-error">*</span></label>
        <input
            id="seminar_date"
            type="date"
            name="seminar_date"
            value="{{ old('seminar_date', $isEdit ? $seminar->seminar_date->format('Y-m-d') : '') }}"
            required
            class="w-full min-h-[44px] px-3 py-2 rounded-sm border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:outline-none focus:border-light-primary focus:ring-2 focus:ring-gold-accent/50"
        >
        @error('seminar_date')
            <p class="font-body text-body-sm text-light-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex flex-col gap-gutter-xs">
        <label for="time_range" class="font-body text-label-lg text-light-primary">Rentang Waktu <span class="text-light-error">*</span></label>
        <input
            id="time_range"
            type="text"
            name="time_range"
            value="{{ old('time_range', $isEdit ? $seminar->time_range : '') }}"
            required
            placeholder="Contoh: 09.00 – 11.30 WIB"
            class="w-full min-h-[44px] px-3 py-2 rounded-sm border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:outline-none focus:border-light-primary focus:ring-2 focus:ring-gold-accent/50"
        >
        @error('time_range')
            <p class="font-body text-body-sm text-light-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex flex-col gap-gutter-xs">
        <label for="location" class="font-body text-label-lg text-light-primary">Lokasi Lengkap <span class="text-light-error">*</span></label>
        <input
            id="location"
            type="text"
            name="location"
            value="{{ old('location', $isEdit ? $seminar->location : '') }}"
            required
            placeholder="Contoh: Auditorium Lt. 3 Gedung Pascasarjana"
            class="w-full min-h-[44px] px-3 py-2 rounded-sm border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:outline-none focus:border-light-primary focus:ring-2 focus:ring-gold-accent/50"
        >
        @error('location')
            <p class="font-body text-body-sm text-light-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex flex-col gap-gutter-xs">
        <label for="short_location" class="font-body text-label-lg text-light-primary">Lokasi Singkat <span class="text-light-on-surface-variant font-normal">(opsional)</span></label>
        <input
            id="short_location"
            type="text"
            name="short_location"
            value="{{ old('short_location', $isEdit ? $seminar->short_location : '') }}"
            placeholder="Contoh: Auditorium Lt. 3"
            class="w-full min-h-[44px] px-3 py-2 rounded-sm border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:outline-none focus:border-light-primary focus:ring-2 focus:ring-gold-accent/50"
        >
        @error('short_location')
            <p class="font-body text-body-sm text-light-error">{{ $message }}</p>
        @enderror
    </div>
</div>
