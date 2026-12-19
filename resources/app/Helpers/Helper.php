<?php // Code within app\Helpers\Helper.php

namespace App\Helpers;

use App\Models\Placementstattable;
use App\Models\Gallery;

class Helper
{
    public static function placementCompanyTotal($id)
    {
        $placedata = Placementstattable::find($id);

        return $placedata->eceCount + $placedata->cseCount +  $placedata->eeeCount + $placedata->mechCount + $placedata->btCount + $placedata->mcaCount + $placedata->mbaCount +
        $placedata->civil + $placedata->diploma +  $placedata->it + $placedata->csit + $placedata->mtech; 
    }

    public static function gallerydata($id)
    {
        $gallerydata = Gallery::where('galleryTab',$id)->get();
       
        return $gallerydata;
    }
    
}