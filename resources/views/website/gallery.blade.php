@extends('website.layout.header')

@section('content')
    <div class="gp-banner">
        <div class="page-container">
            <p><a href="{{ url('/') }}"><i class="gp-i icon-house" aria-hidden="true"></i> मुखपृष्ठ</a> › {{ $title }}</p>
            <h1>{{ $title }}</h1>
        </div>
    </div>
    <div class="page-container pt-4">
        <section class="card-section">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                <div class="section-title mb-0">{{ $title }} <small class="text-muted fs-6">({{ $items->total() }})</small></div>
                <div class="d-flex gap-2">
                    <a class="btn btn-sm {{ $type === 'photos' ? 'btn-primary' : 'btn-outline-primary' }}" href="{{ url('gallery/photos') }}">छायाचित्रे</a>
                    <a class="btn btn-sm {{ $type === 'videos' ? 'btn-primary' : 'btn-outline-primary' }}" href="{{ url('gallery/videos') }}">व्हिडिओ</a>
                </div>
            </div>

            @if ($items->total() === 0)
                <p class="text-muted text-center py-5 mb-0">सध्या कोणतेही {{ $type === 'photos' ? 'छायाचित्र' : 'व्हिडिओ' }} उपलब्ध नाही.</p>
            @else
                <div class="row" id="itemsGrid">
                    @include('website.partials.gallery-cards')
                </div>
                @include('website.partials.scroll-loader')
            @endif
        </section>

        <!-- Photo preview (opened by the photo cards) -->
        <div class="modal fade" id="photoModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content bg-transparent border-0 shadow-none">
                    <div class="modal-header border-0">
                        <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-center p-0">
                        <img id="modalImage" src="" class="img-fluid rounded shadow" alt="preview">
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
