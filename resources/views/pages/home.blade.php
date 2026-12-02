@extends('layouts.app')

@section('title', 'Manyhours')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Multi-faith</p>
        <h1>Manyhours</h1>
        <p>Manyhours stores the prayer or worship hours a household needs for one date, each row named by its tradition and its method.</p>
        <p>The first week of December 2026 holds Advent, Hanukkah from sunset on 4 December, and Bodhi Day on 8 December. Ramadan 1448 is expected in February 2027, subject to moon sighting. Each row in this desk keeps the tradition\'s own calendar beside the Gregorian date.</p>
        <div class="hero-ctas"><a class="btn btn-primary" href="/admin">Open Hours</a></div>
        <ul><li><strong>Sheet</strong> — recorded on each hours row.</li><li><strong>Date</strong> — recorded on each hours row.</li><li><strong>Tradition</strong> — recorded on each hours row.</li><li><strong>Method or city</strong> — recorded on each hours row.</li><li><strong>Hours</strong> — recorded on each hours row.</li><li><strong>Verified locally</strong> — recorded on each hours row.</li><li><strong>Note</strong> — recorded on each hours row.</li></ul>
    </div>
</section>
@endsection
