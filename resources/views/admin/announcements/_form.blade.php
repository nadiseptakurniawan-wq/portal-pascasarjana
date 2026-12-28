@php
    $isEdit = isset($announcement);
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
    <div class="md:col-span-2 flex flex-col gap-gutter-xs">
        <label for="title" class="font-body text-label-lg text-light-primary">Judul Pengumuman <span class="text-light-error">*</span></label>
        <input
            id="title"
            type="text"
            name="title"
            value="{{ old('title', $isEdit ? $announcement->title : '') }}"
            required
            placeholder="Contoh: Jadwal Pengisian KRS Semester Genap"
            class="w-full min-h-[44px] px-3 py-2 rounded-sm border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:outline-none focus:border-light-primary focus:ring-2 focus:ring-gold-accent/50"
        >
        @error('title')
            <p class="font-body text-body-sm text-light-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex flex-col gap-gutter-xs">
        <label for="published_at" class="font-body text-label-lg text-light-primary">Tanggal Publikasi <span class="text-light-error">*</span></label>
        <input
            id="published_at"
            type="date"
            name="published_at"
            value="{{ old('published_at', $isEdit ? $announcement->published_at->format('Y-m-d') : now()->format('Y-m-d')) }}"
            required
            class="w-full min-h-[44px] px-3 py-2 rounded-sm border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:outline-none focus:border-light-primary focus:ring-2 focus:ring-gold-accent/50"
        >
        @error('published_at')
            <p class="font-body text-body-sm text-light-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2 flex flex-col gap-gutter-xs">
        <label for="content" class="font-body text-label-lg text-light-primary">Isi Pengumuman <span class="text-light-error">*</span></label>
        <textarea
            id="content"
            name="content"
            rows="5"
            required
            placeholder="Tuliskan informasi atau pengumuman resmi..."
            class="w-full px-3 py-2 rounded-sm border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:outline-none focus:border-light-primary focus:ring-2 focus:ring-gold-accent/50"
        >{{ old('content', $isEdit ? $announcement->content : '') }}</textarea>
        @error('content')
            <p class="font-body text-body-sm text-light-error">{{ $message }}</p>
        @enderror
    </div>
</div>
