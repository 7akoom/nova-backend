@extends('welcome')

@section('content')

<div class="container-fluid py-4">
    <div class="card shadow">
        <div class="card-header">
            <h5 class="mb-0">تعديل الخدمة</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('services.update', ['service'=> $service->id]) }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf
                 @method('PUT')

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="ar_name">اسم الخدمة (عربي)</label>
                            <input type="text"
                                   class="form-control @error('ar_name') is-invalid @enderror"
                                   id="ar_name"
                                   name="ar_name"
                                   value="{{ old('ar_name', $service->ar_name) }}">
                            @error('ar_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="en_name">اسم الخدمة (إنجليزي)</label>
                            <input type="text"
                                   class="form-control @error('en_name') is-invalid @enderror"
                                   id="en_name"
                                   name="en_name"
                                   value="{{ old('en_name', $service->en_name) }}">
                            @error('en_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="ar_name">عنوان الخدمة (عربي)</label>
                            <input type="text"
                                   class="form-control @error('ar_title') is-invalid @enderror"
                                   id="ar_title"
                                   name="ar_title"
                                   value="{{ old('ar_title', $service->ar_title) }}">
                            @error('ar_title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="en_name">عنوان الخدمة (إنجليزي)</label>
                            <input type="text"
                                   class="form-control @error('en_title') is-invalid @enderror"
                                   id="en_title"
                                   name="en_title"
                                   value="{{ old('en_title', $service->en_title) }}">
                            @error('en_title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <h5 class="mb-3">ميزات الخدمة</h5>
                    <div class="mb-3">
                        <button type="button" class="btn btn-success" id="add-feature-btn"
                            style="background-image: linear-gradient(310deg, #179ee8 0%, #1759e8 100%);">
                            + إضافة ميزة
                        </button>
                    </div>

                    <div id="features-container" class="row">
                        @foreach ($service->features as $feature)
                            <div class="row mb-3 feature-row" data-id="{{ $feature->id }}">
                                <div class="col-md-5">
                                    <input type="text" class="form-control" name="ar_feature[{{ $feature->id }}]"
                                        value="{{ $feature->ar_feature }}" placeholder="الميزة (عربي)">
                                </div>
                                <div class="col-md-5">
                                    <input type="text" class="form-control" name="en_feature[{{ $feature->id }}]"
                                        value="{{ $feature->en_feature }}" placeholder="الميزة (إنجليزي)">
                                </div>
                                <div class="col-md-2">
                                    <button type="button" class="btn btn-danger w-100 remove-feature-btn">حذف</button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group mb-6">
                            <label for="image">الأيقونة</label>

                            @if($service->image)
                                <div class="mb-2">
                                    <img src="{{ asset($service->icon) }}" alt= "أيقونة الخدمة" class="img-thumbnail" style="width: 120px; height: auto;">
                                </div>
                            @endif

                            <input type="file"
                                id="icon"
                                name="icon"
                                class="form-control @error('icon') is-invalid @enderror"
                                accept="icon/*">
                                
                            @error('icon')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-primary" style="background-image: linear-gradient(310deg, #179ee8 0%, #1759e8 100%);">حفظ</button>
                    <a href="{{ route('services.index') }}" class="btn btn-secondary">رجوع</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const container = document.getElementById('features-container');
    document.getElementById('add-feature-btn').addEventListener('click', function () {

        const featureRow = document.createElement('div');
        featureRow.classList.add('row', 'mb-3', 'feature-row');

        featureRow.innerHTML = `
            <div class="col-md-5">
                <input type="text" class="form-control" name="ar_feature[]" placeholder="الميزة (عربي)">
            </div>
            <div class="col-md-5">
                <input type="text" class="form-control" name="en_feature[]" placeholder="الميزة (إنجليزي)">
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-danger w-100 remove-feature-btn">حذف</button>
            </div>
        `;

        container.appendChild(featureRow);
    });

    document.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-feature-btn')) {
            e.target.closest('.feature-row').remove();
        }
    });
</script>

@endsection