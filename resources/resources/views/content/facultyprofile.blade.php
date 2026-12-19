@extends('layouts.app')
@section('content')
    <!-- HTML Content Add-->

    <div class="placement-sec">
        <div class="container">
            <div class="faculty-member">
                <div class="d-flex flex-wrap">
                    <div class="member-left">
                        <img src="{{ $data->image ? asset('public/uploads/' . $data->image) : '' }}" alt="">
                    </div>
                    <div class="member-right">
                        <div class="heading">{{$data->heading}}</div>
                        <p>Qualification : {{$data->qualification}}</p>
                        <p>Designation : {{$data->designation}}</p>
                        <p>{{$data->hIndex}}</p>
                    </div>

                </div>
            </div>

            {!! $data->content !!}

        </div>
    </div>

@endsection