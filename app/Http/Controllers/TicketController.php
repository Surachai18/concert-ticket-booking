<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Ticket; // เพิ่มบรรทัดนี้เพื่อนำเข้า Model Ticket

class TicketController extends Controller
{
    public function index()
    {
        $tickets = Ticket::all();
        return view('tickets.index', ['tickets' => $tickets]);
    }


    public function create()
    {
        return view('tickets.create');
    }

    public function store(Request $request)
    {
        // บันทึกการจองตั๋วลงในฐานข้อมูล
        $ticket = new Ticket();
        $ticket->name = $request->input('name');
        $ticket->quantity = $request->input('quantity');
        $ticket->price = $request->input('price');
        $ticket->save();

        return redirect()->route('tickets.index')->with('message', 'บันทึกข้อมูลเรียบร้อยแล้ว');



        
    }
}