@extends('layouts.app')
@section('title', 'Pebbleandco')
@section('meta_description', 'Amsterdam is where Pebbleandco put Course Manager. The desk covers the sale, the work, the stock, and the staff rota.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Amsterdam · Education</p>
<h1>Course Manager</h1>
<p>Amsterdam is where Pebbleandco put Course Manager. The desk covers the sale, the work, the stock, and the staff rota.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Pebbleandco</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Pebbleandco keeps</h2>
<p class="lede">These six books are the operating record for Course Manager. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Course Manager</h3><p>Course, Cohort, Seats, Fee balance</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Course Manager</h3><p>Learner, Guardian, Attendance, Enrolled</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Pebbleandco</h3><p>Reference, Receipt sent, Currency, Issued</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Amsterdam</h3><p>Station, Review, Emergency contact, Language</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Course Manager</h3><p>Currency, Pack quantity, Last cost, Lead days</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Pebbleandco</h3><p>Owner, Location, Closed, Severity</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Pebbleandco Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@course-manager.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@course-manager.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
