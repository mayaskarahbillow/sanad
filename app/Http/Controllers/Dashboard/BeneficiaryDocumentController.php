<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Beneficiary;
use App\Models\BeneficiaryDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BeneficiaryDocumentController extends Controller
{
    public function index(Beneficiary $beneficiary)
    {
        $this->authorizeAction('view');

        $documents = $beneficiary->documents()
            ->with('uploader')
            ->latest()
            ->paginate(10);

        return view(
            'dashboard.pages.beneficiary-documents.index',
            compact('beneficiary', 'documents')
        );
    }

    public function create(Beneficiary $beneficiary)
    {
        $this->authorizeAction('create');

        return view(
            'dashboard.pages.beneficiary-documents.create',
            compact('beneficiary')
        );
    }

    public function store(
        Request $request,
        Beneficiary $beneficiary
    ) {
        $this->authorizeAction('create');

        $data = $this->validatedData($request);

        $request->validate([
            'file' => [
                'required',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'mimetypes:application/pdf,image/jpeg,image/png',
                'max:5120',
            ],
        ]);

        $file = $request->file('file');

        $mimeType = $file->getMimeType();

        $extension = match ($mimeType) {
            'application/pdf' => 'pdf',
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
        };

        $data['original_name'] = Str::limit(
            basename(str_replace('\\', '/', $file->getClientOriginalName())),
            255,
            ''
        );

        $data['mime_type'] = $mimeType;
        $data['file_size'] = $file->getSize();
        $data['uploaded_by'] = auth('admin')->id();

        $filename = Str::uuid() . '.' . $extension;

        $path = $file->storeAs(
            (string) $beneficiary->id,
            $filename,
            'beneficiary_documents'
        );

        abort_unless(is_string($path), 500);

        $data['file_path'] = $path;

        try {
            $beneficiary->documents()->create($data);
        } catch (\Throwable $exception) {
            try {
                Storage::disk('beneficiary_documents')
                    ->delete($path);
            } catch (\Throwable $cleanupError) {
                report($cleanupError);
            }

            throw $exception;
        }

        return redirect()
            ->route(
                'dashboard.beneficiaries.documents.index',
                $beneficiary
            )
            ->with('success', __('website.document_uploaded_successfully'));
    }

    public function download(
        Beneficiary $beneficiary,
        BeneficiaryDocument $document
    ) {
        $this->authorizeAction('download');

        $this->ensureOwnership($beneficiary, $document);

        $disk = Storage::disk('beneficiary_documents');

        abort_unless(
            $disk->exists($document->file_path),
            404
        );

        $extension = match ($document->mime_type) {
            'application/pdf' => 'pdf',
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            default => 'bin',
        };

        return $disk->download(
            $document->file_path,
            'document-' . $document->id . '.' . $extension,
            [
                'Cache-Control' => 'private, no-store',
                'X-Content-Type-Options' => 'nosniff',
                'Content-Type' => 'application/octet-stream',
            ]
        );
    }

    public function edit(
        Beneficiary $beneficiary,
        BeneficiaryDocument $document
    ) {
        $this->authorizeAction('update');

        $this->ensureOwnership($beneficiary, $document);

        return view(
            'dashboard.pages.beneficiary-documents.edit',
            compact('beneficiary', 'document')
        );
    }

    public function update(
        Request $request,
        Beneficiary $beneficiary,
        BeneficiaryDocument $document
    ) {
        $this->authorizeAction('update');

        $this->ensureOwnership($beneficiary, $document);

        $document->update(
            $this->validatedData($request)
        );

        return redirect()
            ->route(
                'dashboard.beneficiaries.documents.index',
                $beneficiary
            )
            ->with('success', __('website.document_details_updated_successfully'));
    }

    public function destroy(
        Beneficiary $beneficiary,
        BeneficiaryDocument $document
    ) {
        $this->authorizeAction('delete');

        $this->ensureOwnership($beneficiary, $document);

        $disk = Storage::disk('beneficiary_documents');

        if ($disk->exists($document->file_path)) {
            abort_unless(
                $disk->delete($document->file_path),
                500
            );
        }

        $document->delete();

        return redirect()
            ->route(
                'dashboard.beneficiaries.documents.index',
                $beneficiary
            )
            ->with('success', __('website.document_deleted_successfully'));
    }

    private function authorizeAction(string $action): void
    {
        Gate::authorize('beneficiaries.view');
        Gate::authorize('documents.view');

        if ($action !== 'view') {
            Gate::authorize('documents.' . $action);
        }
    }

    private function ensureOwnership(
        Beneficiary $beneficiary,
        BeneficiaryDocument $document
    ): void {
        abort_unless(
            (int) $document->beneficiary_id ===
            (int) $beneficiary->id,
            404
        );
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'title' => [
                'required',
                'string',
                'max:255',
            ],

            'document_type' => [
                'required',
                Rule::in([
                    'identity',
                    'family_record',
                    'medical',
                    'proof_of_residence',
                    'other',
                ]),
            ],

            'notes' => [
                'nullable',
                'string',
                'max:5000',
            ],
        ]);
    }
}