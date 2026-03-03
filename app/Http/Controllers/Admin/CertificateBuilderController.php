<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CertificateBuilderRequest;
use App\Models\CertificateBuilder;
use App\Traits\FileUpload;
use Illuminate\Http\Request;

class CertificateBuilderController extends Controller
{
    use FileUpload;
    public function index()
    {
        $certificate = CertificateBuilder::first();
        return view('admin.pages.certificate-builder.index', compact('certificate'));
    }

    public function update(CertificateBuilderRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('background')) {
            if (CertificateBuilder::first()?->background) {
                $this->deleteFile(CertificateBuilder::first()->background);
            }
            $data['background'] = $this->uploadFile($request->file('background'), 'Uploads/Certificate-photos');
        }
        if ($request->hasFile('signature')) {
            if (CertificateBuilder::first()?->signature) {
                $this->deleteFile(CertificateBuilder::first()->signature);
            }
            $data['signature'] = $this->uploadFile($request->file('signature'), 'Uploads/Certificate-photos');
        }

        CertificateBuilder::updateOrCreate(['id' => 1], $data);

        return redirect()->back()->with('success', 'Certificate Builder Updated Successfully');
    }
}
