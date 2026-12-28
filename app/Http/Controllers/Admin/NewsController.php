<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $category = trim((string) $request->query('category', ''));

        $categories = News::query()
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $newsItems = News::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->whereRaw('LOWER(title) LIKE ?', ['%' . mb_strtolower($search, 'UTF-8') . '%']);
            })
            ->when($category !== '', function ($query) use ($category): void {
                $query->where('category', $category);
            })
            ->orderBy('published_at', 'desc')
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('admin.news.index', [
            'newsItems' => $newsItems,
            'categories' => $categories,
            'search' => $search,
            'selectedCategory' => $category,
        ]);
    }

    public function create(): View
    {
        return view('admin.news.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateNews($request);

        if ($request->hasFile('image')) {
            $disk = (string) config('filesystems.news_disk', 'public');
            $validated['image'] = $request->file('image')->store('news', $disk);
        }

        News::create($validated);

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Berita berhasil ditambahkan.');
    }

    public function edit(News $news): View
    {
        return view('admin.news.edit', [
            'news' => $news,
        ]);
    }

    public function update(Request $request, News $news): RedirectResponse
    {
        $validated = $this->validateNews($request);

        if ($request->hasFile('image')) {
            $oldImage = $news->image;
            $disk = (string) config('filesystems.news_disk', 'public');
            $validated['image'] = $request->file('image')->store('news', $disk);

            $this->deleteStoredImageIfUnused($oldImage, $news->id);
        } else {
            unset($validated['image']);
        }

        $news->update($validated);

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(News $news): RedirectResponse
    {
        $oldImage = $news->image;
        $newsId = $news->id;

        $news->delete();

        $this->deleteStoredImageIfUnused($oldImage, $newsId);

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Berita berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateNews(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'excerpt' => ['required', 'string'],
            'content' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'image_alt' => ['nullable', 'string', 'max:255'],
            'published_at' => ['required', 'date'],
        ], [
            'title.required' => 'Judul berita wajib diisi.',
            'category.required' => 'Kategori berita wajib diisi.',
            'excerpt.required' => 'Ringkasan berita wajib diisi.',
            'image.image' => 'File yang diunggah harus berupa gambar.',
            'image.mimes' => 'Format gambar harus JPEG, PNG, atau WebP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
            'published_at.required' => 'Tanggal publikasi wajib diisi.',
            'published_at.date' => 'Format tanggal publikasi tidak valid.',
        ]);
    }

    /**
     * Hapus file gambar pada disk yang dikonfigurasi hanya jika bukan aset bawaan
     * public/images/, bukan URL eksternal, dan tidak sedang dipakai oleh berita lain.
     */
    private function deleteStoredImageIfUnused(?string $path, int $ignoreId): void
    {
        if (
            ! $path
            || str_starts_with($path, 'images/')
            || str_starts_with($path, 'http://')
            || str_starts_with($path, 'https://')
        ) {
            return;
        }

        $usedElsewhere = News::query()
            ->where('image', $path)
            ->where('id', '!=', $ignoreId)
            ->exists();

        $disk = (string) config('filesystems.news_disk', 'public');

        if (! $usedElsewhere && Storage::disk($disk)->exists($path)) {
            Storage::disk($disk)->delete($path);
        }
    }
}
