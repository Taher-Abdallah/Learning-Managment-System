@extends('admin.layouts.master')

@section('content')
<div class="page-body">
    <div class="container-xl">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Hero Section</h3>
            </div>

            <form action="{{ route('admin.hero.store') }}" method="post" class="card" enctype="multipart/form-data">
                @csrf
                <div class="card-body">
                    <div class="row row-cards">

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Label</label>
                                <input type="text" name="label" class="form-control" placeholder="Label" 
                                    value="{{ $hero?->label }}">
                                <x-error-validation field="label"></x-error-validation>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Title</label>
                                <input type="text" name="title" class="form-control" placeholder="Title"
                                    value="{{ $hero?->title }}">
                                <x-error-validation field="title"></x-error-validation>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label">Subtitle</label>
                                <input type="text" name="subtitle" class="form-control" placeholder="Subtitle"
                                    value="{{ $hero?->subtitle }}">
                                <x-error-validation field="subtitle"></x-error-validation>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Button Text</label>
                                <input type="text" name="button_text" class="form-control" placeholder="Button Text"
                                    value="{{ $hero?->button_text }}">
                                <x-error-validation field="button_text"></x-error-validation>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Button URL</label>
                                <input type="text" name="button_url" class="form-control" placeholder="Button URL"
                                    value="{{ $hero?->button_url }}">
                                <x-error-validation field="button_url"></x-error-validation>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Video Button Text</label>
                                <input type="text" name="video_button_text" class="form-control"
                                    placeholder="Video Button Text" value="{{ $hero?->video_button_text }}">
                                <x-error-validation field="video_button_text"></x-error-validation>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Video Button URL</label>
                                <input type="text" name="video_button_url" class="form-control"
                                    placeholder="Video Button URL" value="{{ $hero?->video_button_url }}">
                                <x-error-validation field="video_button_url"></x-error-validation>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Banner Item Title</label>
                                <input type="text" name="banner_item_title" class="form-control"
                                    placeholder="Banner Item Title" value="{{ $hero?->banner_item_title }}">
                                <x-error-validation field="banner_item_title"></x-error-validation>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Banner Item Subtitle</label>
                                <input type="text" name="banner_item_subtitle" class="form-control"
                                    placeholder="Banner Item Subtitle" value="{{ $hero?->banner_item_subtitle }}">
                                <x-error-validation field="banner_item_subtitle"></x-error-validation>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label">Round Text</label>
                                <input type="text" name="round_text" class="form-control" placeholder="Round Text"
                                    value="{{ $hero?->round_text }}">
                                <x-error-validation field="round_text"></x-error-validation>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label">Image</label>
                                @if($hero?->image)
                                <x-image-preview src="{{ asset($hero->image) }}" />
                                @endif
                                <input type="file" name="image" class="form-control">
                                <x-error-validation field="image"></x-error-validation>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="card-footer text-end">
                    <button type="submit" class="btn btn-primary">Update Hero</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection