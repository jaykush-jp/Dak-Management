<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dak;
use App\Models\Dak_History;
use App\Models\User;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use ZipArchive;
use Illuminate\Support\Facades\Response;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\DakExport;
use Carbon\Carbon;
use Mpdf\Mpdf;
use Mpdf\Config\ConfigVariables;
use Mpdf\Config\FontVariables;

class DakController extends Controller
{

    // private function getFilteredDaks(Request $request)
    // {
    //     $query = Dak::with('user');

    //     if ($request->filled('source')) {
    //         $query->where('type', 'like', '%' . $request->source . '%');
    //     }

    //     //  User
    //     if ($request->filled('user')) {
    //         $query->where('user_id', $request->user);
    //     }

    //     if ($request->filled('letter_number')) {
    //         $query->where('letter_number', 'like', '%' . $request->letter_number . '%');
    //     }

    //     if ($request->filled('date')) {
    //         $query->whereDate('received_date', $request->date);
    //     }

    //     if ($request->filled('status')) {
    //         $query->where('status', $request->status);
    //     }

    //     if ($request->filled('subject')) {
    //         $query->where('subject', 'like', '%' . $request->subject . '%');
    //     }


    //     return $query;
    // }

    // public function index(Request $request)
    // {
    //     // 🔄 auto decrease
    //     Dak::where('priority_days', '>', 0)
    //         ->whereDate('updated_at', '<', Carbon::today())
    //         ->decrement('priority_days', 1);

    //     $query = $this->getFilteredDaks($request);

    //     // Priority filter
    //     if ($request->filled('priority')) {
    //         $query->whereIn('status', ['Pending', 'In Progress']);
    //         $query->whereBetween('priority_days', [1, 20]);
    //         $query->orderBy('priority_days', 'asc');
    //     } else {
    //         $query->latest();
    //     }

    //     $daks = $query->paginate(10)->appends($request->all());

    //     $users = User::all();

    //     return view('admin.daks.index', compact('daks', 'users'));
    // }

    private function getFilteredDaks(Request $request)
    {
        $query = Dak::with('user');

        if ($request->filled('source')) {
            $query->where('type', 'like', '%' . $request->source . '%');
        }
        if ($request->filled('user')) {
            $query->where('user_id', $request->user);
        }
        if ($request->filled('letter_number')) {
            $query->where('letter_number', 'like', '%' . $request->letter_number . '%');
        }
        if ($request->filled('date')) {
            $query->whereDate('received_date', $request->date);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('subject')) {
            $query->where('subject', 'like', '%' . $request->subject . '%');
        }

        return $query;
    }

    // ✅ Helper: view_type ke hisaab se status filter apply karta hai
    private function applyViewTypeFilter($query, $viewType)
    {
        switch ($viewType) {
            case 'overdue':
                $query->whereIn('status', ['Pending', 'In Progress'])
                    ->whereNotNull('priority_days')
                    ->where('priority_days', '<=', 0);
                break;
            case 'completed':
                $query->where('status', 'Completed');
                break;
            case 'active':
                $query->whereIn('status', ['Pending', 'In Progress'])
                    ->where(function ($q) {
                        $q->whereNull('priority_days')
                            ->orWhere('priority_days', '>=', 1);
                    });
                break;
            case 'all':
            default:
                // koi extra filter nahi
                break;
        }
        return $query;
    }

    // ✅ INDEX (Active) - sirf Pending+InProgress + valid priority
    public function index(Request $request)
    {
        // Dak::where('priority_days', '>', 0)
        //     ->whereDate('updated_at', '<', Carbon::today())
        //     ->decrement('priority_days', 1);

        $query = $this->getFilteredDaks($request);
        $this->applyViewTypeFilter($query, 'active');

        if ($request->filled('priority')) {
            $query->orderBy('priority_days', 'asc');
        } else {
            $query->latest();
        }

        $daks = $query->paginate(10)->appends($request->all());
        $users = User::all();
        return view('admin.daks.index', compact('daks', 'users'));
    }

    // ✅ NEW - All daks (Pending + In Progress + Completed sab)
    public function all(Request $request)
    {
        // Dak::where('priority_days', '>', 0)
        //     ->whereDate('updated_at', '<', Carbon::today())
        //     ->decrement('priority_days', 1);

        $query = $this->getFilteredDaks($request);
        $this->applyViewTypeFilter($query, 'all');
        $query->latest();

        $daks = $query->paginate(10)->appends($request->all());
        $users = User::all();
        return view('admin.daks.all', compact('daks', 'users'));
    }

    // ✅ Overdue
    public function overdue(Request $request)
    {
        // Dak::where('priority_days', '>', 0)
        //     ->whereDate('updated_at', '<', Carbon::today())
        //     ->decrement('priority_days', 1);

        $query = $this->getFilteredDaks($request);
        $this->applyViewTypeFilter($query, 'overdue');
        $query->orderBy('priority_days', 'asc');

        $daks = $query->paginate(10)->appends($request->all());
        $users = User::all();
        return view('admin.daks.overdue', compact('daks', 'users'));
    }

    // ✅ Completed
    public function completed(Request $request)
    {
        $query = $this->getFilteredDaks($request);
        $this->applyViewTypeFilter($query, 'completed');
        $query->latest();

        $daks = $query->paginate(10)->appends($request->all());
        $users = User::all();
        return view('admin.daks.completed', compact('daks', 'users'));
    }

    // ✅ Export Excel - view_type ke hisaab se filter
    public function exportExcel(Request $request)
    {
        $query = $this->getFilteredDaks($request);
        $this->applyViewTypeFilter($query, $request->view_type ?? 'all');
        $daks = $query->get();

        return Excel::download(new DakExport($daks), 'dak-register-' . ($request->view_type ?? 'all') . '.xlsx');
    }

    // ✅ Export PDF using mPDF (Hindi proper render)
    public function exportPdf(Request $request)
    {
        $query = $this->getFilteredDaks($request);
        $this->applyViewTypeFilter($query, $request->view_type ?? 'all');
        $daks = $query->get();

        $defaultConfig = (new ConfigVariables())->getDefaults();
        $fontDirs = $defaultConfig['fontDir'];

        $defaultFontConfig = (new FontVariables())->getDefaults();
        $fontData = $defaultFontConfig['fontdata'];

        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4-L',
            'default_font' => 'dejavusans',          // ✅ Latin/English ke liye
            'autoScriptToLang' => true,              // ✅ script auto-detect
            'autoLangToFont' => true,                // ✅ language→font auto-switch
            'fontDir' => array_merge($fontDirs, [
                public_path('assets/fonts'),
            ]),
            'fontdata' => $fontData + [
                // ✅ Lohit ko 'mangal' naam se register kar rahe hain
                // taki mPDF auto-detection Devanagari ke liye isse pick kare
                'mangal' => [
                    'R' => 'Lohit-Devanagari.ttf',
                    'useOTL' => 0xFF,
                    'useKashida' => 75,
                ],
            ],
            'margin_top' => 10,
            'margin_bottom' => 10,
            'margin_left' => 10,
            'margin_right' => 10,
        ]);

        $html = view('admin.daks.pdf', compact('daks'))->render();
        $mpdf->WriteHTML($html);

        return response($mpdf->Output('dak-register.pdf', 'S'), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="dak-register.pdf"',
        ]);
    }

    // public function exportExcel(Request $request)
    // {
    //     $daks = $this->getFilteredDaks($request)->get();

    //     return Excel::download(new DakExport($daks), 'dak-register.xlsx');
    // }

    // public function exportPdf(Request $request)
    // {
    //     $daks = $this->getFilteredDaks($request)->get();

    //     $pdf = Pdf::loadView('admin.daks.pdf', compact('daks'))
    //         ->setPaper('a4', 'landscape')
    //         ->setOptions([
    //             'isRemoteEnabled' => true,
    //             'defaultFont' => 'NotoSansDevanagari',
    //         ]);

    //     return $pdf->download('dak-register.pdf');
    // }

    public function create()
    {
        $users = User::all();
        $departments = Department::all();
        return view('admin.daks.create', compact('users', 'departments'));
    }


    public function updateUser(Request $request, Dak $dak)
    {
        $dak->user_id = $request->user_id;

        // ✅ assign karne wala save karo
        $dak->assigned_by = auth()->id();

        $dak->save();

        Dak_History::create([
            'dak_id' => $dak->id,
            'assigned_by' => auth()->id(),
            'assigned_to' => $request->user_id,
            'remark' => $request->remark,
            'pickup_date' => $request->pickup_date
        ]);

        return back()->with('success', 'User assigned successfully.');
    }

    // public function updatePriority(Request $request, Dak $dak)
    // {
    //     $dak->priority_days = $request->priority_days;
    //     $dak->save();

    //     return back()->with('success', 'Priority updated');
    // }

    public function updatePriority(Request $request, Dak $dak)
    {
        $request->validate([
            'priority_days' => 'required|numeric|min:1',
        ]);

        // ✅ string ko integer me convert karo
        $days = (int) $request->priority_days;

        // ✅ safe addDays
        $dak->deadline_date = Carbon::today()->addDays($days);

        // optional
        $dak->priority_days = $days;

        $dak->save();

        return back()->with('success', 'Priority updated');
    }

    public function updateStatus(Request $request, Dak $dak)
    {
        $dak->status = $request->status;
        $dak->save();
        return back()->with('success', 'Status updated successfully.');
    }

    public function updateRemark(Request $request, Dak $dak)
    {
        $dak->remark = $request->remark;
        $dak->save();
        return back()->with('success', 'Remark updated successfully.');
    }

    public function store(Request $request)
    {
        $request->validate([
            'attachment' => 'nullable|file|mimes:pdf,doc,docx,jpg,png|max:5120',
        ]);

        $data = $request->all();

        // ✅ Default priority 15 days agar empty/null hai
        if (empty($data['priority_days'])) {
            $data['priority_days'] = 15;
        }
        // $data['user_id'] = Auth::id();

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('storage/daks'), $filename);
            $data['attachment'] = $filename;
        }

        Dak::create($data);

        return redirect()
            ->route('admin.daks')
            ->with('success', 'रिकॉर्ड सफलतापूर्वक जोड़ा गया');
    }

    public function edit(Dak $dak)
    {
        $users = User::all();
        $departments = Department::all();
        return view('admin.daks.edit', compact('dak', 'users', 'departments'));
    }

    public function update(Request $request, Dak $dak)
    {
        $data = $request->all();

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('storage/daks'), $filename);
            $data['attachment'] = $filename;
        }

        $dak->update($data);

        return redirect()
            ->route('admin.daks')
            ->with('success', 'रिकॉर्ड अपडेट किया गया');
    }

    public function destroy(Dak $dak)
    {
        $dak->delete();

        return redirect()
            ->route('admin.daks')
            ->with('success', 'रिकॉर्ड सुरक्षित रूप से हटाया गया');
    }

    public function restore($id)
    {
        // $dak = Dak::onlyTrashed()->findOrFail($id);
        $dak = Dak::withTrashed()->findOrFail($id);

        $dak->restore();

        return redirect()
            ->route('admin.daks')
            ->with('success', 'रिकॉर्ड पुनः स्थापित किया गया');
    }

    public function downloadDocuments($id)
    {
        $dak = Dak::findOrFail($id);

        if (!$dak->attachment) {
            return back()->with('error', 'No document found.');
        }

        $filePath = public_path('storage/daks/' . $dak->attachment);

        if (!file_exists($filePath)) {
            return back()->with('error', 'File not found.');
        }

        $safeName = preg_replace('/[^A-Za-z0-9_-]/', '_', 'dak-file');
        $date = $dak->created_at->format('Y-m-d');

        $fileName = $safeName . '_' . $date . '.' . pathinfo($filePath, PATHINFO_EXTENSION);

        return response()->download($filePath, $fileName);
    }
}
