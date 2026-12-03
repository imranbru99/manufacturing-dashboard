@extends('layouts.app')
@section('title', 'Grovehouse')
@section('meta_description', 'Grovehouse\'s Manufacturing Dashboard is the manufacturing record: a customer, a job, a price, and the person who did the work.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Sydney · Manufacturing</p>
<h1>Manufacturing Dashboard</h1>
<p>Grovehouse\'s Manufacturing Dashboard is the manufacturing record: a customer, a job, a price, and the person who did the work.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Grovehouse</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Grovehouse keeps</h2>
<p class="lede">These six books are the operating record for Manufacturing Dashboard. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Manufacturing Dashboard</h3><p>Work order, Batch, Good quantity, Plant note</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Manufacturing Dashboard</h3><p>Account, Contact, City, Reference</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Grovehouse</h3><p>Payer, Issued, Net, Reference</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Sydney</h3><p>Role title, Shift, Hired, Skill</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Manufacturing Dashboard</h3><p>Item, Supplier SKU, Preferred, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Grovehouse</h3><p>Owner, Location, Follow up, File reference</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Grovehouse Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@manufacturing-dashboard.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@manufacturing-dashboard.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
