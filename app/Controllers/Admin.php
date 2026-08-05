<?php

namespace App\Controllers;

use App\Models\AdminModel;
use App\Models\CropModel;
use App\Models\FarmerModel;

class Admin extends BaseController
{
    public function login()
    {
        return view('login');
    }

    public function checkLogin()
    {
        $model = new AdminModel();

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $admin = $model->where('email', $email)->first();

        if ($admin && password_verify($password, $admin['password']))
        {
            session()->set([
                'admin_id'   => $admin['id'],
                'admin_name' => $admin['name'],
                'admin_login' => true
            ]);

            return redirect()->to('/admin/dashboard');
        }

        return redirect()->back()->with('error', 'Invalid Email or Password');
    }

   public function dashboard()
{
    if (!session()->get('admin_login'))
    {
        return redirect()->to('/admin/login');
    }

    $farmerModel = new \App\Models\FarmerModel();

    $data['totalFarmers'] = $farmerModel->countAll();

    return view('admin/dashboard', $data);
}

    public function farmers()
{
    if (!session()->get('admin_login')) {
        return redirect()->to('/admin/login');
    }

    $model = new \App\Models\FarmerModel();

    $data['farmers'] = $model->findAll();

    return view('admin/farmers', $data);
}

public function deleteFarmer($id)
{
    if (!session()->get('admin_login'))
    {
        return redirect()->to('/admin/login');
    }

    $model = new \App\Models\FarmerModel();

    $model->delete($id);

    return redirect()->to('/admin/farmers')
                     ->with('success', 'Farmer deleted successfully.');
}

public function editFarmer($id)
{
    if (!session()->get('admin_login'))
    {
        return redirect()->to('/admin/login');
    }

    $model = new \App\Models\FarmerModel();

    $data['farmer'] = $model->find($id);

    return view('admin/edit_farmer', $data);
}

public function updateFarmer($id)
{
    $model = new \App\Models\FarmerModel();

    $data = [
        'full_name' => $this->request->getPost('full_name'),
        'email'     => $this->request->getPost('email'),
        'mobile'    => $this->request->getPost('mobile'),
        'village'   => $this->request->getPost('village'),
        'district'  => $this->request->getPost('district'),
        'state'     => $this->request->getPost('state'),
    ];

    $model->update($id, $data);

    return redirect()->to('/admin/farmers')
                     ->with('success', 'Farmer updated successfully.');
}

public function addCrop()
{
    if (!session()->get('admin_login'))
    {
        return redirect()->to('/admin/login');
    }

    return view('admin/add_crop');
}

public function crops()
{
    $model = new CropModel();

    $data['crops'] = $model->findAll();

    return view('admin/crops', $data);
}

public function saveCrop()
{
    $model = new CropModel();

    $model->save([
        'crop_name'  => $this->request->getPost('crop_name'),
        'season'     => $this->request->getPost('season'),
        'soil_type'  => $this->request->getPost('soil_type'),
        'fertilizer' => $this->request->getPost('fertilizer'),
        'description'=> $this->request->getPost('description')
    ]);

    return redirect()->to('/admin/crops')
                     ->with('success','Crop Added Successfully');
}

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/admin/login');
    }
}