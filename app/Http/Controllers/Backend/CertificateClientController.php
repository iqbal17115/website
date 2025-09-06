<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCertificateClientRequest;
use App\Http\Requests\UpdateCertificateClientRequest;
use App\Models\CertificateClient;
use App\Services\CertificateClientService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Lang;

class CertificateClientController extends Controller
{
    protected $certificateClientService;

    public function __construct(CertificateClientService $certificateClientService)
    {
        $this->certificateClientService = $certificateClientService;
    }

    /**
     * List Page
     *
     * @return View|\Illuminate\Foundation\Application|Factory|Application
     */
    public function index(): View|\Illuminate\Foundation\Application|Factory|Application
    {
        try {
            $certificateClients = $this->certificateClientService->getAllCertificateClients();
            return view('backend.certificate_clients.index', compact('certificateClients'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while fetching the certificate/client: ' . $e->getMessage());
        }
    }

    /**
     * Create Page
     *
     * @return Application|Factory|View|\Illuminate\Foundation\Application
     */
    public function create(): \Illuminate\Foundation\Application|View|Factory|Application
    {
        return view('backend.certificate_clients.create');
    }

    /**
     * Store Certificate/Client
     *
     * @param StoreCertificateClientRequest $request
     * @return RedirectResponse
     */
    public function store(StoreCertificateClientRequest $request): RedirectResponse
    {
        try {
            $this->certificateClientService->createCertificateClient($request->all());
            return redirect()->route('certificate_clients.index')->with('success', Lang::get('messages.success.created'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while creating the certificate/client: ' . $e->getMessage());
        }
    }

    public function show(CertificateClient $certificateClient): View|\Illuminate\Foundation\Application|Factory|Application
    {
        try {
            return view('backend.certificate_clients.show', compact('certificateClient'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while fetching the certificate/client: ' . $e->getMessage());
        }
    }

    /**
     * Edit Page
     *
     * @param CertificateClient $product
     * @return Application|Factory|View|\Illuminate\Foundation\Application
     */
    public function edit(CertificateClient $certificateClient): \Illuminate\Foundation\Application|View|Factory|Application
    {
        try {
            return view('backend.certificate_clients.edit', compact('certificateClient'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while fetching the certificate/client: ' . $e->getMessage());
        }
    }

    public function update(UpdateCertificateClientRequest $request, CertificateClient $certificateClient): RedirectResponse
    {
        try {
            $this->certificateClientService->updateCertificateClient($certificateClient, $request->validated());
            return redirect()->route('certificate_clients.index')->with('success', Lang::get('messages.success.updated'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while creating the certificate/client: ' . $e->getMessage());
        }
    }

    public function destroy(CertificateClient $certificateClient): RedirectResponse
    {
        try {
            $this->certificateClientService->deleteCertificateClient($certificateClient);
            return redirect()->route('certificate_clients.index')->with('success', Lang::get('messages.success.deleted'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while creating the certificate/client: ' . $e->getMessage());
        }
    }
}