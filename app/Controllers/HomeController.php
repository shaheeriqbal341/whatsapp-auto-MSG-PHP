<?php

namespace App\Controllers;

use App\Models\EmployeeModel;
use App\Models\TransactionModel;
use CodeIgniter\Controller;

class HomeController extends Controller
{
    protected $employeeModel;
    protected $transactionModel;

    public function __construct()
    {
        $this->employeeModel = new EmployeeModel();
        $this->transactionModel = new TransactionModel();
    }

    public function redirectToEmployees()
    {
        return redirect()->to('/employees');
    }

    public function employees()
    {
        $employees = $this->employeeModel->getAllEmployees();
        $data = ['employees' => $employees];
        return view('dashboard/employees', $data);
    }

    public function transactions()
    {
        $options = [];
        if ($this->request->getVar('search')) {
            $options['search'] = $this->request->getVar('search');
        }
        if ($this->request->getVar('from')) {
            $options['from'] = $this->request->getVar('from');
        }
        if ($this->request->getVar('to')) {
            $options['to'] = $this->request->getVar('to');
        }

        $transactions = $this->transactionModel->getTransactions($options);
        $employees = $this->employeeModel->getAllEmployees();

        $data = [
            'transactions' => $transactions,
            'employees' => $employees,
            'search' => $this->request->getVar('search') ?? '',
            'from' => $this->request->getVar('from') ?? '',
            'to' => $this->request->getVar('to') ?? '',
        ];

        return view('dashboard/transactions', $data);
    }

    public function payout()
    {
        $employees = $this->employeeModel->getAllEmployees();
        $data = ['employees' => $employees, 'selectedEmployeeId' => ''];
        return view('dashboard/payout', $data);
    }

    public function qr()
    {
        // Try to get QR code from Node.js server
        $qrData = null;
        try {
            $ch = curl_init('http://localhost:5000/api/qr-code');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($httpCode === 200) {
                $result = json_decode($response, true);
                if (!empty($result['qrCode'])) {
                    $qrData = $result['qrCode'];
                    // Node.js returns full data URI, ensure it has data: prefix
                    if (strpos($qrData, 'data:') !== 0) {
                        $qrData = 'data:image/png;base64,' . $qrData;
                    }
                }
            }
        } catch (\Exception $e) {
            // Ignore - QR will show loading state
        }

        return view('dashboard/qr', ['qrData' => $qrData]);
    }

    public function settings()
    {
        return view('dashboard/settings');
    }

    public function logout()
    {
        return view('dashboard/logout');
    }

    public function report()
    {
        $options = [];
        if ($this->request->getVar('search')) {
            $options['search'] = $this->request->getVar('search');
        }
        if ($this->request->getVar('from')) {
            $options['from'] = $this->request->getVar('from');
        }
        if ($this->request->getVar('to')) {
            $options['to'] = $this->request->getVar('to');
        }
        if ($this->request->getVar('employee_id')) {
            $options['employee_id'] = $this->request->getVar('employee_id');
        }

        $transactions = $this->transactionModel->getTransactions($options);
        $employees = $this->employeeModel->getAllEmployees();

        $data = [
            'transactions' => $transactions,
            'employees' => $employees,
            'search' => $this->request->getVar('search') ?? '',
            'from' => $this->request->getVar('from') ?? '',
            'to' => $this->request->getVar('to') ?? '',
            'employee_id' => $this->request->getVar('employee_id') ?? '',
        ];

        return view('dashboard/report', $data);
    }
}