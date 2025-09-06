<?php

namespace App\Services;

use App\Models\CertificateClient;

class CertificateClientService
{
    public function getCertificateClientByType($types = null): array
    {
        // Prepare the query to retrieve certificate & Clents
        $query = CertificateClient::query();

        $query->when($types !== null, function ($query) use ($types) {
            return $query->whereIn("type", $types);
        });

        // Retrieve the certificate & client
        $certificateClients = $query->get();

        // Prepare the content array with the required data dynamically
        $content = [];

        foreach ($certificateClients as $certificateClient) {
            $content[$certificateClient->type . '_lists'][] = $certificateClient;
        }

        return $content;
    }
    public function getAllCertificateClients()
    {
        return CertificateClient::get();
    }

    public function createCertificateClient(array $data)
    {
        $certificateClient = CertificateClient::create([
            'type' => $data['type'],
            'name' => $data['name'],
            'details' => $data['details']
        ]);
        if ($data['image']) {
            $media = $certificateClient->media()->create([
                'mediaable_id' => $certificateClient->id,
                // Set the mediaable_id
                'mediaable_type' => CertificateClient::class,
                'file_path' => $data['image']->store('images', 'public'),
            ]);
            // You can also add additional logic for processing the uploaded image here
        }

        return $certificateClient;
        // return CertificateClient::create($data);
    }

    public function getCertificateClientById($id)
    {
        return CertificateClient::findOrFail($id);
    }

    public function updateCertificateClient($certificateClient, array $data)
    {
        $certificateClient->update($data);

        if (isset($data['image']) && $data['image']) {
            $media = $certificateClient->media()->firstOrNew([
                'mediaable_type' => CertificateClient::class,
            ]);
            // Update the media file path
            $media->file_path = $data['image']->store('images', 'public');
            $media->save();
        }

        return $certificateClient;
    }
    public function deleteCertificateClient($certificateClient)
    {
        // Delete the associated media file
        $certificateClient->media()->delete();

        // Delete the certificate/client
        $certificateClient->delete();
    }
}