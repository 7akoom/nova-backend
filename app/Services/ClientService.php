<?php

namespace App\Services;

use App\Models\Client;

class ClientService
{
    public function store(array $data): Client
    {
        if (isset($data['logo'])) {
            $imageName = time() . '_' . $data['logo']->getClientOriginalName();
            $data['logo']->move(public_path('uploads/clients'), $imageName);
            $data['logo'] = 'uploads/clients/' . $imageName;
        }

        return Client::create([
            'name'     => $data['name'],
            'logo'    => $data['logo'],
        ]);
    }

    public function update($client, array $data)
    {
        if (isset($data['logo'])) {
            $imageName = time() . '_' . $data['logo']->getClientOriginalName();
            $data['logo']->move(public_path('uploads/clients'), $imageName);
            $data['logo'] = 'uploads/clients/' . $imageName;

            if ($client->logo && file_exists(public_path($client->logo))) {
                @unlink(public_path($client->logo));
            }
        }

        $client->update([
            'name'     => $data['name'],
            'logo'    => $data['logo'] ?? $client->logo,
        ]);

        return $client;
    }

    public function delete(Client $client)
    {
        if ($client->logo && file_exists(public_path($client->logo))) {
            @unlink(public_path($client->logo));
        }

        return $client->delete();
    }
}
