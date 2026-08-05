<?php

namespace App\Controllers;

class Crop extends BaseController
{
    public function recommendation()
    {
        return view('crop/recommendation');
    }

    public function predict()
    {
        $soil = $this->request->getPost('soil');
        $season = $this->request->getPost('season');

        $crop = "No Recommendation";

        if ($soil == "Black Soil" && $season == "Kharif") {
            $crop = "Cotton 🌱";
        }
        elseif ($soil == "Black Soil" && $season == "Rabi") {
            $crop = "Wheat 🌾";
        }
        elseif ($soil == "Red Soil" && $season == "Kharif") {
            $crop = "Groundnut 🥜";
        }
        elseif ($soil == "Clay Soil") {
            $crop = "Rice 🌾";
        }
        elseif ($soil == "Sandy Soil") {
            $crop = "Watermelon 🍉";
        }

        return view('crop/recommendation', [
            'crop' => $crop
        ]);
    }
}