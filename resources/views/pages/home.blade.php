@extends('layouts.app')

@section('title', 'Payrun')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Dhaka</p>
        <h1>Payrun</h1>
        <p>Payrun is a pay date, the headcount, the total, and whether it was sent.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Payroll</a>
        </div>
        <ul><li><strong>Pay date</strong> — stored on each Payroll Basic record.</li><li><strong>Headcount</strong> — stored on each Payroll Basic record.</li><li><strong>Total</strong> — stored on each Payroll Basic record.</li><li><strong>Sent</strong> — stored on each Payroll Basic record.</li></ul>
    </div>
</section>
@endsection
