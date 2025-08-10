@extends('layouts.app')

@section('title', $title ?? 'Home')

@section('content')
  <section class="hero">
    <h2>{{ $title ?? 'Welcome' }}</h2>
    <p class="lead">{{ $subtitle ?? 'A small demo with HTML/CSS in Laravel' }}</p>

    <div class="card-grid">
      <div class="card">
        <h3>About</h3>
        <p>This project demonstrates a minimal HTML/CSS layout using Laravel Blade templates.</p>
      </div>

      <div class="card">
        <h3>How to edit</h3>
        <p>Edit <code>resources/views/home.blade.php</code> and <code>public/css/styles.css</code>.</p>
      </div>
    </div>
  </section>
@endsection
