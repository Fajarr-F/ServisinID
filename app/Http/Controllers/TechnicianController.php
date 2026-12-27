<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class TechnicianController extends Controller
{
    public function dashboard()
    {
        $open = Order::where('status','open')->with('service')->latest()->get();
        $mine = Order::where('technician_id',auth()->id())->whereIn('status',['on_progress','repairing'])->with('service')->latest()->get();
        return view('technician.dashboard',compact('open','mine'));
    }

    public function take(Order $order)
    {
        if($order->status !== 'open') abort(409);
        $order->update(['status'=>'on_progress','technician_id'=>auth()->id()]);
        return back()->with('success','Order berhasil diambil.');
    }

    public function completeOnsite(Request $request, Order $order)
    {
        $this->authorizeOrder($order);
        $data=$request->validate(['damage_report'=>'required','final_price'=>'required|integer|min:0']);
        $order->update([
            'damage_report'=>$data['damage_report'],'final_price'=>$data['final_price'],'estimated_price'=>0,
            'technician_fee'=>$data['final_price']*.70,'company_fee'=>$data['final_price']*.30,
            'status'=>'completed','completed_at'=>now(),
        ]);
        return back()->with('success','Pekerjaan diselesaikan.');
    }

    public function workshop(Request $request, Order $order)
    {
        $this->authorizeOrder($order);
        $data=$request->validate(['damage_report'=>'required','estimated_duration'=>'required','workshop_estimate_price'=>'required|integer|min:0']);
        $order->update($data+['status'=>'workshop_check']);
        return back()->with('success','Order dikirim untuk pengecekan admin.');
    }

    public function completeWorkshop(Request $request, Order $order)
    {
        $this->authorizeOrder($order);
        abort_unless($order->status === 'repairing',409);
        $data=$request->validate(['final_price'=>'required|integer|min:0']);
        $order->update([
            'final_price'=>$data['final_price'],'technician_fee'=>$data['final_price']*.70,
            'company_fee'=>$data['final_price']*.30,'status'=>'completed','completed_at'=>now(),
        ]);
        return back()->with('success','Perbaikan workshop selesai.');
    }

    private function authorizeOrder(Order $order)
    {
        abort_unless($order->technician_id === auth()->id(),403);
    }

    public function report(Request $request)
    {
        $month=$request->integer('month',now()->month); $year=$request->integer('year',now()->year);
        $orders=Order::where('technician_id',auth()->id())->where('status','completed')
            ->whereYear('completed_at',$year)->whereMonth('completed_at',$month)->with('service')->get();
        return view('technician.report',compact('orders','month','year'));
    }

    public function salarySlip(Request $request)
    {
        $month=$request->integer('month',now()->month);
        $year=$request->integer('year',now()->year);
        $orders=Order::where('technician_id',auth()->id())->where('status','completed')
            ->whereYear('completed_at',$year)->whereMonth('completed_at',$month)->with('service')->get();
        return view('technician.salary-slip',compact('orders','month','year'));
    }
}
