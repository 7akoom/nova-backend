<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\Service;
use App\Services\ServiceService;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Http\Requests\Service\StoreServiceRequest;
use App\Http\Requests\Service\UpdateServiceRequest;

class ServiceController extends Controller
{
    protected $serviceService;

    public function __construct(ServiceService $serviceService)
    {
        $this->serviceService = $serviceService;
    }

    public function index()
    {
        $services = Service::all();
        return view('service.index', compact('services'));
    }

    public function create()
    {
        return view('service.create');
    }

    public function store(StoreServiceRequest $request)
    {
        try {
            $data = $request->validated();

            if ($request->hasFile('icon')) {
                $data['icon'] = $request->file('icon');
            }

            $service = $this->serviceService->store($data);

            Log::info('Service created successfully: ' . $service->id);

            return redirect()->route('services.index')
                ->with('success', 'تم إضافة الخدمة بنجاح');
        } catch (\Exception $e) {
            Log::error('Error creating service: ' . $e->getMessage());
            return back()->withInput()
                ->with('error', 'حدث خطأ أثناء إضافة الخدمة: ' . $e->getMessage());
        }
    }


    public function edit(Service $service)
    {
        $service->load('features');
        return view('service.edit', compact('service'));
    }

    public function update(UpdateServiceRequest $request, Service $service)
    {
        $data = $request->validated();

        if ($request->hasFile('icon')) {
            $data['icon'] = $request->file('icon');
        }

        $this->serviceService->update($service, $data);

        return redirect()->route('services.index')
            ->with('success', 'تم تعديل الخدمة بنجاح');
    }

    public function destroy(Service $service)
    {
        $this->serviceService->delete($service);

        return redirect()->route('services.index')->with('success', 'تم حذف الخدمة بنجاح');
    }
}
