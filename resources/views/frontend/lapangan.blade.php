@extends('layout.frontend')
@section('title', 'Lapangan')
@section('breadcrumb', 'Lapangan')

@section('content')
<section class="section_padding">
    <div class="container">
        <div class="row">
            @forelse ($lapangan as $l)
                @include('frontend.lapangan-card', ['l' => $l])
            @empty
                <p class="text-center text-muted">Belum ada lapangan tersedia.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection
