<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Quiz;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\DataType;

class ControlController extends Controller
{
    public function login()
    {
        return view('auth.control-login');
    }

    public function authenticate(Request $request)
    {
        $d = $request->validate([
            'access_code' => 'required|string'
        ]);

        $activity = Activity::where('access_code', $d['access_code'])
            ->where('is_active', true)
            ->first();

        if (!$activity) {
            return back()->withErrors([
                'access_code' => 'Kode akses kegiatan salah atau nonaktif.'
            ]);
        }

        $request->session()->regenerate();

        session([
            'control_id' => $activity->id,
            'control_activity_id' => $activity->id,
            'control_name' => 'Control ' . $activity->name
        ]);

        return redirect()->route('control.dashboard');
    }

    public function logout(Request $request)
    {
        session()->forget([
            'control_id',
            'control_activity_id',
            'control_name'
        ]);

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('control.login');
    }

    public function dashboard()
    {
        return view('control.dashboard', [
            'activity' => Activity::with('quizzes')
                ->findOrFail(session('control_activity_id'))
        ]);
    }

    // HALAMAN REKAP NILAI
    public function results()
    {
        $quizzes = Quiz::where(
            'activity_id',
            session('control_activity_id')
        )->with('attempts')->get();

        return view('control.results', [
            'quizzes' => $quizzes
        ]);
    }

    // EXPORT REKAP NILAI KE EXCEL TANPA NIP
    public function exportResults()
    {
        $activityId = session('control_activity_id');

        $quizzes = Quiz::where('activity_id', $activityId)
            ->with([
                'activity',
                'attempts' => function ($query) {
                    $query->orderBy('submitted_at')
                        ->orderBy('id');
                }
            ])
            ->orderBy('name')
            ->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setTitle('Rekap Nilai CAT');

        $sheet->setCellValue('A1', 'REKAP NILAI KUIS 1904');
        $sheet->mergeCells('A1:J1');

        $sheet->setCellValue(
            'A2',
            'Kegiatan: ' . ($quizzes->first()?->activity?->name ?? 'Tidak tersedia')
        );
        $sheet->mergeCells('A2:J2');

        $sheet->setCellValue(
            'A3',
            'Tanggal Export: ' . now()->format('d-m-Y H:i:s')
        );
        $sheet->mergeCells('A3:J3');

        // HEADER TANPA NIP
        $headers = [
            'No.',
            'Kegiatan',
            'Nama Kuis',
            'Jenis Kuis',
            'Nama Peserta',
            'Percobaan',
            'Nilai',
            'KKM',
            'Status',
            'Waktu Pengerjaan'
        ];

        $sheet->fromArray($headers, null, 'A5');

        $row = 6;
        $number = 1;

        foreach ($quizzes as $quiz) {
            $attemptNumbers = [];

            foreach ($quiz->attempts as $attempt) {
                // participant_code tetap dipakai internal
                // untuk menghitung urutan percobaan peserta.
                $participantKey = (string) $attempt->participant_code;

                $attemptNumbers[$participantKey] =
                    ($attemptNumbers[$participantKey] ?? 0) + 1;

                $status = $attempt->score >= $quiz->kkm
                    ? 'LULUS'
                    : 'BELUM LULUS';

                // DATA EXCEL TANPA NIP
                $values = [
                    $number,
                    $quiz->activity?->name ?? '-',
                    $quiz->name,
                    $quiz->type,
                    $attempt->participant_name,
                    'Percobaan ke-' . $attemptNumbers[$participantKey],
                    (float) $attempt->score,
                    (float) $quiz->kkm,
                    $status,
                    $attempt->submitted_at
                        ? $attempt->submitted_at->format('d-m-Y H:i:s')
                        : '-'
                ];

                foreach ($values as $index => $value) {
                    $column = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($index + 1);
                    $cell = $column . $row;

                    // Nilai dan KKM tetap numerik.
                    if (in_array($index, [0, 6, 7], true)) {
                        $sheet->setCellValue($cell, $value);
                    } else {
                        $sheet->setCellValueExplicit(
                            $cell,
                            (string) $value,
                            DataType::TYPE_STRING
                        );
                    }
                }

                $row++;
                $number++;
            }
        }

        // FORMAT EXCEL
        $sheet->getStyle('A1:J1')
            ->getFont()
            ->setBold(true)
            ->setSize(16);

        $sheet->getStyle('A5:J5')
            ->getFont()
            ->setBold(true);

        $sheet->getStyle('A5:J5')
            ->getAlignment()
            ->setHorizontal(
                \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER
            );

        $sheet->getStyle('A5:J' . max(5, $row - 1))
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(
                \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN
            );

        foreach (range('A', 'J') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        $sheet->freezePane('A6');
        $sheet->setAutoFilter('A5:J' . max(5, $row - 1));

        $activityName = $quizzes->first()?->activity?->name ?? 'CAT1904';
        $safeName = preg_replace('/[^A-Za-z0-9_-]/', '_', $activityName);

        $fileName = 'Rekap_Nilai_' . $safeName . '_' .
            now()->format('Ymd_His') . '.xlsx';

        $writer = new Xlsx($spreadsheet);

        return response()->streamDownload(
            function () use ($writer, $spreadsheet) {
                $writer->save('php://output');
                $spreadsheet->disconnectWorksheets();
            },
            $fileName,
            [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'Cache-Control' => 'max-age=0'
            ]
        );
    }
}
