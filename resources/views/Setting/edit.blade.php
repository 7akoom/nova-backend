@extends('welcome')

@section('content')

<div class="container-fluid py-4">
    <div class="card shadow">
        <div class="card-header">
            <h5 class="mb-0">تعديل إعدادات الموقع</h5>
        </div>

        <div class="card-body">

            <form action="{{ route('settings.update', $setting->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="ar_address">العنوان (عربي)</label>
                            <input type="text"
                                   class="form-control @error('ar_address') is-invalid @enderror"
                                   id="ar_address"
                                   name="ar_address"
                                   value="{{ old('ar_address', $setting->ar_address) }}">
                            @error('ar_address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="en_address">العنوان (إنجليزي)</label>
                            <input type="text"
                                   class="form-control @error('en_address') is-invalid @enderror"
                                   id="en_address"
                                   name="en_address"
                                   value="{{ old('en_address', $setting->en_address) }}">
                            @error('en_address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="phone">رقم الهاتف</label>
                            <input type="text"
                                   class="form-control @error('phone') is-invalid @enderror"
                                   id="phone"
                                   name="phone"
                                   value="{{ old('phone', $setting->phone) }}">
                            @error('phone')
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
                                   value="{{ old('email', $setting->email) }}">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="facebook_url">رابط الفيسبوك</label>
                            <input type="text"
                                   class="form-control @error('facebook_url') is-invalid @enderror"
                                   id="facebook_url"
                                   name="facebook_url"
                                   value="{{ old('facebook_url', $setting->facebook_url) }}">
                            @error('facebook_url')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="instagram_url">رابط الإنستغرام</label>
                            <input type="text"
                                   class="form-control @error('instagram_url') is-invalid @enderror"
                                   id="instagram_url"
                                   name="instagram_url"
                                   value="{{ old('instagram_url', $setting->instagram_url) }}">
                            @error('instagram_url')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="ar_about_us">من نحن (عربي)</label>
                            <textarea class="form-control @error('ar_about_us') is-invalid @enderror"
                                      id="ar_about_us"
                                      name="ar_about_us"
                                      rows="5">{{ old('ar_about_us', $setting->ar_about_us) }}</textarea>
                            @error('ar_about_us')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="en_about_us">من نحن (إنجليزي)</label>
                            <textarea class="form-control @error('en_about_us') is-invalid @enderror"
                                      id="en_about_us"
                                      name="en_about_us"
                                      rows="5">{{ old('en_about_us', $setting->en_about_us) }}</textarea>
                            @error('en_about_us')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-primary"
                            style="background-image: linear-gradient(310deg, #179ee8 0%, #1759e8 100%);">
                        حفظ
                    </button>

                    <a href="/" class="btn btn-secondary">رجوع</a>
                </div>

            </form>

        </div>
    </div>
</div>

@endsection
