@extends('layouts.app')
@section('content')
    <!-- HTML Content Add-->


    <div class="inner-banner">
        <img src="{{ $manifesto['0']->mainBannerImage ? asset('public/uploads/' . $manifesto['0']->mainBannerImage) : '' }}"
            alt="">
    </div>

    <div class="about-us">
        <div class="container">
            <div class="d-flex justify-content-between">
                <div class="ab-left">
                    <div class="heading">
                        {{$manifesto['0']->title}}
                    </div>
                    <div class="text scroll">
                        {!! $manifesto['0']->leftContent !!}
                    </div>

                </div>
                <div class="ab-right">
                    <img src="{{ $manifesto['0']->rightImage ? asset('public/uploads/' . $manifesto['0']->rightImage) : '' }}"
                        alt="">
                </div>
            </div>
        </div>
    </div>
    <div class="manifesto-candidates-sec">
        <div class="container">
            <div class="heading text-center">
                {!! $manifesto['0']->thirdSectionHeading !!}
            </div>
            <ul class="d-flex justify-content-between">
                @foreach($inovation as $data)
                    @if($data->important == 1)
                        <li><span>{{$data->title}}</span></li>
                    @else
                        <li>{{$data->title}}</li>

                    @endif
                @endforeach
            </ul>
        </div>
    </div>
    <div class="manifesto-candidates-sec schema">
        <div class="container">
            <div class="heading text-center">
                {{$manifesto['0']->fourthSectionHeading}}
            </div>
            <div class="image"><img
                    src="{{ $manifesto['0']->fourthsectionImage ? asset('public/uploads/' . $manifesto['0']->fourthsectionImage) : '' }}"
                    alt=""></div>
        </div>
    </div>
    <div class="manifesto-candidates-sec">
        <div class="container">
            <div class="heading text-center">
                Contact
                <span> Us</span>
            </div>
            <div class="contact-profile">
                <ul class="d-flex justify-content-between">
                    <li>
                        <div class="image"><img
                                src="{{ $manifesto['0']->contactImageOne ? asset('public/uploads/' . $manifesto['0']->contactImageOne) : '' }}"
                                alt=""></div>
                        <div class="detail">
                            <div class="title">{{$manifesto['0']->contactNameOne}}</div>
                            <p>{{$manifesto['0']->contactDesignationOne}}</p>
                            <p>{{$manifesto['0']->contactRelationOfficeOne}}</p>
                            <p>{{$manifesto['0']->contactInstitueOne}}</p>
                            <p>{!! $manifesto['0']->contactAddressOne !!}</p>
                            <p>E-Mail : <a
                                    href="{{$manifesto['0']->contactEmailOne}}">{{$manifesto['0']->contactEmailOne}}</a><br>
                                <!-- <a href="mailto:{{$manifesto['0']->contactEmailTwo}}">{{$manifesto['0']->contactEmailTwo}}</a>-->
                        </div>
                        <a href="{{$manifesto['0']->contactWikiPageLinkOne}}" class="a-button">Wiki Page</a>
                    </li>
                    <li>
                        <div class="image"><img
                                src="{{ $manifesto['0']->contactImageTwo ? asset('public/uploads/' . $manifesto['0']->contactImageTwo) : '' }}"
                                alt=""></div>
                        <div class="detail">
                            <div class="title">{{$manifesto['0']->contactNameTwo}}</div>
                            <p>{{$manifesto['0']->contactDesignationTwo}}</p>
                            <p>{{$manifesto['0']->contactRelationOfficeTwo}}</p>
                            <p>{{$manifesto['0']->contactInstitueTwo}}</p>
                            <p>{!! $manifesto['0']->contactAddressTwo !!}</p>
                            <p>E-Mail : <a
                                    href="{{$manifesto['0']->contactEmailOne}}">{{$manifesto['0']->contactEmailOne}}</a><br>
                                <!-- <a href="mailto:{{$manifesto['0']->contactEmailTwo}}">{{$manifesto['0']->contactEmailTwo}}</a>-->
                        </div>
                        <a href="{{$manifesto['0']->contactWikiPageLinkTwo}}" class="a-button">Wiki Page</a>
                    </li>
                    <!-- <li>
                            <div class="image"><img
                                    src="{{ $manifesto['0']->contactImageThree ? asset('public/uploads/' . $manifesto['0']->contactImageThree) : '' }}"
                                    alt=""></div>
                            <div class="detail">
                                <div class="title">{{$manifesto['0']->contactNameThree}}</div>
                                <p>{{$manifesto['0']->contactDesignationThree}}</p>
                                <p>{{$manifesto['0']->contactRelationOfficeThree}}</p>
                                <p>{{$manifesto['0']->contactInstitueThree}}</p>
                                <p>{!! $manifesto['0']->contactAddressThree !!}</p>
                                <p>E-Mail : <a
                                        href="{{$manifesto['0']->contactEmailOne}}">{{$manifesto['0']->contactEmailOne}}</a><br>

                            </div>
                            <a href="{{$manifesto['0']->contactWikiPageLinkThree}}" class="a-button">Wiki Page</a>
                        </li> -->
                </ul>
            </div>
        </div>
    </div>



@endsection