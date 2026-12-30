@extends('superadm.layout.master')

@section('title', 'राज्य')

@section('content')
    <div class="row">
        <div class="col-lg-6 col-md-8 mx-auto">
            <div class="card">
                <div class="card-body">
                    <h3>{{ $leader->exists ? 'राज्य: माहिती बदला' : 'राज्य: नवीन जोडा' }}</h3>

                    <form action="{{ $leader->exists ? route('state-leaders.update', $leader->id) : route('state-leaders.save') }}" method="POST" enctype="multipart/form-data" class="mt-3">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label" for="sl-name">नाव</label>
                            <input id="sl-name" type="text" name="name" maxlength="255" value="{{ old('name', $leader->name) }}" class="form-control @error('name') is-invalid @enderror">
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="sl-designation">पद</label>
                            <input id="sl-designation" type="text" name="designation" maxlength="255" value="{{ old('designation', $leader->designation) }}" class="form-control @error('designation') is-invalid @enderror">
                            @error('designation')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="sl-sequence">क्रम (लहान क्रमांक आधी दिसतो)</label>
                            <input id="sl-sequence" type="number" name="sequence" min="0" max="99999" value="{{ old('sequence', $leader->sequence) }}" class="form-control @error('sequence') is-invalid @enderror">
                            @error('sequence')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="sl-photo">फोटो (JPG, PNG, WEBP; ३ MB पर्यंत)</label>
                            @if ($leader->photo)
                                <div class="mb-2"><img src="{{ asset('storage/' . $leader->photo) }}" alt="{{ $leader->name }}" style="width:88px;height:88px;object-fit:cover;object-position:top;border-radius:50%;"></div>
                            @endif
                            <input id="sl-photo" type="file" name="photo" accept="image/jpeg,image/png,image/webp" class="form-control @error('photo') is-invalid @enderror">
                            @error('photo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-group d-flex justify-content-end" style="gap:8px;">
                            <a href="{{ route('state-leaders.list') }}" class="btn btn-secondary">रद्द करा</a>
                            <button class="btn btn-primary">जतन करा</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
