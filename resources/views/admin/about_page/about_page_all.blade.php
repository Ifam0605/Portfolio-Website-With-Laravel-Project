@extends('admin.admin_master')
@section('admin')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<div class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">About Page</h4>

                        <form method="post" action="{{ route('update.about') }}" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="id" value="{{ $aboutpage->id }}">

                            <div class="row mb-3">
                                <label for="titel" class="col-sm-2 col-form-label">Title</label>
                                <div class="col-sm-10">
                                    <input name="titel" class="form-control" type="text" value="{{ $aboutpage->titel }}" id="titel">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="short_titel" class="col-sm-2 col-form-label">Short Title</label>
                                <div class="col-sm-10">
                                    <input name="short_titel" class="form-control" type="text" value="{{ $aboutpage->short_titel }}" id="short_titel">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="short_description" class="col-sm-2 col-form-label">Short Description</label>
                                <div class="col-sm-10">
                                    <textarea required name="short_description" class="form-control" rows="5" id="short_description">{{ $aboutpage->short_description }}</textarea>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="long_description" class="col-sm-2 col-form-label">Long Description</label>
                                <div class="col-sm-10">
                                    <textarea id="elm1" name="long_description" class="form-control">{{ $aboutpage->long_description }}</textarea>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="about_image" class="col-sm-2 col-form-label">About Image</label>
                                <div class="col-sm-10">
                                    <input name="about_image" class="form-control" type="file" id="about_image">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label"></label>
                                <div class="col-sm-10">
                                    <img id="showImage" class="rounded avatar-lg" 
                                         src="{{ (!empty($aboutpage->about_image)) ? asset($aboutpage->about_image) : asset('upload/no_image.jpg') }}" 
                                         alt="About Image">
                                </div>
                            </div>

                            <input type="submit" class="btn btn-info waves-effect waves-light" value="Update About Page">
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    $(document).ready(function() {
        $('#about_image').change(function(e) {
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#showImage').attr('src', e.target.result);
            }
            reader.readAsDataURL(e.target.files[0]);
        });
    });
</script>

@endsection