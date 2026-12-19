@extends('layouts.app1')

@section('content')
    <div class="inner-banner">
        <img src="{{ $aboutData->image ? asset('public/uploads/' . $aboutData->image) : '' }}" alt="">
        <h1>{{ $aboutData->heading ? $aboutData->heading : '' }}</h1>
    </div>

    <div class="about-us">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between">
                <div class="ab-left">
                    <div class="heading">
                        {!! $aboutData->ovsec_heading ? $aboutData->ovsec_heading : '' !!}
                    </div>
                    <div class="text">
                        {!! $aboutData->ovsec_content ? $aboutData->ovsec_content : '' !!}
                    </div>
                    <a href="https://mits.ac.in/enquiryform" class="a-button">enquiry Now</a>
                </div>
                <div class="ab-right">
                    <img src="{{ $aboutData->ovsec_image ? asset('public/uploads/' . $aboutData->ovsec_image) : '' }}"
                        alt="">
                </div>
            </div>
            <ul class="d-flex flex-wrap justify-content-between abam" style="display: none !important;">
                <li class="text-center">
                    <i class="fa-solid fa-person-chalkboard"></i>
                    <h2>{!! $aboutData->usp_heading_1 ? $aboutData->usp_heading_1 : '' !!}</h2>
                    <div class="text">{!! $aboutData->usp_content_1 ? $aboutData->usp_content_1 : '' !!}</div>
                </li>
                <li class="text-center">
                    <i class="fa-solid fa-user-tie"></i>
                    <h2>{!! $aboutData->usp_heading_2 ? $aboutData->usp_heading_2 : '' !!}</h2>
                    <div class="text">{!! $aboutData->usp_content_2 ? $aboutData->usp_content_2 : '' !!}</div>
                </li>
                <li class="text-center">
                    <i class="fa-solid fa-book-atlas"></i>
                    <h2>{!! $aboutData->usp_heading_3 ? $aboutData->usp_heading_3 : '' !!}</h2>
                    <div class="text">{!! $aboutData->usp_content_3 ? $aboutData->usp_content_3 : '' !!}</div>
                </li>
            </ul>
        </div>
    </div>

    <div class="ab-block"
        style="display: none;background-image: url('{{ $aboutData->stat_image ? asset('public/uploads/' . $aboutData->stat_image) : '' }}">
        <div class="container">
            <ul class="flex">
                <li>
                    <h4>{!! $aboutData->stat_1 ? $aboutData->stat_1 : '' !!}</h4>
                    <span>{!! $aboutData->stat_for_1 ? $aboutData->stat_for_1 : '' !!}</span>
                </li>
                <li>
                    <h4>{!! $aboutData->stat_2 ? $aboutData->stat_2 : '' !!}</h4>
                    <span>{!! $aboutData->stat_for_2 ? $aboutData->stat_for_2 : '' !!}</span>
                </li>
                <li>
                    <h4>{!! $aboutData->stat_3 ? $aboutData->stat_3 : '' !!}</h4>
                    <span>{!! $aboutData->stat_for_3 ? $aboutData->stat_for_3 : '' !!}</span>
                </li>
                <li>
                    <h4>{!! $aboutData->stat_4 ? $aboutData->stat_4 : '' !!}</h4>
                    <span>{!! $aboutData->stat_for_4 ? $aboutData->stat_for_4 : '' !!}</span>
                </li>
            </ul>
        </div>
    </div>

    @if(count($aboutSliderData))
        <?php    $imageSlider = json_decode($aboutData->imageSlider); ?>
        <div class="visiting-mits">
            <div class="container">
                <div class="heading text-center mb-4">
                    {!! $aboutData->imgslide_heading ? $aboutData->imgslide_heading : '' !!}
                </div>
                <div class="visting-slider">
                    @foreach($aboutSliderData as $slide)
                        <div class="vis">
                            <img src="{{ asset('public/uploads/' . $slide->image) }}" alt="">
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
@endsection