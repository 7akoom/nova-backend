@extends('welcome')

@section('content')

<div class="container-fluid py-4">
    <div class="card shadow">
        <div class="card-header">
            <h5 class="mb-0">تعديل عميل</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('clients.update', ['client'=> $client->id]) }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf
                 @method('PUT')

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="name">اسم العميل</label>
                            <input type="text"
                                   class="form-control @error('name') is-invalid @enderror"
                                   id="name"
                                   name="name"
                                   value="{{ old('name', $client->name) }}">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group mb-6">
                            <label for="logo">اللوغو</label>

                            @if($client->logo)
                                <div class="mb-2">
                                    <img src="{{ asset($client->logo) }}" alt="لوعو العميل" class="img-thumbnail" style="width: 120px; height: auto;">
                                </div>
                            @endif

                            <input type="file"
                                id="logo"
                                name="logo"
                                class="form-control @error('logo') is-invalid @enderror"
                                accept="image/*">
                                
                            @error('logo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-primary" style="background-image: linear-gradient(310deg, #179ee8 0%, #1759e8 100%);">حفظ</button>
                    <a href="{{ route('clients.index') }}" class="btn btn-secondary">رجوع</a>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection