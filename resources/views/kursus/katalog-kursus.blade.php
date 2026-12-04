@extends('kerangka.tata-letak')

@section('title', 'Katalog Kursus')

@section('content')

<section class="page-header catalog-header">
    <div class="container">
        <span class="tagline">PILIH PROGRAM MUSIKMU</span>
        <h1>Katalog Kursus</h1>
        <p>Temukan program belajar musik yang sesuai dengan minatmu.</p>
    </div>
</section>

<section class="section">
    <div class="container">

        @include('kursus.kartu-kursus', ['featured' => false])

    </div>
</section>

@endsection
