@extends('layouts.managecourse')

@section('manage-content')
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-bold text-slate-800">Daftar Kelas (Batch)</h2>
            <button class="rounded-lg bg-emerald-500 px-4 py-2 text-xs font-bold text-white hover:bg-emerald-400">
                Tambah Kelas Baru
            </button>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
            <table class="w-full border-collapse text-left">
                {{-- Tabel kelas lo di sini --}}
            </table>
        </div>
    </div>
@endsection
