@extends('admin.layouts.main')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="py-3 mb-4">
            <span class="text-muted fw-light">Settings /</span> Shop Online Text
        </h4>

        @if ($message = Session::get('success'))
            <div class="card-header">
                <div class="alert alert-success" role="alert">
                    {{ $message }}
                </div>
            </div>
        @endif

        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ URL::to('admin/setting/shop-online-text') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" for="shop-online-content">Shop Online at ORAT Text</label>
                        <textarea class="form-control" name="content" id="shop-online-content" rows="8"
                            placeholder="Enter content that will appear under 'SHOP ONLINE AT ORAT' section">{{ old('content', optional($record)->content) }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Save</button>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        if (typeof ClassicEditor !== 'undefined') {
            ClassicEditor
                .create(document.querySelector('#shop-online-content'), {
                    toolbar: [
                        'heading', '|',
                        'bold', 'italic', 'link',
                        'bulletedList', 'numberedList', 'blockQuote'
                    ]
                })
                .catch(error => {
                    console.error(error);
                });
        }
    </script>
@endsection

