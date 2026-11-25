<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Barryvdh\DomPDF\Facade\Pdf;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ReportController extends Controller
{
    public function index(Request $r): View {
        [$from,$to]=$this->dates($r);
        $summary=$this->summary($from,$to);
        return view('admin.reports.index',compact('summary','from','to'));
    }

    public function companies(Request $r): View {
        [$from,$to]=$this->dates($r);
        $rows=$this->companiesQuery($from,$to)->get();
        return view('admin.reports.companies',compact('rows','from','to'));
    }

    public function youth(Request $r): View {
        [$from,$to]=$this->dates($r);
        $rows=$this->youthQuery($from,$to)->get();
        return view('admin.reports.youth',compact('rows','from','to'));
    }

    public function jobs(Request $r): View {
        [$from,$to]=$this->dates($r);
        $rows=$this->jobsQuery($from,$to)->get();
        return view('admin.reports.jobs',compact('rows','from','to'));
    }

    public function seminars(Request $r): View {
        [$from,$to]=$this->dates($r);
        $rows=$this->seminarsQuery($from,$to)->get();
        return view('admin.reports.seminars',compact('rows','from','to'));
    }

    public function exportExcel(Request $r): StreamedResponse {
        [$from,$to]=$this->dates($r);
        [$title,$headings,$rows]=$this->exportData($r->string('report')->toString(),$from,$to);

        $sheet=(new Spreadsheet())->getActiveSheet();
        $sheet->setTitle(substr($title,0,31));
        $sheet->fromArray([[$title],['Period',$from->format('M d, Y').' - '.$to->format('M d, Y')],[], $headings],null,'A1');
        $rowNo=5;
        foreach($rows as $row) $sheet->fromArray([$row],null,'A'.$rowNo++);
        foreach(range('A',$sheet->getHighestColumn()) as $col) $sheet->getColumnDimension($col)->setAutoSize(true);
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A4:'.$sheet->getHighestColumn().'4')->getFont()->setBold(true);

        return response()->streamDownload(function() use ($sheet) {
            (new Xlsx($sheet->getParent()))->save('php://output');
        }, 'community-impact-'.now()->format('Ymd-His').'.xlsx', [
            'Content-Type'=>'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
        ]);
    }

    public function exportPdf(Request $r) {
        [$from,$to]=$this->dates($r);
        [$title,$headings,$rows]=$this->exportData($r->string('report')->toString(),$from,$to);
        return Pdf::loadView('admin.reports.pdf',compact('title','headings','rows','from','to'))
            ->setPaper('a4','landscape')
            ->download('community-impact-'.now()->format('Ymd-His').'.pdf');
    }

    private function exportData(string $type,$from,$to): array {
        return match($type) {
            'companies' => ['Companies Report',['Company','Registered'],
                $this->companiesQuery($from,$to)->get()->map(fn($x)=>[$x->name ?? '',$x->created_at ?? ''])->all()],
            'youth' => ['Youth Employment Report',['Applicant','Email','Registered'],
                $this->youthQuery($from,$to)->get()->map(fn($x)=>[trim(($x->last_name ?? '').', '.($x->first_name ?? '')),$x->email ?? '',$x->created_at ?? ''])->all()],
            'jobs' => ['Jobs & Applications Report',['Job','Company','Status','Posted'],
                $this->jobsQuery($from,$to)->get()->map(fn($x)=>[$x->title ?? '',$x->company_name ?? '',$x->status ?? '',$x->created_at ?? ''])->all()],
            'seminars' => ['Seminars Report',['Seminar','Status','Created'],
                $this->seminarsQuery($from,$to)->get()->map(fn($x)=>[$x->title ?? '',$x->status ?? '',$x->created_at ?? ''])->all()],
            default => ['Community Impact Summary',['Metric','Total'],
                collect($this->summary($from,$to))->map(fn($v,$k)=>[str($k)->replace('_',' ')->title(),$v])->values()->all()],
        };
    }

    private function summary($f,$t): array {
        return [
            'companies'=>$this->count('companies',$f,$t),
            'registered_youth'=>$this->users($f,$t),
            'youth_applied'=>$this->applicants($f,$t),
            'applications'=>$this->count('job_applications',$f,$t),
            'youth_hired'=>$this->hired($f,$t),
            'jobs'=>$this->count('jobs',$f,$t),
            'seminars'=>$this->count('seminars',$f,$t),
            'registrations'=>$this->count('seminar_registrations',$f,$t),
            'attendees'=>$this->attendees($f,$t),
        ];
    }

    private function companiesQuery($f,$t) {
        return DB::table('companies')->when(Schema::hasColumn('companies','created_at'),fn($q)=>$q->whereBetween('created_at',[$f,$t]))->orderBy('name');
    }
    private function youthQuery($f,$t) {
        return DB::table('users')->where('role','applicant')->when(Schema::hasColumn('users','created_at'),fn($q)=>$q->whereBetween('created_at',[$f,$t]))->orderBy('last_name')->orderBy('first_name');
    }
    private function jobsQuery($f,$t) {
        return DB::table('jobs')->leftJoin('companies','companies.id','=','jobs.company_id')->select('jobs.*','companies.name as company_name')->when(Schema::hasColumn('jobs','created_at'),fn($q)=>$q->whereBetween('jobs.created_at',[$f,$t]))->orderBy('jobs.title');
    }
    private function seminarsQuery($f,$t) {
        return DB::table('seminars')->when(Schema::hasColumn('seminars','created_at'),fn($q)=>$q->whereBetween('created_at',[$f,$t]))->orderBy('title');
    }
    private function dates(Request $r): array {
        $r->validate(['from' => ['nullable', 'date'], 'to' => ['nullable', 'date']]);
        $from = $r->date('from')?->startOfDay() ?? now()->startOfYear();
        $to = $r->date('to')?->endOfDay() ?? now()->endOfDay();
        if ($to->lt($from)) {
            throw \Illuminate\Validation\ValidationException::withMessages(['to' => 'The end date must be on or after the start date.']);
        }
        return [$from, $to];
    }
    private function count($table,$f,$t): int { if(!Schema::hasTable($table))return 0;$q=DB::table($table);if(Schema::hasColumn($table,'created_at'))$q->whereBetween('created_at',[$f,$t]);return $q->count(); }
    private function users($f,$t): int { return DB::table('users')->where('role','applicant')->whereBetween('created_at',[$f,$t])->count(); }
    private function applicants($f,$t): int { if(!Schema::hasTable('job_applications'))return 0;$key=Schema::hasColumn('job_applications','applicant_id')?'applicant_id':'user_id';return DB::table('job_applications')->whereBetween('created_at',[$f,$t])->distinct()->count($key); }
    private function hired($f,$t): int { if(!Schema::hasTable('job_applications'))return 0;$key=Schema::hasColumn('job_applications','applicant_id')?'applicant_id':'user_id';return DB::table('job_applications')->whereIn('status',['hired','accepted','selected'])->whereBetween('created_at',[$f,$t])->distinct()->count($key); }
    private function attendees($f,$t): int { if(!Schema::hasTable('seminar_registrations'))return 0;return DB::table('seminar_registrations')->where('status','attended')->whereBetween('created_at',[$f,$t])->count(); }
}
