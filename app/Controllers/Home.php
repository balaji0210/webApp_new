<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\AdminModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Home extends BaseController
{
    public function index()
    {
        return view('login');
    }

    

    /* ================= SIGNUP ================= */
    public function signup()
    {
        helper('form');
        $data = [];

        if ($this->request->is('post')) {

            $rules = [
                'firstname'        => 'required|min_length[3]|max_length[10]',
                'lastname'         => 'required|min_length[3]|max_length[10]',
                'email'            => 'required|valid_email|is_unique[admin.email]',
                'phone'            => 'required|min_length[10]|max_length[100]',
                'password'         => 'required|min_length[8]',
                'password_confirm' => 'required|matches[password]',
            ];

            if (! $this->validate($rules)) {
                $data['validation'] = $this->validator;
            } else {

                $model = new AdminModel();

                $insertData = [
                    'firstname' => $this->request->getPost('firstname'),
                    'lastname'  => $this->request->getPost('lastname'),
                    'email'     => $this->request->getPost('email'),
                    'phone'     => $this->request->getPost('phone'),
                    'password'  => $this->request->getPost('password'),
                    'user_type' => 'user',
                ];

                $model->insert($insertData);

                session()->set([
                    'isLoggedIn' => true,
                    'user_id'   => $model->getInsertID(),
                    'firstname' => $insertData['firstname'],
                ]);

                session()->setFlashdata('success', 'Signup successful!');
                return redirect()->to('/dashboard');
            }
        }

        return view('signup', $data);
    }

    /* ================= LOGIN ================= */
    public function login()
    {
        if ($this->request->is('post')) {

            $email    = $this->request->getPost('email');
            $password = $this->request->getPost('password');

            $model = new AdminModel();
            $user  = $model->where('email', $email)->first();

            if (! $user || ! password_verify($password, $user['password'])) {
                session()->setFlashdata('error', 'Invalid email or password');
                return redirect()->to('/');
            }

            session()->set([
                'isLoggedIn' => true,
                'user_id'   => $user['id'],
                'firstname' => $user['firstname'],
                'email'     => $user['email'],
                'user_type' => $user['user_type'],
            ]);

            return redirect()->to('/dashboard');
        }

        return redirect()->to('/');
    }

    /* ================= DASHBOARD ================= */
    public function dashboard()
    {
        $model = new AdminModel();
        $data['users'] = $model->findAll();

        return view('dashboard', $data);
    }

    /* ================= EDIT ================= */
    public function edit($id)
    {
        $model = new AdminModel();
        $data['user'] = $model->find($id);

        return view('edit_user', $data);
    }

    /* ================= UPDATE ================= */
    public function update($id)
    {
        $model = new AdminModel();

        $data = [
            'firstname' => $this->request->getPost('firstname'),
            'lastname'  => $this->request->getPost('lastname'),
            'email'     => $this->request->getPost('email'),
            'phone'     => $this->request->getPost('phone'),
        ];

        $model->update($id, $data);
        session()->setFlashdata('success', 'User updated successfully!');

        return redirect()->to('/dashboard');
    }
    
    /* ================= DELETE ================= */
    public function delete($id)
    {
        $model = new AdminModel();
        $model->delete($id);

        return redirect()->to('/dashboard');
    }
    

    /* ================= EXPORT USER DATA ================= */
   public function exportuserdata()
{
    $admin_model = new AdminModel();
    $fileName = 'employees.xlsx';

    $spreadsheet = new Spreadsheet();

    $employees = $admin_model->findAll();

    $sheet = $spreadsheet->getActiveSheet();

    // Header row
    $sheet->setCellValue('A1', 'Id');
    $sheet->setCellValue('B1', 'First Name');
    $sheet->setCellValue('C1', 'Last Name');
    $sheet->setCellValue('D1', 'Email');

    $rows = 2;
    foreach ($employees as $val) {
        $sheet->setCellValue('A' . $rows, $val['id']);
        $sheet->setCellValue('B' . $rows, $val['firstname']);
        $sheet->setCellValue('C' . $rows, $val['lastname']);
        $sheet->setCellValue('D' . $rows, $val['email']);
        $rows++;
    }

    $writer = new Xlsx($spreadsheet);
    $writer->save($fileName);

    header("Content-Type: application/vnd.ms-excel");
    header(
        "Content-Disposition: attachment; filename=" . basename($fileName)
    );
    header("Expires: 0");
    header("Cache-Control: must-revalidate");
    header("Pragma: public");
    header("Content-Length: " . filesize($fileName));

    flush();
    readfile($fileName);
    exit;
}


    /* ================= LOGOUT ================= */
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/');
    }
}
