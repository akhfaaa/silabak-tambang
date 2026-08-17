@extends('layouts.app')
@section('title', 'Dashboard | Si Bungas')
@section('breadcrumb')<span class="font-semibold text-slate-800">Dashboard</span>@endsection
@section('content')
<div class="max-w-[1500px] mx-auto space-y-7">
    <div class="flex flex-col gap-1"><p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Ringkasan Operasional</p><h1 class="text-2xl font-bold tracking-tight text-slate-900">Dashboard</h1><p class="text-sm text-slate-500">Pantau kondisi inventori dan aktivitas mutasi secara ringkas.</p></div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="card p-5"><p class="text-xs font-semibold text-slate-400">TOTAL ITEM SUKU CADANG</p><div class="mt-3 flex items-end justify-between"><p class="text-3xl font-bold text-slate-900">{{ $totalBarang }}</p><span class="text-xs text-slate-400 pb-1">Item</span></div></div>
        <div class="card p-5"><p class="text-xs font-semibold text-slate-400">STOK DI BAWAH BATAS</p><div class="mt-3 flex items-end justify-between"><p class="text-3xl font-bold {{ $stokKritis > 0 ? 'text-red-600' : 'text-slate-900' }}">{{ $stokKritis }}</p><span class="text-xs text-slate-400 pb-1">Item</span></div></div>
        <div class="card p-5"><p class="text-xs font-semibold text-slate-400">MUTASI HARI INI</p><div class="mt-3 flex items-end justify-between"><p class="text-3xl font-bold text-slate-900">{{ $transaksiHariIni }}</p><span class="text-xs text-slate-400 pb-1">Transaksi</span></div></div>
    </div>
    <div class="grid grid-cols-1 xl:grid-cols-5 gap-5">
        <section class="card p-6 xl:col-span-2"><div class="flex items-center justify-between mb-6"><div><h2 class="text-sm font-bold text-slate-900">Distribusi Pergerakan</h2><p class="text-xs text-slate-400 mt-1">Hasil segmentasi K-Means</p></div><a href="{{ route('kmeans.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">Lihat analitik →</a></div>
            <div class="space-y-5">
                <div><div class="flex justify-between text-xs mb-2"><span class="font-medium text-slate-600">Fast Moving</span><span class="font-semibold text-slate-800">{{ $fastMovingCount }} item</span></div><div class="h-2 bg-slate-100 rounded-full overflow-hidden"><div class="h-full bg-slate-900 rounded-full" style="width: {{ $totalBarang > 0 ? ($fastMovingCount / $totalBarang) * 100 : 0 }}%"></div></div></div>
                <div><div class="flex justify-between text-xs mb-2"><span class="font-medium text-slate-600">Medium Moving</span><span class="font-semibold text-slate-800">{{ $mediumMovingCount }} item</span></div><div class="h-2 bg-slate-100 rounded-full overflow-hidden"><div class="h-full bg-slate-500 rounded-full" style="width: {{ $totalBarang > 0 ? ($mediumMovingCount / $totalBarang) * 100 : 0 }}%"></div></div></div>
                <div><div class="flex justify-between text-xs mb-2"><span class="font-medium text-slate-600">Slow Moving</span><span class="font-semibold text-slate-800">{{ $slowMovingCount }} item</span></div><div class="h-2 bg-slate-100 rounded-full overflow-hidden"><div class="h-full bg-slate-300 rounded-full" style="width: {{ $totalBarang > 0 ? ($slowMovingCount / $totalBarang) * 100 : 0 }}%"></div></div></div>
            </div>
        </section>
        <section class="card p-6 xl:col-span-3"><div class="flex items-center justify-between mb-5"><div><h2 class="text-sm font-bold text-slate-900">Stok Perlu Perhatian</h2><p class="text-xs text-slate-400 mt-1">Item dengan SOH di bawah batas minimum</p></div><a href="{{ route('logistik.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">Kelola inventori →</a></div>
            <div class="overflow-x-auto custom-scrollbar"><table class="w-full text-sm"><thead><tr class="border-b border-slate-100 text-[11px] uppercase tracking-wider text-slate-400"><th class="text-left pb-3 font-semibold">Part Number</th><th class="text-left pb-3 font-semibold">Deskripsi</th><th class="text-right pb-3 font-semibold">SOH</th><th class="text-right pb-3 font-semibold">Batas Min.</th></tr></thead><tbody class="divide-y divide-slate-100">
            @forelse($barangKritis as $kritis)<tr><td class="py-3 font-mono text-xs font-semibold text-slate-600">{{ $kritis->kode_barang }}</td><td class="py-3 font-medium text-slate-800">{{ $kritis->nama_barang }}</td><td class="py-3 text-right font-bold text-red-600">{{ $kritis->stok_aktual }}</td><td class="py-3 text-right text-slate-400">{{ $kritis->stok_minimum }}</td></tr>@empty<tr><td colspan="4" class="py-10 text-center text-sm text-emerald-600">Semua persediaan berada pada kondisi aman.</td></tr>@endforelse
            </tbody></table></div>
        </section>
    </div>
</div>
@endsection