@extends('layouts.app')
@section('title', 'Wholesale Dashboard')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>For wholesale in Mumbai, Hearthbarn uses Wholesale Dashboard instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Wholesale Dashboard</h3><p>Order number, Account, Priority, Quantity</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Wholesale Dashboard</h3><p>Account, Contact, Priority, Handler</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Hearthbarn</h3><p>Reference, Receipt sent, Issued, Net</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Mumbai</h3><p>Phone, Hours this week, Overtime ok, Badge</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Wholesale Dashboard</h3><p>Supplier SKU, Last cost, Quality ok, Ships from</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Hearthbarn</h3><p>File reference, Visible to the team, Extra note, Time</p></div></a></div>
</div></section>
@endsection
