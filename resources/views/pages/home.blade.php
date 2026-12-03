@extends('layouts.app')
@section('title', 'Swiftmill')
@section('meta_description', 'Swiftmill\'s Hotel Growth Dashboard is the hospitality record: a customer, a job, a price, and the person who did the work.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Warsaw · Hospitality</p>
<h1>Hotel Growth Dashboard</h1>
<p>Swiftmill\'s Hotel Growth Dashboard is the hospitality record: a customer, a job, a price, and the person who did the work.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Swiftmill</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Swiftmill keeps</h2>
<p class="lede">These six books are the operating record for Hotel Growth Dashboard. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Hotel Growth Dashboard</h3><p>Folio, Room, Checked in, Priority</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Hotel Growth Dashboard</h3><p>Guest, Folio, Nights, Priority</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Swiftmill</h3><p>Money record, Due, Paid, Method</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Warsaw</h3><p>Person, Hourly rate, Station, Skill</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Hotel Growth Dashboard</h3><p>Supplier, Last cost, Lead days, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Swiftmill</h3><p>Entry, Location, Closed, Minutes</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Swiftmill Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@hotel-growth-dashboard.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@hotel-growth-dashboard.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
