@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Cranora provides cranial tumor pathways, spine decompression/fusion, stereotactic navigation OR blocks, shunt and hydrocephalus care, trigeminal/pain neurosurgery, and ICU step-down coordination across Chicagoland.</p>
        <div class="grid-3">
            @foreach([
                ['cranial-tumor-pathway','Cranial Tumor Pathway','https://images.unsplash.com/photo-1631549916768-4119b2e5f926?auto=format&fit=crop&w=1600&q=80'],
                ['spine-decompression-fusion','Spine Decompression/Fusion','https://images.unsplash.com/photo-1493770348161-369560ae357d?auto=format&fit=crop&w=1600&q=80'],
                ['stereotactic-navigation-or','Stereotactic Navigation OR','https://images.unsplash.com/photo-1581009146145-b5ef57577c0c?auto=format&fit=crop&w=1600&q=80'],
                ['shunt-hydrocephalus-care','Shunt / Hydrocephalus Care','https://images.unsplash.com/photo-1540496919309-821875c9a919?auto=format&fit=crop&w=1600&q=80'],
                ['trigeminal-pain-neurosurgery','Trigeminal / Pain Neurosurgery','https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=1600&q=80'],
                ['icu-step-down-coord','ICU Step-Down Coord','https://images.unsplash.com/photo-1544027993-37dbfe43562a?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
