<?php

namespace App\Controllers;

use App\Models\FarmerModel;
use App\Models\RecommendationModel;

class Farmer extends BaseController
{
    public function register()
    {
        return view('farmer/register');
    }

    public function login()
    {
        return view('farmer/login');
    }

    public function save()
{
    $model = new FarmerModel();

    $email = $this->request->getPost('email');

    // Check if email already exists
    if ($model->where('email', $email)->first()) {
        return redirect()->back()->with('error', 'Email already registered.');
    }

    $data = [
        'full_name' => $this->request->getPost('full_name'),
        'email'     => $email,
        'mobile'    => $this->request->getPost('mobile'),
        'password'  => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
        'village'   => $this->request->getPost('village'),
        'district'  => $this->request->getPost('district'),
        'state'     => $this->request->getPost('state')
    ];

    $model->insert($data);

    return redirect()->to('/login')->with('success', 'Registration Successful!');
}
public function checkLogin()
{
    $model = new \App\Models\FarmerModel();

    $email = $this->request->getPost('email');
    $password = $this->request->getPost('password');

    $farmer = $model->where('email', $email)->first();

    if ($farmer && password_verify($password, $farmer['password']))
    {
        session()->set([
            'farmer_id' => $farmer['id'],
            'farmer_name' => $farmer['full_name'],
            'logged_in' => true
        ]);

        return redirect()->to('/dashboard');
    }

    return redirect()->back()->with('error','Invalid Email or Password');


}

public function recommendation()
{
    return view('farmer/recommendation');
}

public function recommendResult()
{
    $model = new RecommendationModel();

    $soil = $this->request->getPost('soil_type');
    $season = $this->request->getPost('season');

    $data['result'] = $model
        ->where('soil_type', $soil)
        ->where('season', $season)
        ->first();

    return view('farmer/recommendation_result', $data);
}

}