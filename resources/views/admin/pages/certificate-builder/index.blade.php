@extends('admin.layouts.master')

@section('content')
<div class="page-body">
    <div class="container-xl">
        <div class="row">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Certificate Content</h3>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.certificates.update') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="form-group mt-3">
                                <label for="certificate_title">Certificate Title</label>
                                <input type="text" name="title" value="{{ $certificate?->title }}" class="form-control"
                                    id="certificate_title" placeholder="Certificate Title">
                                <x-error-validation field="title"></x-error-validation>
                            </div>

                            <div class="form-group mt-3">
                                <label for="certificate_name">Certificate Subtitle</label>
                                <input type="text" value="{{ $certificate?->sub_title }}" name="sub_title"
                                    class="form-control" placeholder="Certificate subtitle">
                                <x-error-validation field="sub_title"></x-error-validation>
                            </div>

                            <div class="form-group mt-3">
                                <label for="certificate_description">Certificate Description</label>
                                <input name="description" value="{{ $certificate?->description }}" type="text"
                                    class="form-control" id="certificate_description"
                                    placeholder="Certificate Description">
                                <x-error-validation field="description"></x-error-validation>
                            </div>

                            <div class="form-group mt-3">
                                @if($certificate?->background)
                                <x-image-preview src="{{ asset($certificate->background) }}" />
                                @endif
                                <label for="certificate_image">Certificate Background</label>
                                <input name="background" type="file" class="form-control" id="certificate_background">
                                <x-error-validation field="background"></x-error-validation>
                            </div>

                            <div class="form-group mt-3">
                                @if($certificate?->signature)
                                <x-image-preview src="{{ asset($certificate->signature) }}" />
                                @endif
                                <label for="certificate_image">Certificate signature</label>
                                <input name="signature" type="file" class="form-control" id="certificate_signature">
                                <x-error-validation field="signature"></x-error-validation>
                            </div>

                            <div class="form-group mt-3">
                                <button type="submit" class="btn btn-primary">Save</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Certificate Builder</h3>
                    </div>
                    <div class="card-body">
                        <div class="certificate-body" style="height: 600px; width:810px;
                         background-image: url({{ asset($certificate?->background) }}); 
                         background-repeat: no-repeat;
                         text-align: center;
                         background-size: cover; position: relative; padding: 20px;">
                            <div class="title draggable"
                                style="position: absolute; font-size: 24px; font-weight: bold;">
                                {{ $certificate?->title }}
                            </div>
                            <div class="sub-title draggable" style="position: absolute;">
                                {{ $certificate?->sub_title }}
                            </div>
                            <div class="description draggable" style="position: absolute;">
                                {{ $certificate?->description }}
                            </div>
                            <div class="signature draggable" style="position: absolute; top: 420px; left: 610px;">
                                <img src="{{ asset($certificate?->signature) }}" alt="Signature"
                                    style="max-width: 200px;">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(function () {
            $(".draggable").draggable(
                {
                    containment: ".certificate-body"
                }
            );
        });
</script>
@endpush