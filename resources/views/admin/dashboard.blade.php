@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<section class="mx-auto w-full max-w-[1152px] space-y-6">
    <div class="rounded-[24px] bg-[#205c3b] p-6 text-white md:p-8"><p class="text-sm font-semibold uppercase tracking-wide text-emerald-100">RuangRelawan · Admin</p><h1 class="mt-2 text-2xl font-bold md:text-3xl">Dashboard Admin</h1><p class="mt-2 text-sm text-emerald-50">Ringkasan aktivitas dan antrean yang perlu ditinjau.</p></div>
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        @foreach([['Total Aktivitas', $statistics['activities'], ''], ['Pengajuan Pending', $statistics['pending'], ''], ['Total User', $statistics['users'], ''], ['Total Komunitas', $statistics['communities'], ''], ['Donasi Diterima', $statistics['donations'], 'Rp ']] as [$label, $value, $prefix])
            <article class="rounded-2xl border border-[#E2E8D8] bg-white p-5"><p class="text-sm font-medium text-slate-500">{{ $label }}</p><p class="mt-2 text-3xl font-bold text-slate-900">{{ $prefix }}{{ number_format((float) ($value ?? 0), 0, ',', '.') }}</p></article>
        @endforeach
    </div>
    <div class="rounded-[24px] border border-[#E2E8D8] bg-white p-5 md:p-7">
        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-end"><div><p class="text-sm font-semibold uppercase tracking-wide text-[#2D6A4F]">{{ $statistics['pending_applications'] }} pendaftaran relawan menunggu</p><h2 class="mt-1 text-xl font-bold text-slate-900">Antrean verifikasi aktivitas</h2></div><a href="{{ route('admin.verifications.index') }}" class="text-sm font-semibold text-[#2D6A4F] hover:underline">Lihat semua antrean →</a></div>
        <div class="mt-5 overflow-x-auto rounded-2xl border border-[#E2E8D8]"><table class="min-w-full divide-y divide-[#E2E8D8] text-left text-sm"><thead class="bg-[#F4F6F0] text-xs uppercase tracking-wide text-slate-600"><tr><th class="px-4 py-3">Aktivitas</th><th class="px-4 py-3">Komunitas</th><th class="px-4 py-3">Diajukan</th><th class="px-4 py-3 text-right">Tindakan</th></tr></thead><tbody class="divide-y divide-slate-100">
            @forelse($activities as $activity)
                <tr><td class="px-4 py-4"><p class="font-semibold text-slate-900">{{ $activity->judul }}</p><p class="text-xs text-slate-500">{{ $activity->category?->nama_kategori ?? 'Tanpa kategori' }}</p></td><td class="px-4 py-4 text-slate-600">{{ $activity->community?->nama_community ?? 'Komunitas' }}</td><td class="px-4 py-4 text-slate-600">{{ $activity->created_at?->format('d M Y') }}</td><td class="px-4 py-4 text-right"><a href="{{ route('admin.verifications.show', $activity) }}" class="rounded-lg bg-[#2D6A4F] px-3 py-2 text-xs font-semibold text-white">Tinjau</a></td></tr>
            @empty
                <tr><td colspan="4" class="px-4 py-10 text-center text-slate-500">Tidak ada aktivitas yang menunggu verifikasi.</td></tr>
            @endforelse
        </tbody></table></div>
        <div class="mt-4">{{ $activities->links() }}</div>
    </div>
</section>
@endsection
