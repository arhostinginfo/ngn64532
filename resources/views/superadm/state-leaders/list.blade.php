@extends('superadm.layout.master')

@section('title', 'राज्य')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center flex-wrap mb-3" style="gap:10px;">
                        <div>
                            <h3 class="mb-0">राज्य</h3>
                            <small class="text-muted">इथली माहिती website च्या मुख्य पानावर दिसते.</small>
                        </div>
                        <a href="{{ route('state-leaders.add') }}" class="btn btn-primary btn-sm">नवीन जोडा</a>
                    </div>

                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr><th>क्रम</th><th>फोटो</th><th>नाव</th><th>पद</th><th>Website वर</th><th>कृती</th></tr>
                            </thead>
                            <tbody>
                                @forelse ($leaders as $leader)
                                    <tr>
                                        <td>{{ $leader->sequence }}</td>
                                        <td>
                                            @if ($leader->photo)
                                                <img src="{{ asset('storage/' . $leader->photo) }}" alt="{{ $leader->name }}" style="width:64px;height:64px;object-fit:cover;object-position:top;border-radius:50%;">
                                            @else
                                                <span class="text-muted">नाही</span>
                                            @endif
                                        </td>
                                        <td>{{ $leader->name }}</td>
                                        <td>{{ $leader->designation }}</td>
                                        <td>
                                            <form action="{{ route('state-leaders.status', $leader->id) }}" method="POST">
                                                @csrf
                                                <button class="btn btn-sm {{ $leader->is_active ? 'btn-success' : 'btn-secondary' }}" @if ($leader->is_active) style="background:#15803D;border-color:#15803D;color:#fff;" @endif title="बदलण्यासाठी दाबा">{{ $leader->is_active ? 'दिसते' : 'लपवले' }}</button>
                                            </form>
                                        </td>
                                        <td style="white-space:nowrap;">
                                            <a href="{{ route('state-leaders.edit', $leader->id) }}" class="btn btn-sm btn-outline-primary">बदला</a>
                                            <form action="{{ route('state-leaders.delete', $leader->id) }}" method="POST" class="d-inline" onsubmit="return confirm('ही माहिती काढायची का?')">
                                                @csrf
                                                <button class="btn btn-sm btn-outline-danger">काढा</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="text-center text-muted">अजून कोणतीही माहिती नाही. "नवीन जोडा" दाबा.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
