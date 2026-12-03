@extends('layouts.app')
@section('title', 'Hearthbarn')
@section('meta_description', 'For wholesale in Mumbai, Hearthbarn uses Wholesale Dashboard instead of a notebook, a spreadsheet, and a separate till.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Mumbai · Wholesale</p>
<h1>Wholesale Dashboard</h1>
<p>For wholesale in Mumbai, Hearthbarn uses Wholesale Dashboard instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Hearthbarn</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Hearthbarn keeps</h2>
<p class="lede">These six books are the operating record for Wholesale Dashboard. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Wholesale Dashboard</h3><p>Order number, Account, Priority, Quantity</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Wholesale Dashboard</h3><p>Account, Contact, Priority, Handler</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Hearthbarn</h3><p>Reference, Receipt sent, Issued, Net</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Mumbai</h3><p>Phone, Hours this week, Overtime ok, Badge</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Wholesale Dashboard</h3><p>Supplier SKU, Last cost, Quality ok, Ships from</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Hearthbarn</h3><p>File reference, Visible to the team, Extra note, Time</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Hearthbarn Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@wholesale-dashboard.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@wholesale-dashboard.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
