@extends('layouts.app')

@section('title', 'Petalforge Florist')
@section('meta_description', 'Charleston florals for weddings, sympathy, and same-day sends — cooler inventory and delivery routes tracked in one ERP.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Petalforge<br>Florist</h1>
        <p>Charleston florals for weddings, sympathy, and same-day sends — cooler inventory and delivery routes tracked in one ERP.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Order custom florals</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse floral services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Petalforge designs custom bouquets, wedding florals, sympathy arrangements, corporate weekly flowers, and same-day Charleston delivery.</p>
        <div class="grid-3">
            @foreach([
                ['custom-bouquet','Custom Bouquet','Color-briefed hand-ties and vases.','https://images.unsplash.com/photo-1490750967868-88aa4486c946?auto=format&fit=crop&w=1600&q=80'],
                ['wedding-florals','Wedding Florals','Install notes for ceremony and reception.','https://images.unsplash.com/photo-1487530811176-3780de880c2d?auto=format&fit=crop&w=1600&q=80'],
                ['same-day-delivery','Same-Day Delivery','Cutoff-based Charleston routes.','https://images.unsplash.com/photo-1462275646964-a0e3386b89fa?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Charleston shops Petalforge</h2>
        <p class="lede">A florist studio that treats stem lots, event installs, and delivery windows as one ops record — not chalkboards that erase overnight.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Cooler-true inventory</h3>
                <p>Stem lots and vase SKUs update when orders confirm.</p>
            </div>
            <div class="panel">
                <h3>Event install maps</h3>
                <p>Ceremony and reception placements live on the job file.</p>
            </div>
            <div class="panel">
                <h3>ERP-run deliveries</h3>
                <p>Routes, invoices, and substitutions share one order.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Petalforge ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>22</strong> Open orders</div>
                    <div class="metric"><strong>$31k</strong> Pipeline</div>
                    <div class="metric"><strong>110</strong> Stem lots</div>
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
