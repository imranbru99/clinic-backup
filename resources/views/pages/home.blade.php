@extends('layouts.app')
@section('title', 'Clearandco')
@section('meta_description', 'Clinic Backup at Clearandco is how a Mumbai clinic opens the day: who is booked, what is owed, and what is running low.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Mumbai · Healthcare</p>
<h1>Clinic Backup</h1>
<p>Clinic Backup at Clearandco is how a Mumbai clinic opens the day: who is booked, what is owed, and what is running low.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Clearandco</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Clearandco keeps</h2>
<p class="lede">These six books are the operating record for Clinic Backup. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Clinic Backup</h3><p>Chart, Clinician, Fee, Due</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Clinic Backup</h3><p>Patient, Chart, Visits, Next visit</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Clearandco</h3><p>Reference, Chase on, Receipt sent, Issued</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Mumbai</h3><p>Skill, Overtime ok, Badge, Shift</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Clinic Backup</h3><p>Supplier SKU, Lead days, Minimum order, Quality ok</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Clearandco</h3><p>Witness, Minutes, Next step, Extra note</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Clearandco Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@clinic-backup.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@clinic-backup.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
