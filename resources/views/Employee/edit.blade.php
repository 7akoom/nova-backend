@extends('welcome')

@section('content')

<div class="container-fluid py-4">
    <div class="card shadow">
        <div class="card-header">
            <h5 class="mb-0">تعديل موظف</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('employees.update', ['employee'=> $employee->id]) }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf
                 @method('PUT')

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="name">اسم الموظف</label>
                            <input type="text"
                                   class="form-control @error('name') is-invalid @enderror"
                                   id="name"
                                   name="name"
                                   value="{{ old('name', $employee->name) }}">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="email">الإيميل</label>
                            <input type="text"
                                   class="form-control @error('email') is-invalid @enderror"
                                   id="email"
                                   name="email"
                                   value="{{ old('email', $employee->email) }}">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="ar_position">الوظيفة (عربي)</label>
                            <input type="text"
                                   class="form-control @error('ar_position') is-invalid @enderror"
                                   id="ar_position"
                                   name="ar_position"
                                   value="{{ old('ar_position', $employee->ar_position) }}">
                            @error('ar_position')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="en_position">الوظيفة (إنجليزي)</label>
                            <input type="text"
                                   class="form-control @error('en_position') is-invalid @enderror"
                                   id="en_position"
                                   name="en_position"
                                   value="{{ old('en_position', $employee->en_position) }}">
                            @error('en_position')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group mb-6">
                            <label for="image">الصورة</label>

                            @if($employee->image)
                                <div class="mb-2">
                                    <img src="{{ asset($employee->image) }}" alt="صورة الموظف" class="img-thumbnail" style="width: 120px; height: auto;">
                                </div>
                            @endif

                            <input type="file"
                                id="image"
                                name="image"
                                class="form-control @error('image') is-invalid @enderror"
                                accept="image/*">
                                
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-primary" style="background-image: linear-gradient(310deg, #179ee8 0%, #1759e8 100%);">حفظ</button>
                    <a href="{{ route('employees.index') }}" class="btn btn-secondary">رجوع</a>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection