<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Dak_History;
use Illuminate\Http\Request;
use App\Models\Dak;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\Department;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\DakExport;
use Carbon\Carbon;
use Mpdf\Mpdf;
use Mpdf\Config\ConfigVariables;
use Mpdf\Config\FontVariables;

class UserController extends Controller
{

    private function getFilteredDaks(Request $request)
    {
        $userId = auth()->id();

        $query = Dak::with('user')->where(function ($q) use ($userId) {
            $q->where('user_id', $userId)
                ->orWhere(function ($sub) use ($userId) {
                    $sub->where('assigned_by', $userId)
                        ->where('status', '!=', 'Completed');
                });
        });

        if ($request->filled('source')) {
            $query->where('type', 'like', '%' . $request->source . '%');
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

    // ✅ Helper: view_type ke hisaab se status filter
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
                break;
        }
        return $query;
    }

    // ✅ INDEX (Active)
    public function index(Request $request)
    {
        // Dak::where('priority_days', '>=', 0)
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
        return view('user.daks.index', compact('daks', 'users'));
    }

    // ✅ All
    public function all(Request $request)
    {
        // Dak::where('priority_days', '>=', 0)
        //     ->whereDate('updated_at', '<', Carbon::today())
        //     ->decrement('priority_days', 1);

        $query = $this->getFilteredDaks($request);
        $this->applyViewTypeFilter($query, 'all');
        $query->latest();

        $daks = $query->paginate(10)->appends($request->all());
        $users = User::all();
        return view('user.daks.all', compact('daks', 'users'));
    }

    // ✅ Overdue
    public function overdue(Request $request)
    {
        // Dak::where('priority_days', '>=', 0)
        //     ->whereDate('updated_at', '<', Carbon::today())
        //     ->decrement('priority_days', 1);

        $query = $this->getFilteredDaks($request);
        $this->applyViewTypeFilter($query, 'overdue');
        $query->orderBy('priority_days', 'asc');

        $daks = $query->paginate(10)->appends($request->all());
        $users = User::all();
        return view('user.daks.overdue', compact('daks', 'users'));
    }

    // ✅ Completed
    public function completed(Request $request)
    {
        $query = $this->getFilteredDaks($request);
        $this->applyViewTypeFilter($query, 'completed');
        $query->latest();

        $daks = $query->paginate(10)->appends($request->all());
        $users = User::all();
        return view('user.daks.completed', compact('daks', 'users'));
    }

    // ✅ Export Excel
    public function exportExcel(Request $request)
    {
        $query = $this->getFilteredDaks($request);
        $this->applyViewTypeFilter($query, $request->view_type ?? 'all');
        $daks = $query->get();

        return Excel::download(new DakExport($daks), 'my-daks-' . ($request->view_type ?? 'all') . '.xlsx');
    }

    // ✅ Export PDF (mPDF + Hindi/English)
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
            'default_font' => 'dejavusans',
            'autoScriptToLang' => true,
            'autoLangToFont' => true,
            'fontDir' => array_merge($fontDirs, [public_path('assets/fonts')]),
            'fontdata' => $fontData + [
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

        return response($mpdf->Output('my-daks.pdf', 'S'), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="my-daks.pdf"',
        ]);
    }

    public function create()
    {
        $users = User::all();
        $departments = Department::all();
        return view('user.daks.create', compact('users', 'departments'));
    }


    public function pullBack(Dak $dak)
    {
        // ✅ sirf assign karne wala ya admin pullback kare
        if (auth()->id() == $dak->assigned_by || auth()->user()->role_id == 1) {

            // 🟢 Pull Back: khud ke paas wapas
            $dak->user_id = auth()->id();

            // 🟢 Set flag ki ab Pull Back ho chuka
            $dak->is_pulled_back = true; // <-- add this column in daks table migration

            $dak->save();

            // 📝 History record
            Dak_History::create([
                'dak_id' => $dak->id,
                'assigned_by' => auth()->id(),
                'assigned_to' => auth()->id(),
                'remark' => 'Pull back by user',
                'pickup_date' => now()
            ]);

            return back()->with('success', 'Dak pulled back successfully.');
        }

        return back()->with('error', 'Unauthorized action.');
    }

    public function updateUser(Request $request, Dak $dak)
    {
        $dak->user_id = $request->user_id;

        // ✅ assign karne wale ko save karo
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
        $data = $request->all();

        if (empty($data['priority_days'])) {
            $data['priority_days'] = 15;
        }

        $request->validate([
            'attachment' => 'nullable|file|mimes:pdf,doc,docx,jpg,png|max:5120',
        ]);

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('storage/daks'), $filename);
            $data['attachment'] = $filename;
        }

        Dak::create($data);

        return redirect()
            ->route('user.daks')
            ->with('success', 'रिकॉर्ड सफलतापूर्वक जोड़ा गया');
    }

    public function view(Dak $dak)
    {
        // Eager load related user and department
        $dak->load('user', 'department');

        return view('user.daks.view', compact('dak'));
    }

    public function edit(Dak $dak)
    {
        $users = User::all();
        $departments = Department::all();
        return view('user.daks.edit', compact('dak', 'users', 'departments'));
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
            ->route('user.daks')
            ->with('success', 'रिकॉर्ड अपडेट किया गया');
    }

    public function destroy(Dak $dak)
    {
        $dak->delete();

        return redirect()
            ->route('user.daks')
            ->with('success', 'रिकॉर्ड सुरक्षित रूप से हटाया गया');
    }

    public function restore($id)
    {
        // $dak = Dak::onlyTrashed()->findOrFail($id);
        $dak = Dak::withTrashed()->findOrFail($id);

        $dak->restore();

        return redirect()
            ->route('user.daks')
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
