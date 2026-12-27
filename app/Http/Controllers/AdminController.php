<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Service;
use App\Models\User;
use App\Support\WhatsApp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard()
    {
        $counts = collect(['pending','open','on_progress','repairing','workshop_check','completed','returned','cancelled'])
            ->mapWithKeys(fn ($status) => [$status => Order::where('status', $status)->count()]);
        $month = now()->startOfMonth();
        $completed = Order::where('status','completed')->where('completed_at','>=',$month);
        $turnover = (clone $completed)->sum('final_price');

        $monthlyTrend = collect(range(5, 0))->map(function (int $monthsAgo) {
            $date = now()->subMonths($monthsAgo);
            $orders = Order::where('status', 'completed')
                ->whereYear('completed_at', $date->year)
                ->whereMonth('completed_at', $date->month);
            return [
                'label' => $date->translatedFormat('M Y'),
                'completed' => (clone $orders)->count(),
                'turnover' => (int) (clone $orders)->sum('final_price'),
                'company_fee' => (int) (clone $orders)->sum('company_fee'),
                'technician_fee' => (int) (clone $orders)->sum('technician_fee'),
            ];
        })->values();

        $statusDistribution = collect(['pending','open','on_progress','workshop_check','repairing','completed','returned','cancelled'])
            ->mapWithKeys(fn ($status) => [$status => Order::where('status', $status)->count()]);

        $popularServices = DB::table('orders')
            ->join('services', 'services.id', '=', 'orders.service_id')
            ->select('services.name', DB::raw('COUNT(orders.id) as total'))
            ->groupBy('services.id', 'services.name')
            ->orderByDesc('total')
            ->get()
            ->map(fn ($row) => ['name' => $row->name, 'total' => (int) $row->total]);

        $technicianPerformance = User::where('role', 'teknisi')
            ->withCount(['ordersAsTechnician as completed_jobs' => function ($query) {
                $query->where('status', 'completed')
                    ->whereYear('completed_at', now()->year)
                    ->whereMonth('completed_at', now()->month);
            }])
            ->orderByDesc('completed_jobs')
            ->get(['id', 'name'])
            ->map(fn ($technician) => ['name' => $technician->name, 'completed' => (int) $technician->completed_jobs]);

        return view('admin.dashboard', array_merge(
            compact('counts','turnover'),
            [
                'company' => $turnover * .30,
                'monthlyTrend' => $monthlyTrend,
                'statusDistribution' => $statusDistribution,
                'popularServices' => $popularServices,
                'technicianPerformance' => $technicianPerformance,
            ]
        ));
    }

    public function incoming() { return view('admin.incoming', ['orders' => Order::where('status','pending')->with('service')->latest()->get()]); }
    public function forward(Order $order) { $order->update(['status'=>'open']); return back()->with('success','Order diteruskan ke teknisi.'); }

    public function workshop() { return view('admin.workshop', ['orders' => Order::where('status','workshop_check')->with(['service','technician'])->latest()->get()]); }
    public function estimateWhatsApp(Order $order)
    {
        $message = "Halo {$order->customer_name},\n\nKami dari *ServisinID* ingin menginformasikan hasil pengecekan perangkat Anda:\n\nNo. Order: {$order->order_code}\nLayanan: {$order->service->name}\nKerusakan / Sparepart: {$order->damage_report}\nEstimasi Pengerjaan: {$order->estimated_duration}\n*Estimasi Biaya: Rp " . number_format($order->workshop_estimate_price,0,',','.'). "*\n\nMohon konfirmasinya apakah perbaikan ingin dilanjutkan atau dibatalkan (dikembalikan). Terima kasih!";
        return redirect()->away(WhatsApp::url($order->customer_phone, $message));
    }
    public function approve(Order $order) { $order->update(['status'=>'repairing']); return back()->with('success','Customer setuju; status menjadi repairing.'); }
    public function cancel(Order $order) { $order->update(['status'=>'returned','technician_fee'=>0,'company_fee'=>0]); return back()->with('success','Order dikembalikan.'); }

    public function services() { return view('admin.services', ['services'=>Service::orderBy('name')->get()]); }
    public function storeService(Request $request)
    {
        $data=$request->validate(['name'=>'required','category'=>'required','estimated_price'=>'required|integer|min:0','description'=>'nullable']);
        Service::create($data); return back()->with('success','Layanan ditambahkan.');
    }
    public function updateService(Request $request, Service $service)
    {
        $data=$request->validate(['name'=>'required','category'=>'required','estimated_price'=>'required|integer|min:0','description'=>'nullable']);
        $service->update($data); return back()->with('success','Layanan diperbarui.');
    }
    public function destroyService(Service $service) { $service->delete(); return back(); }

    public function technicians() { return view('admin.technicians', ['technicians'=>User::where('role','teknisi')->get()]); }
    public function storeTechnician(Request $request)
    {
        $data=$request->validate(['name'=>'required','email'=>'required|email|unique:users,email','phone'=>'nullable','password'=>'required|min:6']);
        User::create(['name'=>$data['name'],'email'=>$data['email'],'phone'=>$data['phone']??null,'password'=>Hash::make($data['password']),'role'=>'teknisi']);
        return back()->with('success','Teknisi ditambahkan.');
    }
    public function updateTechnician(Request $request, User $user)
    {
        if ($user->role !== 'teknisi') abort(403);
        $data=$request->validate([
            'name'=>'required','email'=>'required|email|unique:users,email,'.$user->id,'phone'=>'nullable','password'=>'nullable|min:6'
        ]);
        $user->name=$data['name']; $user->email=$data['email']; $user->phone=$data['phone']??null;
        if (!empty($data['password'])) $user->password=Hash::make($data['password']);
        $user->save();
        return back()->with('success','Teknisi diperbarui.');
    }
    public function destroyTechnician(User $user) { if($user->role==='teknisi') $user->delete(); return back(); }

    public function report(Request $request)
    {
        $month=$request->integer('month', now()->month); $year=$request->integer('year', now()->year); $technicianId=$request->integer('technician');
        $query=Order::where('status','completed')->whereYear('completed_at',$year)->whereMonth('completed_at',$month)->with(['service','technician']);
        if($technicianId) $query->where('technician_id',$technicianId);
        return view('admin.report', ['orders'=>$query->get(),'technicians'=>User::where('role','teknisi')->get(),'month'=>$month,'year'=>$year,'technicianId'=>$technicianId]);
    }

    public function invoiceWhatsApp(Order $order)
    {
        $message="Halo {$order->customer_name},\n\nNota layanan *ServisinID*\nNo. Order: {$order->order_code}\nLayanan: {$order->service->name}\nKerusakan / Sparepart: {$order->damage_report}\nTeknisi: ".($order->technician?->name ?? '-')."\nTanggal Selesai: ".optional($order->completed_at)->format('d/m/Y')."\n*Total Biaya: Rp ".number_format($order->final_price,0,',','.')."*";
        return redirect()->away(WhatsApp::url($order->customer_phone,$message));
    }
}
