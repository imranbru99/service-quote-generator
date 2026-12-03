@extends('layouts.app')
@section('title', 'Goldenfield')
@section('meta_description', 'Service Quote Generator is the operating desk Goldenfield uses in Casablanca for professional services work: customers, stock, money, and the people on the office.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Casablanca · Professional services</p>
<h1>Service Quote Generator</h1>
<p>Service Quote Generator is the operating desk Goldenfield uses in Casablanca for professional services work: customers, stock, money, and the people on the office.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Goldenfield</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Goldenfield keeps</h2>
<p class="lede">These six books are the operating record for Service Quote Generator. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Service Quote Generator</h3><p>Quote number, Prospect, Margin percent, Reference</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Service Quote Generator</h3><p>Account, Contact, Owner, Location</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Goldenfield</h3><p>Payer, Issued, Money state, Receipt sent</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Casablanca</h3><p>Role title, Hourly rate, Phone, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Service Quote Generator</h3><p>Item, Pack quantity, Lead days, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Goldenfield</h3><p>Owner, Closed, File reference, Cost impact</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Goldenfield Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@service-quote-generator.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@service-quote-generator.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
