@extends('layouts.app')

@section('title', 'Streakmark')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Valencia</p>
        <h1>Streakmark</h1>
        <p>Streakmark stores the current streak, the best streak, and the last day you showed up.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Streaks</a>
        </div>
        <ul><li><strong>Name</strong> — stored on each Streak Tracker record.</li><li><strong>Current</strong> — stored on each Streak Tracker record.</li><li><strong>Best</strong> — stored on each Streak Tracker record.</li><li><strong>Last day</strong> — stored on each Streak Tracker record.</li></ul>
    </div>
</section>
@endsection
