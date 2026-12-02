@extends('layouts.app')

@section('title', 'Scantray')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Chattogram</p>
        <h1>Scantray</h1>
        <p>Scantray logs a scanned page: the title, the page count, and where the file went.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Scans</a>
        </div>
        <ul><li><strong>Title</strong> — stored on each Document Scanner record.</li><li><strong>Pages</strong> — stored on each Document Scanner record.</li><li><strong>Filed to</strong> — stored on each Document Scanner record.</li><li><strong>Readable</strong> — stored on each Document Scanner record.</li></ul>
    </div>
</section>
@endsection
