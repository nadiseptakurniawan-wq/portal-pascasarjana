@php
    $isEdit = isset($news);
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
    <div class="md:col-span-2 flex flex-col gap-gutter-xs">
        <label for="title" class="font-body text-label-lg text-light-primary">Judul Berita <span class="text-light-error">*</span></label>
        <input
            id="title"
            type="text"
            name="title"
            value="{{ old('title', $isEdit ? $news->title : '') }}"
            required
            placeholder="Contoh: Simposium Internasional Riset Iklim 2027"
            class="w-full min-h-[44px] px-3 py-2 rounded-sm border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:outline-none focus:border-light-primary focus:ring-2 focus:ring-gold-accent/50"
        >
        @error('title')
            <p class="font-body text-body-sm text-light-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex flex-col gap-gutter-xs">
        <label for="category" class="font-body text-label-lg text-light-primary">Kategori <span class="text-light-error">*</span></label>
        <input
            id="category"
            type="text"
            name="category"
            value="{{ old('category', $isEdit ? $news->category : '') }}"
            required
            placeholder="Contoh: Akademik, Simposium"
            class="w-full min-h-[44px] px-3 py-2 rounded-sm border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:outline-none focus:border-light-primary focus:ring-2 focus:ring-gold-accent/50"
        >
        @error('category')
            <p class="font-body text-body-sm text-light-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex flex-col gap-gutter-xs">
        <label for="published_at" class="font-body text-label-lg text-light-primary">Tanggal Publikasi <span class="text-light-error">*</span></label>
        <input
            id="published_at"
            type="date"
            name="published_at"
            value="{{ old('published_at', $isEdit ? $news->published_at->format('Y-m-d') : now()->format('Y-m-d')) }}"
            required
            class="w-full min-h-[44px] px-3 py-2 rounded-sm border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:outline-none focus:border-light-primary focus:ring-2 focus:ring-gold-accent/50"
        >
        @error('published_at')
            <p class="font-body text-body-sm text-light-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2 flex flex-col gap-gutter-xs">
        <label for="excerpt" class="font-body text-label-lg text-light-primary">Ringkasan Berita <span class="text-light-error">*</span></label>
        <textarea
            id="excerpt"
            name="excerpt"
            rows="3"
            required
            placeholder="Ringkasan singkat yang ditampilkan di halaman Beranda..."
            class="w-full px-3 py-2 rounded-sm border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:outline-none focus:border-light-primary focus:ring-2 focus:ring-gold-accent/50"
        >{{ old('excerpt', $isEdit ? $news->excerpt : '') }}</textarea>
        @error('excerpt')
            <p class="font-body text-body-sm text-light-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2 flex flex-col gap-gutter-xs">
        <label for="content" class="font-body text-label-lg text-light-primary">Isi Lengkap Berita <span class="text-light-on-surface-variant font-normal">(opsional)</span></label>
        <textarea
            id="content"
            name="content"
            rows="6"
            placeholder="Tuliskan isi lengkap berita..."
            class="w-full px-3 py-2 rounded-sm border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:outline-none focus:border-light-primary focus:ring-2 focus:ring-gold-accent/50"
        >{{ old('content', $isEdit ? $news->content : '') }}</textarea>
        @error('content')
            <p class="font-body text-body-sm text-light-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex flex-col gap-gutter-xs">
        <label for="image" class="font-body text-label-lg text-light-primary">Gambar Berita <span class="text-light-on-surface-variant font-normal">(opsional, maks. 2 MB)</span></label>
        <input
            id="image"
            type="file"
            name="image"
            accept="image/jpeg,image/png,image/webp"
            class="w-full min-h-[44px] px-3 py-2 rounded-sm border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:outline-none focus:border-light-primary focus:ring-2 focus:ring-gold-accent/50"
        >
        <p class="font-body text-body-sm text-light-on-surface-variant">Format: JPEG, PNG, atau WebP.</p>
        @error('image')
            <p class="font-body text-body-sm text-light-error">{{ $message }}</p>
        @enderror

        @if ($isEdit && $news->image_url)
            <div class="mt-2 flex flex-col gap-gutter-xs">
                <span class="font-body text-label-sm text-light-on-surface-variant">Preview gambar saat ini:</span>
                <img
                    src="{{ $news->image_url }}"
                    alt="{{ $news->image_alt ?: $news->title }}"
                    class="w-48 h-28 object-cover rounded-sm border border-light-outline-variant"
                >
            </div>
        @endif
    </div>

    <div class="flex flex-col gap-gutter-xs">
        <label for="image_alt" class="font-body text-label-lg text-light-primary">Teks Alternatif Gambar <span class="text-light-on-surface-variant font-normal">(opsional)</span></label>
        <input
            id="image_alt"
            type="text"
            name="image_alt"
            value="{{ old('image_alt', $isEdit ? $news->image_alt : '') }}"
            placeholder="Deskripsi singkat gambar untuk aksesibilitas"
            class="w-full min-h-[44px] px-3 py-2 rounded-sm border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:outline-none focus:border-light-primary focus:ring-2 focus:ring-gold-accent/50"
        >
        @error('image_alt')
            <p class="font-body text-body-sm text-light-error">{{ $message }}</p>
        @enderror
    </div>
</div>
