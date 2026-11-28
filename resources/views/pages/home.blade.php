@extends('layouts.app')

@section('title', 'Fulfillnest Brands')
@section('meta_description', 'Dallas FBA catalog ops for launches, restocks, and returns triage — with shipment IDs, prep notes, and supplier ETAs that live in one stack, not a wall of sticky sheets.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Fulfillnest<br>Brands</h1>
        <p>Dallas FBA catalog ops for launches, restocks, and returns triage — with shipment IDs, prep notes, and supplier ETAs that live in one stack, not a wall of sticky sheets.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book an FBA ops consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View FBA services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Fulfillnest handles listing launches, FBA restocks, returns triage, supplier coordination, prep & labeling, and wholesale overflow across DFW with nationwide FBA shipping.</p>
        <div class="grid-3">
            @foreach([
                ['listing-launches','Listing Launches','ASIN go-lives with inbound plans.','https://images.unsplash.com/photo-1553413077-190dd305871c?auto=format&fit=crop&w=1600&q=80'],
                ['fba-restocks','FBA Restocks','Carton plans and shipment IDs end to end.','https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1600&q=80'],
                ['returns-triage','Returns Triage','Dispositions before units re-enter stock.','https://images.unsplash.com/photo-1566576912321-d58ddd7a6088?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why brands run Fulfillnest</h2>
        <p class="lede">Operators who reconcile FBA inventory, prep cartons, and return dispositions before stockouts become weekend fires.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Shipment truth</h3>
                <p>Inbound IDs and carton counts sit on every restock job.</p>
            </div>
            <div class="panel">
                <h3>Returns triage</h3>
                <p>Dispositions are written before units re-enter sellable stock.</p>
            </div>
            <div class="panel">
                <h3>ERP-run catalog</h3>
                <p>ASINs, suppliers, prep, and invoices share Filament.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Fulfillnest ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>96</strong> Open ASINs</div>
                    <div class="metric"><strong>$312k</strong> Pipeline</div>
                    <div class="metric"><strong>22</strong> Inbound jobs</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
