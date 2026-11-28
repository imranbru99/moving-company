@extends('layouts.app')

@section('title', 'Nestshift Movers')
@section('meta_description', 'Denver local and long-distance moves with inventory sheets, packing days, and ERP-tracked trucks — so stair fees and storage holds are never a curb surprise.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Nestshift<br>Movers</h1>
        <p>Denver local and long-distance moves with inventory sheets, packing days, and ERP-tracked trucks — so stair fees and storage holds are never a curb surprise.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Get a move survey</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View moving services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Nestshift handles local moves, long-distance loads, packing days, furniture disassembly, short-term storage, and senior downsizing across the Denver Front Range.</p>
        <div class="grid-3">
            @foreach([
                ['local-move','Local Move','Inventory sheets with stair notes.','https://images.unsplash.com/photo-1600518464441-9154a4dea21b?auto=format&fit=crop&w=1600&q=80'],
                ['packing-day','Packing Day','Labeled box counts before load day.','https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1600&q=80'],
                ['short-term-storage','Short-Term Storage','Warehouse holds between leases.','https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Denver households choose Nestshift</h2>
        <p class="lede">A moving desk that treats walkthrough notes, box counts, and truck days as one job — not three quotes that drift after load day.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Inventory before load</h3>
                <p>Room sheets and fragile tags live on the move job.</p>
            </div>
            <div class="panel">
                <h3>Altitude-aware packing</h3>
                <p>Front Range weather and storage holds planned up front.</p>
            </div>
            <div class="panel">
                <h3>ERP-run crews</h3>
                <p>Trucks, dollies, and invoices share one move record.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Nestshift ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>19</strong> Open moves</div>
                    <div class="metric"><strong>$96k</strong> Pipeline</div>
                    <div class="metric"><strong>11</strong> Trucks</div>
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
