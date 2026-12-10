@extends('layouts.client.vendor')
@section('title','Company | Chatbot Documents')
@section('content')
@php $user = auth()->user(); @endphp
<style>
    #helpicon {
        top:8px;
        position: relative;
        cursor: pointer;
        padding-left: 7px;
        font-size: 17px;
        font-family: sans-serif;
    }
    button.btn.btn-info {
        padding: 12px;
        margin: 45px;
    }
    .sub_header_in.sticky_header {
        padding: 45px 0px 10px 0px !important;
    }
    .modal-content {
        background-color: #fff;
    }
    #helpiconText {
        position: absolute;
        top: 0;
        transform: translate(-12%, 6%);
        background: #e9f3f4;
        color: #555a6b;
        border: 1px solid #203864;
        white-space: normal;
        padding: 12px 17px;
        border-radius: 7px;
        width:230px;
        height: auto;
        visibility: hidden;
        opacity: 0;
        font-size: 12px;
        font-weight: 400;
        transition: opacity 0.5s ease;
        box-shadow: 0px 10px 20px rgb(32 56 100 / 51%);
    }
    #helpicon:hover:after {
        top: 14px;
        content: "";
        position: absolute;
        bottom: 100%;
        left: 16px;
        margin-left: -5px;
        border-width: 5px;
        border-style: solid;
        border-color: transparent transparent #203864 transparent;
    }

    #helpiconText::before {
        content: "";
        position: absolute;
        left: 50%;
        top: 100%;
        transform: translateX(-50%);
        border-color: black;
    }

    #helpicon:hover #helpiconText {
        visibility: visible;
        opacity: 1;
        top: 69%;
        z-index: 99;
    }
    .company-document-preview {
        position: relative;
        width: 96px;
        height: 124px;
        margin-bottom: 8px;
        overflow: hidden;
        border: 1px solid #d5dce7;
        border-radius: 6px;
        background: #f3f5f8;
        box-shadow: 0 2px 6px rgb(25 42 70 / 12%);
    }
    .company-document-preview iframe {
        display: block;
        width: 100%;
        height: 100%;
        border: 0;
        pointer-events: none;
    }
    .company-document-preview-trigger {
        position: absolute;
        inset: 0;
        display: flex;
        align-items: flex-end;
        justify-content: center;
        width: 100%;
        padding: 8px 4px;
        border: 0;
        background: linear-gradient(transparent 55%, rgb(18 35 64 / 68%));
        color: #fff;
        cursor: pointer;
        font-size: 11px;
        font-weight: 600;
        opacity: .85;
        transition: opacity .18s ease;
    }
    .company-document-preview:hover .company-document-preview-trigger,
    .company-document-preview-trigger:focus-visible {
        opacity: 1;
    }
    .company-document-name {
        display: block;
        max-width: 220px;
        overflow-wrap: anywhere;
    }
    .company-pdf-modal[hidden] {
        display: none;
    }
    .company-pdf-modal {
        position: fixed;
        inset: 0;
        z-index: 20000;
        display: grid;
        place-items: center;
        padding: 24px;
    }
    .company-pdf-modal-backdrop {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        border: 0;
        background: rgb(10 20 35 / 72%);
        cursor: default;
    }
    .company-pdf-modal-dialog {
        position: relative;
        z-index: 1;
        display: flex;
        flex-direction: column;
        width: min(1000px, 100%);
        height: min(88vh, 900px);
        overflow: hidden;
        border-radius: 10px;
        background: #fff;
        box-shadow: 0 18px 60px rgb(0 0 0 / 35%);
    }
    .company-pdf-modal-header {
        display: flex;
        flex: 0 0 auto;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        min-height: 56px;
        padding: 10px 16px;
        border-bottom: 1px solid #e3e7ed;
        background: #fff;
    }
    .company-pdf-modal-title {
        margin: 0;
        overflow: hidden;
        color: #263449;
        font-size: 16px;
        font-weight: 600;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .company-pdf-modal-close {
        flex: 0 0 auto;
        width: 36px;
        height: 36px;
        border: 0;
        border-radius: 6px;
        background: #f0f2f5;
        color: #263449;
        cursor: pointer;
        font-size: 24px;
        line-height: 1;
    }
    .company-pdf-modal-close:hover {
        background: #e2e7ee;
    }
    .chatbot-settings-status {
        margin-bottom: 0;
        color: #536176;
    }
    .chatbot-setting-card {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        padding: 18px;
        border: 1px solid #dde3ec;
        border-radius: 10px;
        background: #f8fafc;
    }
    .chatbot-setting-icon {
        display: inline-flex;
        flex: 0 0 42px;
        align-items: center;
        justify-content: center;
        width: 42px;
        height: 42px;
        border-radius: 10px;
        background: #edf3ff;
        color: #315ea8;
    }
    .chatbot-setting-icon i {
        font-size: 19px;
    }
    .chatbot-setting-content {
        flex: 1 1 auto;
        min-width: 0;
    }
    .chatbot-setting-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 5px;
    }
    .chatbot-setting-title {
        margin: 0;
        color: #263449;
        font-size: 15px;
        font-weight: 700;
    }
    .chatbot-setting-card .form-switch {
        flex: 0 0 auto;
        margin: 0;
        padding-left: 0;
    }
    .chatbot-setting-card .form-switch .form-check-input {
        float: none;
        width: 48px;
        height: 20px;
        margin: 15px -20px;
        cursor: pointer;
        background-color: #aeb7c5;
        border-color: #aeb7c5;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='-4 -4 8 8'%3e%3ccircle r='3' fill='%23fff'/%3e%3c/svg%3e");
    }
    .chatbot-setting-card .form-switch .form-check-input:checked {
        background-color: #315ea8;
        border-color: #315ea8;
    }
    .chatbot-settings-status {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        color: #66738a;
        font-size: 13px;
        line-height: 1.45;
    }
    .chatbot-settings-status i {
        margin-top: 3px;
        color: #8a96a8;
        font-size: 12px;
    }
    .chatbot-settings-status.is-enabled i {
        color: #198754;
    }
    @media (max-width: 480px) {
        .chatbot-setting-card {
            gap: 10px;
            padding: 14px;
        }
        .chatbot-setting-icon {
            flex-basis: 36px;
            width: 36px;
            height: 36px;
        }
    }
    .company-pdf-modal-frame {
        flex: 1 1 auto;
        width: 100%;
        min-height: 0;
        border: 0;
        background: #e7eaf0;
    }
    @media (max-width: 600px) {
        .company-document-preview-trigger {
            opacity: .8;
        }
        .company-pdf-modal {
            padding: 10px;
        }
        .company-pdf-modal-dialog {
            width: 100%;
            height: 92vh;
            border-radius: 8px;
        }
    }
</style>
<div class="sub_header_in sticky_header">
    <div class="container-fluid">
        <h1>Company Chatbot Documents</h1>
        <x-client.company_account_menu />
    </div>
</div>
<main>

    <div class="container">

        {{-- <h4> Company Documents (AI Chatbot)</h4> --}}

        @php
            $statusClasses = [
                'pending' => 'bg-secondary',
                'processing' => 'bg-info',
                'completed' => 'bg-success',
                'failed' => 'bg-danger',
            ];
        @endphp

        @php
            $successMessage = session('success');
            $errorMessage = session('error');
            $alertMessage = $successMessage ?: $errorMessage;
        @endphp
        @isset($alertMessage)
            <div class="alert alert-{{ $successMessage ? 'success' : 'danger' }}">
                {{ $alertMessage }}
            </div>
        @endisset

        {{-- Validation errors --}}
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row">

            <div class="col-md-8">
                {{-- Upload PDF --}}
                <div class="card mb-4">

                    <div class="card-header">
                        Upload Company PDFs
                    </div>

                    <div class="card-body">

                        <form action="{{ route('company.documents.store') }}" method="POST" enctype="multipart/form-data" >

                            @csrf
                            <div class="mb-3">
                                <label class="form-label">
                                    Select PDF Documents
                                </label>

                                <input
                                    type="file"
                                    name="pdfs[]"
                                    class="form-control"
                                    accept=".pdf,application/pdf"
                                    multiple
                                    required
                                >

                                <small class="text-muted">
                                    Maximum 5 PDFs per upload.
                                    Maximum size 20 MB per PDF.
                                </small>

                            </div>

                            <button type="submit" class="btn btn-primary">
                                Upload Documents
                            </button>

                        </form>

                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-header">
                        <div class="">
                            .
                        </div>
                    </div>
                    <div class="card-body">
                        <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#chatbotSettingsModal">
                             Chatbot Settings
                        </button>
                        @if($chatbotEnabled == 1)
                            <span class="badge bg-success" style="color: #fff; padding: 5px;">Enabled</span>
                        @else
                            <span class="badge bg-danger" style="color: #fff; padding: 5px;">Disabled</span>
                        @endif

                    </div>
                </div>

            </div>

        </div>

        <div class="modal fade" id="chatbotSettingsModal" tabindex="-1" aria-labelledby="chatbotSettingsModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <form action="{{ route('company.documents.settings') }}" method="POST">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title" id="chatbotSettingsModalLabel">Company Chatbot Settings</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="chatbot-setting-card">
                                <span class="chatbot-setting-icon" aria-hidden="true">
                                    <i class="fas fa-comments"></i>
                                </span>
                                <div class="chatbot-setting-content">
                                    <div class="chatbot-setting-heading">
                                        <label class="chatbot-setting-title" for="chatbot_enabled">
                                            Enable company chatbot
                                        </label>
                                        <div class="form-check form-switch">
                                            <input type="hidden" name="chatbot_enabled" value="0">
                                            <input
                                                class="form-check-input"
                                                type="checkbox"
                                                role="switch"
                                                id="chatbot_enabled"
                                                name="chatbot_enabled"
                                                value="1"
                                                aria-describedby="chatbot-settings-status"
                                                {{ old('chatbot_enabled', $chatbotEnabled) ? 'checked' : '' }}
                                            >
                                        </div>
                                    </div>
                                    <p class="chatbot-settings-status {{ old('chatbot_enabled', $chatbotEnabled) ? 'is-enabled' : '' }}" id="chatbot-settings-status">
                                        <i class="fas {{ old('chatbot_enabled', $chatbotEnabled) ? 'fa-check-circle' : 'fa-info-circle' }}" aria-hidden="true"></i>
                                        <span>
                                            {{ old('chatbot_enabled', $chatbotEnabled)
                                                ? 'The chatbot is visible and available on your shop page.'
                                                : 'When disabled, the chatbot will not appear on your shop page.' }}
                                        </span>
                                    </p>
                                </div>
                            </div>

                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Save Settings</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Uploaded documents --}}
        <div class="card">

            <div class="card-header">
                Uploaded Company Documents
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Document</th>
                                <th>Size</th>
                                <th>Status</th>
                                <th>Uploaded Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($documents as $document)
                                <tr>
                                    <td>{{ $documents->firstItem() + $loop->index }}</td>
                                    <td>
                                        <div class="company-document-preview">
                                            <iframe
                                                src="{{ route('company.documents.preview', $document->id) }}#page=1&toolbar=0&navpanes=0&scrollbar=0&view=FitH"
                                                title="PDF thumbnail: {{ $document->original_name }}"
                                                loading="lazy"
                                                tabindex="-1"
                                                aria-hidden="true"
                                            ></iframe>
                                            <button
                                                type="button"
                                                class="company-document-preview-trigger"
                                                data-preview-url="{{ route('company.documents.preview', $document->id) }}"
                                                data-document-name="{{ $document->original_name }}"
                                                aria-label="Open preview of {{ $document->original_name }}"
                                            >
                                                <span>Click to enlarge</span>
                                            </button>
                                        </div>
                                        <span class="company-document-name">{{ $document->original_name }}</span>
                                    </td>
                                    <td>
                                        {{ number_format( $document->file_size / 1048576, 2 ) }} MB
                                    </td>
                                    <td>
                                        <span style="color: #fff; padding: 5px;" class="badge {{ $statusClasses[$document->status] ?? 'bg-secondary' }}">
                                            {{ ucfirst($document->status) }}
                                        </span>
                                        @if($document->status === 'failed' && $document->processing_error)
                                            <small class="text-danger d-block mt-1">
                                                {{ $document->processing_error }}
                                            </small>
                                        @endif
                                    </td>
                                    <td>
                                        {{ $document->created_at->format('d M Y') }}
                                    </td>
                                    <td>
                                        {{-- Replace PDF --}}
                                        <form action="{{ route('company.documents.update', $document->id ) }}" method="POST" enctype="multipart/form-data" class="mb-2" >
                                            @csrf
                                            @method('PUT')
                                            <input type="file"  name="pdf" accept=".pdf,application/pdf" required >
                                            <button  type="submit" class="btn btn-sm btn-warning" >
                                                Replace
                                            </button>
                                        </form>

                                        {{-- Delete PDF --}}
                                        <form
                                            action="{{ route( 'company.documents.destroy', $document->id ) }}"
                                            method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this PDF?' )"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-sm btn-danger" >
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">
                                        No company documents uploaded yet.
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>

                {{ $documents->links() }}

            </div>
        </div>

    </div>

    <div class="company-pdf-modal" id="company-pdf-modal" aria-hidden="true" hidden>
        <button
            type="button"
            class="company-pdf-modal-backdrop"
            aria-label="Close PDF preview"
            data-pdf-preview-close
        ></button>
        <section
            class="company-pdf-modal-dialog"
            role="dialog"
            aria-modal="true"
            aria-labelledby="company-pdf-modal-title"
            tabindex="-1"
        >
            <header class="company-pdf-modal-header">
                <h2 class="company-pdf-modal-title" id="company-pdf-modal-title">PDF preview</h2>
                <button
                    type="button"
                    class="company-pdf-modal-close"
                    aria-label="Close PDF preview"
                    data-pdf-preview-close
                >&times;</button>
            </header>
            <iframe
                class="company-pdf-modal-frame"
                id="company-pdf-modal-frame"
                title="Full PDF preview"
                src="about:blank"
            ></iframe>
        </section>
    </div>
</main>

<script>
$(document).ready(function() {
    const chatbotEnabledSwitch = document.getElementById('chatbot_enabled');
    const chatbotStatus = document.getElementById('chatbot-settings-status');

    if (chatbotEnabledSwitch && chatbotStatus) {
        function updateChatbotStatus() {
            const isEnabled = chatbotEnabledSwitch.checked;
            const statusIcon = chatbotStatus.querySelector('i');
            const statusText = chatbotStatus.querySelector('span');

            chatbotStatus.classList.toggle('is-enabled', isEnabled);
            statusIcon.className = 'fas ' + (isEnabled ? 'fa-check-circle' : 'fa-info-circle');
            statusText.textContent = isEnabled
                ? 'The chatbot is visible and available on your shop page.'
                : 'When disabled, the chatbot will not appear on your shop page.';
        }

        chatbotEnabledSwitch.addEventListener('change', updateChatbotStatus);
    }

    const previewModal = document.getElementById('company-pdf-modal');
    const previewFrame = document.getElementById('company-pdf-modal-frame');
    const previewTitle = document.getElementById('company-pdf-modal-title');
    const previewDialog = previewModal.querySelector('.company-pdf-modal-dialog');
    let activePreviewTrigger = null;

    function closePdfPreview() {
        previewModal.hidden = true;
        previewModal.setAttribute('aria-hidden', 'true');
        previewFrame.src = 'about:blank';
        document.body.style.overflow = '';

        if (activePreviewTrigger) {
            activePreviewTrigger.focus();
            activePreviewTrigger = null;
        }
    }

    document.querySelectorAll('.company-document-preview-trigger').forEach(function (trigger) {
        trigger.addEventListener('click', function () {
            activePreviewTrigger = trigger;
            previewTitle.textContent = trigger.dataset.documentName;
            previewFrame.src = trigger.dataset.previewUrl;
            previewFrame.title = 'PDF preview: ' + trigger.dataset.documentName;
            previewModal.hidden = false;
            previewModal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
            previewDialog.focus();
        });
    });

    previewModal.querySelectorAll('[data-pdf-preview-close]').forEach(function (button) {
        button.addEventListener('click', closePdfPreview);
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && !previewModal.hidden) {
            closePdfPreview();
        }
    });
});
</script>
@endsection
