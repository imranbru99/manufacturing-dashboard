@extends('layouts.app')
@section('title', 'Manufacturing Dashboard')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>Grovehouse\'s Manufacturing Dashboard is the manufacturing record: a customer, a job, a price, and the person who did the work.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Manufacturing Dashboard</h3><p>Work order, Batch, Good quantity, Plant note</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Manufacturing Dashboard</h3><p>Account, Contact, City, Reference</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Grovehouse</h3><p>Payer, Issued, Net, Reference</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Sydney</h3><p>Role title, Shift, Hired, Skill</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Manufacturing Dashboard</h3><p>Item, Supplier SKU, Preferred, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Grovehouse</h3><p>Owner, Location, Follow up, File reference</p></div></a></div>
</div></section>
@endsection
