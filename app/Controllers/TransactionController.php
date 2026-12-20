<?php

namespace App\Controllers;

use App\Models\TransactionModel;
use CodeIgniter\Controller;

class TransactionController extends Controller
{
    protected $transactionModel;

    // Node.js WhatsApp server base URL (runs separately)
    protected $nodeServer = 'http://localhost:5000';

    public function __construct()
    {
        $this->transactionModel = new TransactionModel();
    }

    public function index()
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

        return $this->response->setJSON($transactions);
    }

    public function sendPayout()
    {
        $data = $this->request->getJSON(true);

        if (!$data || !isset($data['employeeId'], $data['amount'])) {
            return $this->response->setJSON([
                'error' => 'Employee ID and amount are required'
            ])->setStatusCode(400);
        }

        $employeeId = $data['employeeId'];
        $amount = $data['amount'];

        // Get employee details
        $employeeModel = model('App\Models\EmployeeModel');
        $employee = $employeeModel->findEmployee($employeeId);

        if (!$employee) {
            return $this->response->setJSON([
                'error' => 'Employee not found'
            ])->setStatusCode(404);
        }

        // Validate WhatsApp number
        if (empty($employee['whatsapp_number'])) {
            return $this->response->setJSON([
                'error' => 'Employee WhatsApp number is required'
            ])->setStatusCode(400);
        }

        // Build message using template from Node.js server
        $currentDate = date('d/m/Y');
        $message = $this->buildMessageWithTemplate($employee['name'], $amount, $currentDate);

        // Send via Node.js WhatsApp server
        try {
            $ch = curl_init($this->nodeServer . '/api/send-payout');
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
                'employeeId' => $employeeId,
                'amount' => $amount
            ]));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

            if ($response === false) {
                $curlError = curl_error($ch);
                curl_close($ch);
                return $this->response->setJSON([
                    'error' => 'Node.js WhatsApp server unreachable: ' . $curlError
                ])->setStatusCode(503);
            }

            curl_close($ch);

            if ($httpCode !== 200) {
                $body = $response !== false ? $response : '';
                return $this->response->setJSON([
                    'error' => 'Node.js server returned HTTP ' . $httpCode . ': ' . $body
                ])->setStatusCode(502);
            }
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'error' => 'Node.js WhatsApp server unreachable: ' . $e->getMessage()
            ])->setStatusCode(503);
        }

        // Save transaction record (Including employee details directly for single-table architecture)
        $this->transactionModel->addTransaction([
            'name' => $employee['name'],
            'role' => $employee['role'],
            'whatsapp_number' => $employee['whatsapp_number'],
            'amount' => $amount,
            'message' => $message,
        ]);

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Payout sent successfully'
        ]);
    }

    public function status()
    {
        try {
            $ch = curl_init($this->nodeServer . '/api/whatsapp-status');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($httpCode !== 200) {
                return $this->response->setJSON(['connected' => false]);
            }

            return $this->response->setJSON(json_decode($response, true));
        } catch (\Exception $e) {
            return $this->response->setJSON(['connected' => false]);
        }
    }

    public function qrCode()
    {
        try {
            $ch = curl_init($this->nodeServer . '/api/qr-code');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            return $this->response->setJSON(json_decode($response, true))->setStatusCode($httpCode);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'error' => 'Node.js WhatsApp server unreachable'
            ])->setStatusCode(503);
        }
    }

    public function logout()
    {
        try {
            $ch = curl_init($this->nodeServer . '/api/logout');
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            return $this->response->setJSON(json_decode($response, true))->setStatusCode($httpCode);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'error' => 'Node.js WhatsApp server unreachable'
            ])->setStatusCode(503);
        }
    }

    public function messageTemplate()
    {
        $method = $this->request->getMethod();

        if ($method === 'GET') {
            return $this->getTemplate();
        }

        if ($method === 'PUT') {
            return $this->updateTemplate();
        }

        return $this->response->setJSON(['error' => 'Method not allowed'])->setStatusCode(405);
    }

    protected function getTemplate()
    {
        try {
            $ch = curl_init($this->nodeServer . '/api/message-template');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            return $this->response->setJSON(json_decode($response, true))->setStatusCode($httpCode);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'error' => 'Node.js WhatsApp server unreachable'
            ])->setStatusCode(503);
        }
    }

    protected function updateTemplate()
    {
        $data = $this->request->getJSON(true);

        if (!$data || !isset($data['template'])) {
            return $this->response->setJSON([
                'error' => 'Template is required'
            ])->setStatusCode(400);
        }

        try {
            $ch = curl_init($this->nodeServer . '/api/message-template');
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['template' => $data['template']]));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            return $this->response->setJSON(json_decode($response, true))->setStatusCode($httpCode);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'error' => 'Node.js WhatsApp server unreachable'
            ])->setStatusCode(503);
        }
    }

    protected function buildMessage($name, $amount, $date)
    {
        return "*Allied Tajar Payout Alert*\n\n"
            . "Assalam-o-Alaikum $name,\n\n"
            . "Aap ko Rs. $amount ka payout receive hua hai.\n\n"
            . "Date: $date\n\n"
            . "Shukriya,\nAllied Tajar Team";
    }

    protected function buildMessageWithTemplate($name, $amount, $date)
    {
        try {
            $ch = curl_init($this->nodeServer . '/api/message-template');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($httpCode === 200) {
                $data = json_decode($response, true);
                $template = $data['template'] ?? '';
                if (!empty($template)) {
                    // Replace placeholders (Node.js uses {{employee_name}}, {{amount}}, {{date}})
                    $message = str_replace(['{{employee_name}}', '{{amount}}', '{{date}}'], [$name, $amount, $date], $template);
                    return $message;
                }
            }
        } catch (\Exception $e) {
            // Fall back to default template if server is unreachable
        }

        // Fallback to default template
        return $this->buildMessage($name, $amount, $date);
    }

    public function reportSummary()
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

        // Calculate summary statistics
        $totalTransactions = count($transactions);
        $totalAmount = 0;
        $thisMonthTransactions = 0;
        $thisMonthAmount = 0;
        $uniqueEmployees = [];
        $currentMonth = date('Y-m');

        foreach ($transactions as $txn) {
            $amount = $txn['amount'] ?? 0;
            $totalAmount += $amount;

            $sentAt = $txn['created_at'] ?? '';
            if (strpos($sentAt, $currentMonth) === 0) {
                $thisMonthTransactions++;
                $thisMonthAmount += $amount;
            }

            if (!empty($txn['whatsapp_number'])) {
                $uniqueEmployees[$txn['whatsapp_number']] = true;
            }
        }

        $avgTransaction = $totalTransactions > 0 ? $totalAmount / $totalTransactions : 0;

        return $this->response->setJSON([
            'success' => true,
            'data' => [
                'total_transactions' => $totalTransactions,
                'total_amount' => $totalAmount,
                'this_month_transactions' => $thisMonthTransactions,
                'this_month_amount' => $thisMonthAmount,
                'unique_employees' => count($uniqueEmployees),
                'avg_transaction' => round($avgTransaction, 2),
                'transactions' => $transactions,
            ]
        ]);
    }

    public function reportExport()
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

        $format = $this->request->getVar('format') ?? 'csv';

        $transactions = $this->transactionModel->getTransactions($options);

        if ($format === 'csv') {
            return $this->exportCsv($transactions);
        } else {
            return $this->exportPdf($transactions);
        }
    }

    protected function exportCsv($transactions)
    {
        $filename = 'payout-report-' . date('Y-m-d') . '.csv';

        $output = fopen('php://temp', 'w');
        // UTF-8 BOM for Excel compatibility
        fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

        // CSV headers
        fputcsv($output, ['Date', 'Employee', 'WhatsApp Number', 'Amount (Rs.)', 'Message']);

        foreach ($transactions as $txn) {
            fputcsv($output, [
                $txn['created_at'] ?? '-',
                $txn['name'] ?? '-',
                $txn['whatsapp_number'] ?? '-',
                $txn['amount'] ?? 0,
                $txn['message'] ?? '-',
            ]);
        }

        rewind($output);
        $csvData = stream_get_contents($output);
        fclose($output);

        $this->response->setStatusCode(200);
        $this->response->setHeader('Content-Type', 'text/csv; charset=utf-8');
        $this->response->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"');
        return $this->response->setBody($csvData);
    }

    protected function exportPdf($transactions)
    {
        // For PDF, we'll generate a simple HTML and let the browser print to PDF
        // This is a simpler approach without requiring external libraries
        $html = $this->generatePdfHtml($transactions);

        $filename = 'payout-report-' . date('Y-m-d') . '.html';

        $this->response->setStatusCode(200);
        $this->response->setHeader('Content-Type', 'text/html; charset=utf-8');
        $this->response->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"');
        return $this->response->setBody($html);
    }

    protected function generatePdfHtml($transactions)
    {
        $totalAmount = 0;
        foreach ($transactions as $txn) {
            $totalAmount += $txn['amount'] ?? 0;
        }

        $rows = '';
        foreach ($transactions as $txn) {
            $rows .= '<tr>';
            $rows .= '<td>' . esc($txn['created_at'] ?? '-') . '</td>';
            $rows .= '<td>' . esc($txn['name'] ?? '-') . '</td>';
            $rows .= '<td>' . esc($txn['whatsapp_number'] ?? '-') . '</td>';
            $rows .= '<td style="text-align: right;">Rs. ' . number_format($txn['amount'] ?? 0, 0) . '</td>';
            $rows .= '<td>' . esc($txn['message'] ?? '-') . '</td>';
            $rows .= '</tr>';
        }

        $generatedOn = date('d/m/Y H:i');
        $totalTxns = count($transactions);
        $totalAmt = number_format($totalAmount, 0);

        return <<<HTML
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Payout Report</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h1 { color: #333; }
        .summary { background: #f5f5f5; padding: 15px; margin-bottom: 20px; border-radius: 5px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #333; color: white; }
        tr:nth-child(even) { background: #f9f9f9; }
        .total-row { font-weight: bold; background: #e8f5e9; }
        @media print {
            body { margin: 0; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom: 20px; padding: 10px; background: #e3f2fd; border-radius: 5px;">
        <strong>Tip:</strong> Use browser's Print (Ctrl+P) and select "Save as PDF" to save this report as PDF.
    </div>
    <h1>Allied Tajar - Payout Report</h1>
    <p>Generated on: {$generatedOn}</p>

    <div class="summary">
        <strong>Summary:</strong> Total Transactions: {$totalTxns} | Total Amount: Rs. {$totalAmt}
    </div>

    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Employee</th>
                <th>WhatsApp Number</th>
                <th>Amount (Rs.)</th>
                <th>Message</th>
            </tr>
        </thead>
        <tbody>
            {$rows}
            <tr class="total-row">
                <td colspan="3" style="text-align: right;">TOTAL</td>
                <td>Rs. {$totalAmt}</td>
                <td></td>
            </tr>
        </tbody>
    </table>
</body>
</html>
HTML;
    }
}
