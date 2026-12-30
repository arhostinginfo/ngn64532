{{-- One batch of gallery cards (same look as the home page); used on /gallery/{type} and for each batch loaded while scrolling --}}
@foreach ($items as $item)
    @if ($type === 'photos')
        <div class="col-lg-3 col-md-4 col-6 mb-4 gp-media-card">
            <h6 class="mt-2">{{ $item->name ?? 'शीर्षक उपलब्ध नाही' }}</h6>
            <div class="photo-wrapper">
                <img src="{{ asset('storage/' . ($item->attachment ?? 'default.jpg')) }}" loading="lazy"
                    class="galarysetting img-fluid rounded shadow-sm cursor-pointer"
                    alt="{{ $item->name ?? 'name of image' }}" data-bs-toggle="modal" data-bs-target="#photoModal"
                    data-bs-image="{{ asset('storage/' . ($item->attachment ?? 'default.jpg')) }}">
            </div>
        </div>
    @else
        <div class="col-lg-4 col-sm-6 mb-4 gp-media-card">
            <h6 class="mt-2">{{ $item->name ?? 'शीर्षक उपलब्ध नाही' }}</h6>
            <div class="video-wrapper text-center">
                <video controls preload="metadata" class="w-100 rounded shadow-sm mb-2">
                    <source src="{{ asset('storage/' . ($item->attachment ?? 'default.mp4')) }}" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
            </div>
        </div>
    @endif
@endforeach
