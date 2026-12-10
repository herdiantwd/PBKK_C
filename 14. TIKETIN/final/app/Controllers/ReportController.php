<?php
namespace App\Controllers;
use App\Services\ReportService;
use Dompdf\Dompdf;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ReportController extends AppController
{
    public function index()
    {
        $type = (string) ($this->request->getGet('type') ?: 'sales');
        $from = (string) $this->request->getGet('from'); $to = (string) $this->request->getGet('to');
        $eventId = (int) $this->request->getGet('event_id');
        try { $rows = (new ReportService())->generate($this->actor(), $type, $from, $to, $eventId); }
        catch (\DomainException $error) { return redirect()->to('/manage/reports')->with('error', $error->getMessage()); }
        $title = ReportService::TYPES[$type];
        $format = $this->request->getGet('format');
        if ($format === 'pdf') {
            $pdf = new Dompdf(['isRemoteEnabled' => false]); $pdf->loadHtml(view('exports/report', ['title' => $title, 'rows' => $rows, 'from' => $from, 'to' => $to])); $pdf->setPaper('A4', 'landscape'); $pdf->render();
            return $this->response->download('tiketin-' . $type . '.pdf', $pdf->output());
        }
        if ($format === 'xlsx') {
            $sheet = new Spreadsheet(); $tab = $sheet->getActiveSheet();
            $table = $rows ? [array_keys($rows[0]), ...array_map('array_values', $rows)] : [['Tidak ada data']];
            foreach ($table as $r => $row) foreach ($row as $c => $value) $tab->setCellValueExplicit([$c + 1, $r + 1], (string) $value, DataType::TYPE_STRING);
            $tab->getStyle('A1:Z1')->getFont()->setBold(true);
            $stream = fopen('php://temp', 'w+b'); (new Xlsx($sheet))->save($stream); rewind($stream); $data = stream_get_contents($stream); fclose($stream); $sheet->disconnectWorksheets();
            return $this->response->download('tiketin-' . $type . '.xlsx', $data);
        }
        $events = db_connect()->table('events'); if ($this->actor()['role_name'] === 'organizer') $events->where('organizer_id', $this->actor()['id']);
        return $this->page('manage/reports', compact('title', 'rows', 'type', 'from', 'to', 'eventId') + ['types' => ReportService::TYPES, 'events' => $events->get()->getResultArray()]);
    }
}
