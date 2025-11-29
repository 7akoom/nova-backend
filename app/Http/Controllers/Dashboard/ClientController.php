<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\Client;
use App\Services\ClientService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Client\StoreRequest;
use App\Http\Requests\Client\UpdateRequest;

class ClientController extends Controller
{
    protected $clientService;

    public function __construct(ClientService $clientService)
    {
        $this->clientService = $clientService;
    }

    public function index()
    {
        $clients = Client::all();
        return view('client.index', compact('clients'));
    }

    public function create()
    {
        return view('client.create');
    }

    public function store(StoreRequest $request)
    {
        $this->clientService->store($request->validated());

        return redirect()->route('clients.index')->with('success', 'تم إضافة العميل بنجاح');
    }

    public function edit(Client $client)
    {
        return view('client.edit', compact('client'));
    }

    public function update(UpdateRequest $request, Client $client)
    {
        $this->clientService->update($client, $request->validated());

        return redirect()->route('clients.index')->with('success', 'تم تعديل العميل بنجاح');
    }

    public function destroy(Client $client)
    {
        $this->clientService->delete($client);

        return redirect()->route('clients.index')->with('success', 'تم حذف العميل بنجاح');
    }
}
