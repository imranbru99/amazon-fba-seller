@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Fulfillnest handles listing launches, FBA restocks, returns triage, supplier coordination, prep & labeling, and wholesale overflow across DFW with nationwide FBA shipping.</p>
        <div class="grid-3">
            @foreach([
                ['listing-launches','Listing Launches','https://images.unsplash.com/photo-1553413077-190dd305871c?auto=format&fit=crop&w=1600&q=80'],
                ['fba-restocks','FBA Restocks','https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1600&q=80'],
                ['returns-triage','Returns Triage','https://images.unsplash.com/photo-1566576912321-d58ddd7a6088?auto=format&fit=crop&w=1600&q=80'],
                ['supplier-coordination','Supplier Coordination','https://images.unsplash.com/photo-1578575437130-527eed3abbec?auto=format&fit=crop&w=1600&q=80'],
                ['prep-labeling','Prep & Labeling','https://images.unsplash.com/photo-1605745341112-859df0dd4699?auto=format&fit=crop&w=1600&q=80'],
                ['wholesale-overflow','Wholesale Overflow','https://images.unsplash.com/photo-1587293852726-70cdb56c2866?auto=format&fit=crop&w=1600&q=80'],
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
