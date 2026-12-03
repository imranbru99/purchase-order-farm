@extends('layouts.app')
@section('title', 'Civicpost')
@section('meta_description', 'Santiago is where Civicpost put Purchase Order Farm. The desk covers the sale, the work, the stock, and the staff rota.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Santiago · Agriculture</p>
<h1>Purchase Order Farm</h1>
<p>Santiago is where Civicpost put Purchase Order Farm. The desk covers the sale, the work, the stock, and the staff rota.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Civicpost</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Civicpost keeps</h2>
<p class="lede">These six books are the operating record for Purchase Order Farm. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Purchase Order Farm</h3><p>Purchase order number, Vendor, Lines, Logged</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Purchase Order Farm</h3><p>Account, Contact, Credit ok, Tax</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Civicpost</h3><p>Money record, Issued, Due, Net</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Santiago</h3><p>Person, Shift, Hourly rate, Station</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Purchase Order Farm</h3><p>Supplier, Supplier SKU, Last cost, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Civicpost</h3><p>Entry, Time, Follow up, What happened</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Civicpost Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@purchase-order-farm.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@purchase-order-farm.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
