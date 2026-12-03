@extends('layouts.app')
@section('title', 'Juniperfield')
@section('meta_description', 'Bangkok is where Juniperfield put Salon Dashboard. The desk covers the sale, the work, the stock, and the staff rota.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Bangkok · Salon and wellness</p>
<h1>Salon Dashboard</h1>
<p>Bangkok is where Juniperfield put Salon Dashboard. The desk covers the sale, the work, the stock, and the staff rota.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Juniperfield</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Juniperfield keeps</h2>
<p class="lede">These six books are the operating record for Salon Dashboard. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Salon Dashboard</h3><p>Service, Stylist, Retail added, Reference</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Salon Dashboard</h3><p>Account, Contact, Owner, Window start</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Juniperfield</h3><p>Payer, Due, Tax, Paid</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Bangkok</h3><p>Role title, Hourly rate, Hours this week, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Salon Dashboard</h3><p>Item, Pack quantity, Supplier contact, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Juniperfield</h3><p>Location, Follow up, Severity, Cost impact</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Juniperfield Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@salon-dashboard.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@salon-dashboard.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
