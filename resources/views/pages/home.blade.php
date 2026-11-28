@extends('layouts.app')

@section('title', 'Resonance ENT Clinic')
@section('meta_description', 'ENT care for Twin Cities families — sinus pathways, ear procedures, and allergy support with schedules and inventory on one ERP.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Resonance<br>ENT Clinic</h1>
        <p>ENT care for Twin Cities families — sinus pathways, ear procedures, and allergy support with schedules and inventory on one ERP.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book an ENT consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View ENT services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Resonance provides sinus care, ear procedures, throat evaluations, allergy-related ENT consults, pediatric ENT visits, and sleep-breathing assessments across the Twin Cities.</p>
        <div class="grid-3">
            @foreach([
                ['sinus-care','Sinus Care Pathway','Stepwise medical and procedural plans.','https://images.unsplash.com/photo-1631217868264-e5b90bb7e133?auto=format&fit=crop&w=1600&q=80'],
                ['ear-procedure','Ear Procedure Pathway','Consent-to-post-op logistics tracked.','https://images.unsplash.com/photo-1666214280557-f1b5022eb634?auto=format&fit=crop&w=1600&q=80'],
                ['pediatric-ent','Pediatric ENT','Caregiver-first visits for kids.','https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Twin Cities choose Resonance</h2>
        <p class="lede">Specialists who explain imaging, procedure timing, and home care without leaving you guessing between visits.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Pathway clarity</h3>
                <p>Sinus and ear plans list steps from consult to procedure day.</p>
            </div>
            <div class="panel">
                <h3>Allergy-aware ENT</h3>
                <p>We coordinate allergy workups with nasal and sinus care when needed.</p>
            </div>
            <div class="panel">
                <h3>ERP-run OR days</h3>
                <p>Instrument kits, consents, and invoices sync before procedure mornings.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Resonance ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>58</strong> Active cases</div>
                    <div class="metric"><strong>$194k</strong> Pipeline</div>
                    <div class="metric"><strong>22</strong> Procedure kits</div>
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
