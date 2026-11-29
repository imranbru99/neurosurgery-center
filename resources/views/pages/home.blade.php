@extends('layouts.app')

@section('title', 'Cranora Neurosurgery')
@section('meta_description', 'Chicago cranial and spine OR blocks with navigation kits and ICU step-down clocks — so every neurosurgery file has an honest perioperative board.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Cranora<br>Neurosurgery</h1>
        <p>Chicago cranial and spine OR blocks with navigation kits and ICU step-down clocks — so every neurosurgery file has an honest perioperative board.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a neurosurgery consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse surgical services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Cranora provides cranial tumor pathways, spine decompression/fusion, stereotactic navigation OR blocks, shunt and hydrocephalus care, trigeminal/pain neurosurgery, and ICU step-down coordination across Chicagoland.</p>
        <div class="grid-3">
            @foreach([
                ['cranial-tumor-pathway','Cranial Tumor Pathway','Tumor board to OR with imaging clocks.','https://images.unsplash.com/photo-1631549916768-4119b2e5f926?auto=format&fit=crop&w=1600&q=80'],
                ['spine-decompression-fusion','Spine Surgery','Decompression and fusion pathways.','https://images.unsplash.com/photo-1493770348161-369560ae357d?auto=format&fit=crop&w=1600&q=80'],
                ['stereotactic-navigation-or','Navigation OR','Kit-verified guided blocks.','https://images.unsplash.com/photo-1581009146145-b5ef57577c0c?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Chicagoland refers to Cranora</h2>
        <p class="lede">A neurosurgery center that treats imaging, navigation kits, and ICU step-down as one board — not three unread inboxes.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Imaging boards that stick</h3>
                <p>MRI/CT dates live on the consult job.</p>
            </div>
            <div class="panel">
                <h3>Navigation kits tracked</h3>
                <p>OR inventory is confirmed before incision.</p>
            </div>
            <div class="panel">
                <h3>ERP-run neurosurgery ops</h3>
                <p>Consults, OR blocks, invoices, and step-downs stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Cranora ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>12</strong> OR blocks</div>
                    <div class="metric"><strong>$680k</strong> Pipeline</div>
                    <div class="metric"><strong>9</strong> ICU step-downs</div>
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
