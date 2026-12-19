<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Latestnews;
use App\Models\Homepage;
use App\Models\Course;
use App\Models\Upcomingevent;
use App\Models\Testimonial;
use App\Models\Homepagebanner;
use App\Models\Homepagefloatingsection;
use App\Models\Homepagegettingstartedlist;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        //$this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $homepageData = Homepage::find(1);
        $homepageBanners = Homepagebanner::where('status', 1)->get();
        $homepageBelowBanners = Homepagefloatingsection::where('status', 1)->get();
        $homepageGetStarted = Homepagegettingstartedlist::where('status', 1)->get();
        $homepageCourses = Course::where('showOnHomePage', 1)->get();
        $homepageUpcomingEvents = Upcomingevent::where('showOnHomePage', 1)->get();
        $homepageLatestNews = Latestnews::where('showOnHomePage', 1)->get();
        $homepageTestimonials = Testimonial::where('showOnHomePage', 1)->get();
        //echo '<pre>';print_r($homepageBanners);die;
        return view('welcome', compact([
            'homepageData',
            'homepageBanners',
            'homepageBelowBanners',
            'homepageGetStarted',
            'homepageCourses',
            'homepageUpcomingEvents',
            'homepageLatestNews',
            'homepageTestimonials'
        ]));
    }
}
