@extends('layouts.layout')
@section('content')
    <div class="" style="width: 100%; max-width: 100%; padding: 0px; margin: 0px;">
        <div class="row">
            <div class="col-lg-12 col-md-12">
                @include('admin.categories.section')
                @include('admin.categories.modal_add')
                @include('admin.categories.modal_edit')
                @include('admin.categories.modal_import')
            </div>
        </div>
    </div>


@endsection