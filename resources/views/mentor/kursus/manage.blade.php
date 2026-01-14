@extends('layouts.managecourse')

@section('manage-content')
    <div class="space-y-6">
        {{-- Statistik Ringkas Kursus --}}
        <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Siswa Aktif</p>
                <h4 class="mt-1 text-2xl font-black text-slate-800">1,248</h4>
            </div>
            {{-- Tambahkan yang lain di sini --}}
        </div>

        {{-- Welcome Card --}}
        <div class="relative overflow-hidden rounded-3xl bg-emerald-600 p-8 text-white shadow-xl shadow-emerald-100">
            <h3 class="mb-2 text-xl font-bold">Siap untuk Mengajar Hari Ini?</h3>
            {{-- ... konten lainnya --}}
        </div>
    </div>
@endsection
