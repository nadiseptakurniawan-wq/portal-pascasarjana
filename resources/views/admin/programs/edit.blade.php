@extends('layouts.admin')

@section('title', 'Edit Program S2 & S3')
@section('page_title', 'Edit Program S2 & S3')

@section('content')
    <div class="max-w-4xl flex flex-col gap-gutter-lg">
        <div>
            <a
                href="{{ route('admin.programs.index') }}"
                class="inline-flex items-center gap-gutter-xs font-body text-label-lg text-light-on-surface-variant hover:text-light-primary transition-colors duration-state-change"
            >
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Daftar Program</span>
            </a>
        </div>

        <div class="bg-light-surface-container-lowest border border-light-outline-variant border-t-4 border-t-gold-accent rounded-md shadow-sm p-gutter-lg">
            <form method="POST" action="{{ route('admin.programs.update', $program) }}" class="flex flex-col gap-gutter-lg">
                @csrf
                @method('PUT')

                @include('admin.programs._form', ['program' => $program])

                <div class="pt-gutter-md border-t border-light-outline-variant flex flex-wrap items-center gap-gutter-sm">
                    <button
                        type="submit"
                        class="inline-flex items-center justify-center gap-gutter-xs min-h-[44px] px-gutter-lg rounded-sm bg-light-primary text-light-on-primary hover:bg-light-primary-container font-body text-label-lg transition-colors duration-state-change"
                    >
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">save</span>
                        <span>Simpan Perubahan</span>
                    </button>

                    <a
                        href="{{ route('admin.programs.index') }}"
                        class="inline-flex items-center justify-center min-h-[44px] px-gutter-lg rounded-sm border border-light-outline-variant text-light-on-surface hover:border-light-primary font-body text-label-lg transition-colors duration-state-change"
                    >
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
