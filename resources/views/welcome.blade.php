@extends('public.layouts.app')

@push('styles')
<style>
    /* Reset & smooth layout */
    .site-main-content {
        overflow-x: hidden;
    }
</style>
@endpush

@section('content')
    <div class="site-main-content">
        {{-- 01. Beranda – Tentang Healing In Bontang & Pencarian Cepat --}}
        @include('public.content.secion1')

        {{-- 02. Paket Wisata / Jasa Healing In Bontang --}}
        @include('public.content.secion3')

        {{-- 03. Destinasi Wisata Kota Bontang (Termasuk Pondok Pasilan) --}}
        @include('public.content.secion7')

        {{-- 04. Testimoni Pelanggan --}}
        @include('public.content.secion9')

        {{-- Armada Utama Kapal Wisata --}}
        @include('public.content.secion14')

        {{-- 07. Mengapa Memilih Healing In Bontang? --}}
        @include('public.content.secion4')

        {{-- 06. Galeri Healing In Bontang --}}
        @include('public.content.secion6')

        {{-- 08, 09, 10. Rekomendasi Penginapan, Kuliner, dan Oleh-Oleh (Bisa diaktifkan/dinonaktifkan dari Admin) --}}
        @php
            $rekomSetting = \App\Models\RecommendationSetting::first();
        @endphp
        @if(!$rekomSetting || $rekomSetting->is_active)
            @include('public.content.secion_rekomendasi')
        @endif

        {{-- 11. Artikel Healing In Bontang --}}
        @include('public.content.secion5')

        {{-- 05. Mitra dan Klien Kami --}}
        @include('public.content.secion2')

        {{-- 12. Kontak Kami --}}
        @include('public.content.secion13')
    </div>
@endsection
