@extends('layouts.app')
@section('title', 'Lumenlane')
@section('meta_description', 'Barcode Scanner Retail at Lumenlane is how a Kathmandu shop opens the day: who is booked, what is owed, and what is running low.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Kathmandu · Retail</p>
<h1>Barcode Scanner Retail</h1>
<p>Barcode Scanner Retail at Lumenlane is how a Kathmandu shop opens the day: who is booked, what is owed, and what is running low.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Lumenlane</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Lumenlane keeps</h2>
<p class="lede">These six books are the operating record for Barcode Scanner Retail. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Barcode Scanner Retail</h3><p>Barcode, Symbology, Labels, Scan location</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Barcode Scanner Retail</h3><p>Shopper, Loyalty code, Visits, Spend</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Lumenlane</h3><p>Money record, Payer, Due, Net</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Kathmandu</h3><p>Person, Role title, Hourly rate, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Barcode Scanner Retail</h3><p>Supplier, Item, Last cost, Next delivery</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Lumenlane</h3><p>Entry, Happened, Follow up, Closed</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Lumenlane Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@barcode-scanner-retail.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@barcode-scanner-retail.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
