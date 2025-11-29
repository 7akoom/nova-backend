@extends('welcome')

@section('content')

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <a href="{{ route('services.create') }}"
                        class="btn btn-sm text-white"
                        style="background-image: linear-gradient(310deg, #179ee8 0%, #1759e8 100%);">
                            إضافة خدمة
                    </a>
                    <h6>جدول الخدمات</h6>
                </div>
                <div class="card-body px-0 pt-0 pb-2">
                    <div class="table-responsive p-0">
                    <table class="table align-items-center mb-0">
                        <thead>
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">الصورة</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">الاسم</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">العنوان</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">تاريخ الإضافة</th>
                                <th class="text-secondary opacity-7"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($services as $service)
                                <tr>
                                    <td>
                                        <div class="d-flex px-2 py-1">
                                            <div>
                                                <img src="{{ $service->icon ? asset($service->icon) : asset('assets/img/nova-logo.png') }}"
                                                    class="avatar avatar-sm me-3" alt="user">
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <p class="text-xs font-weight-bold mb-0">{{ $service->ar_name }}</p>
                                        <p class="text-xs text-secondary mb-0">{{ $service->en_name }}</p>
                                    </td>
                                    <td>
                                        <p class="text-xs font-weight-bold mb-0">{{ $service->ar_title }}</p>
                                        <p class="text-xs text-secondary mb-0">{{ $service->en_title }}</p>
                                    </td>
                                    <td class="align-middle text-center">
                                        <span class="text-secondary text-xs font-weight-bold">
                                            {{ $service->created_at->format('Y-m-d') }}
                                        </span>
                                    </td>
                                    <td class="align-middle">
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('services.edit', ['service' => $service->id]) }}" 
                                            class="btn btn-sm btn-outline-primary d-flex align-items-center text-white">
                                                تعديل
                                            </a>

                                            <form action="{{ route('services.destroy', $service->id) }}" method="POST" class="delete-form">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" 
                                                        class="btn btn-sm btn-outline-danger d-flex align-items-center delete-btn">
                                                    حذف
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    @if ($services->count() == 0)
                        <div class="text-center mt-4">
                            <svg width="220" height="220" viewBox="0 0 220 220" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                            <g>
                                <rect x="50" y="60" width="120" height="80" rx="12" fill="#4C82F7" opacity="0.15">
                                    <animate attributeName="y" values="60;55;60" dur="2s" repeatCount="indefinite" />
                                </rect>
                                <line x1="65" y1="85" x2="155" y2="85" stroke="#4C82F7" stroke-width="3" opacity="0.6"
                                    stroke-linecap="round">
                                    <animate attributeName="x2" values="155;120;155" dur="1.6s" repeatCount="indefinite" />
                                </line>
                                <line x1="65" y1="105" x2="130" y2="105" stroke="#4C82F7" stroke-width="3" opacity="0.6"
                                    stroke-linecap="round">
                                    <animate attributeName="x2" values="130;95;130" dur="1.6s" repeatCount="indefinite" />
                                </line>
                            </g>
                            <g>
                                <circle cx="140" cy="140" r="22" fill="#4C82F7" opacity="0.2">
                                    <animate attributeName="cy" values="140;135;140" dur="2s" repeatCount="indefinite" />
                                </circle>
                                <circle cx="135" cy="135" r="10" stroke="#4C82F7" stroke-width="3" fill="none" />
                                <line x1="143" y1="143" x2="155" y2="155" stroke="#4C82F7" stroke-width="3"
                                    stroke-linecap="round" />
                            </g>
                                <text x="110" y="190" text-anchor="middle" fill="#4C82F7"
                                    font-size="17" font-family="Arial" opacity="0.9">
                                    لا توجد بيانات
                                    <animate attributeName="opacity" values="0.4;1;0.4" dur="2s" repeatCount="indefinite" />
                                </text>
                            </svg>
                        </div>
                    @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection