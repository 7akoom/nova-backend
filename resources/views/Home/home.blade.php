@extends('welcome')

@section('content')
<div class="col-lg-3 col-sm-6 mb-lg-0 mb-4">
    <div class="card">
        <div class="card-body p-3">
            <div class="row">
                <div class="col-8">
                    <div class="numbers">
                        <p class="text-sm mb-0 text-capitalize font-weight-bold">عدد الموظفين</p>
                        <h5 class="font-weight-bolder mb-0">
                            {{$employees}}
                        </h5>
                    </div>
                </div>
                <div class="col-4 text-start">
                    <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                        <i class="ni ni-world text-lg opacity-10" aria-hidden="true"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="col-lg-3 col-sm-6 mb-lg-0 mb-4">
    <div class="card">
        <div class="card-body p-3">
            <div class="row">
                <div class="col-8">
                    <div class="numbers">
                        <p class="text-sm mb-0 text-capitalize font-weight-bold">عدد العملاء</p>
                        <h5 class="font-weight-bolder mb-0">
                            {{$clients}}
                        </h5>
                    </div>
                </div>
                <div class="col-4 text-start">
                    <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                        <i class="ni ni-world text-lg opacity-10" aria-hidden="true"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="col-lg-3 col-sm-6 mb-lg-0 mb-4">
    <div class="card">
        <div class="card-body p-3">
            <div class="row">
                <div class="col-8">
                    <div class="numbers">
                        <p class="text-sm mb-0 text-capitalize font-weight-bold">عدد الخدمات</p>
                        <h5 class="font-weight-bolder mb-0">
                            {{$services}}
                        </h5>
                    </div>
                </div>
                <div class="col-4 text-start">
                    <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                        <i class="ni ni-world text-lg opacity-10" aria-hidden="true"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
        
<div class="col-lg-3 col-sm-6">
    <div class="card">
        <div class="card-body p-3">
            <div class="row">
                <div class="col-8">
                    <div class="numbers">
                        <p class="text-sm mb-0 text-capitalize font-weight-bold">عدد المدراء</p>
                        <h5 class="font-weight-bolder mb-0">
                            {{$admins}}
                        </h5>
                    </div>
                </div>
                <div class="col-4 text-start">
                    <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                        <i class="ni ni-world text-lg opacity-10" aria-hidden="true"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid py-4">
    <div class="card shadow">
        <div class="card-header">
            <h5 class="mb-0">إعدادات الموقع</h5>
        </div>
        <div class="card-body">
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
                        <label for="facebook_url">رابط صفحة الفيسبوك</label>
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
                        <label for="instagram_url">رابط حساب الإنستغرام</label>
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
                <a href="{{ route('settings.edit', ['setting' => $setting->id]) }}" 
                class="btn btn-primary" 
                style="background-image: linear-gradient(310deg, #179ee8 0%, #1759e8 100%);">
                تعديل
                </a>
            </div>
        </div>
    </div>
</div>
@endsection